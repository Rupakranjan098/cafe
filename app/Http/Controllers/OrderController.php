<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    private function getCart()
    {
        $sessionId = session()->get('cart_session_id');
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())->first();
        }
        return $sessionId ? Cart::where('session_id', $sessionId)->first() : null;
    }

    public function checkout()
    {
        $cart = $this->getCart();

        if (!$cart || $cart->items()->count() === 0) {
            return redirect()->route('menu')->with('info', 'Your cart is empty. Please select your favorite items.');
        }

        $cart->load('items.product');

        $subtotal = $cart->subtotal;
        $taxPercentage = (float) \App\Models\CafeSetting::get('tax_percentage', 5);
        $taxAmount = round(($subtotal * $taxPercentage) / 100, 2);
        
        $deliveryFeeSetting = (float) \App\Models\CafeSetting::get('delivery_fee', 40);
        $freeThreshold = (float) \App\Models\CafeSetting::get('free_delivery_threshold', 500);
        $deliveryFee = ($subtotal >= $freeThreshold || $subtotal == 0) ? 0 : $deliveryFeeSetting;

        $couponCode = session()->get('applied_coupon');
        $coupon = $couponCode ? Coupon::where('code', $couponCode)->first() : null;
        $discount = 0;
        if ($coupon && $coupon->isValidFor($subtotal)) {
            $discount = $coupon->calculateDiscount($subtotal);
        }

        $total = max(0, $subtotal + $taxAmount + $deliveryFee - $discount);

        $savedAddress = Auth::check() ? Address::where('user_id', Auth::id())->where('is_default', true)->first() : null;

        return view('checkout.index', compact('cart', 'subtotal', 'taxAmount', 'deliveryFee', 'discount', 'total', 'coupon', 'savedAddress'));
    }

    public function placeOrder(Request $request)
    {
        $cart = $this->getCart();

        if (!$cart || $cart->items()->count() === 0) {
            return redirect()->route('menu')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'order_type' => ['required', 'in:delivery,takeaway,dine_in'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'delivery_address' => ['required_if:order_type,delivery', 'nullable', 'string', 'max:500'],
            'delivery_city' => ['nullable', 'string', 'max:100'],
            'delivery_postal_code' => ['nullable', 'string', 'max:20'],
            'delivery_notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cod,online,card'],
        ]);

        $cart->load('items.product');

        // Strictly recalculate values on server side
        $subtotal = 0;
        foreach ($cart->items as $item) {
            $effectivePrice = $item->product->effective_price;
            $subtotal += ($effectivePrice * $item->quantity);
        }

        $taxPercentage = (float) \App\Models\CafeSetting::get('tax_percentage', 5);
        $taxAmount = round(($subtotal * $taxPercentage) / 100, 2);

        $deliveryFeeSetting = (float) \App\Models\CafeSetting::get('delivery_fee', 40);
        $freeThreshold = (float) \App\Models\CafeSetting::get('free_delivery_threshold', 500);

        $deliveryFee = 0;
        if ($validated['order_type'] === 'delivery') {
            $deliveryFee = ($subtotal >= $freeThreshold) ? 0 : $deliveryFeeSetting;
        }

        $couponCode = session()->get('applied_coupon');
        $coupon = $couponCode ? Coupon::where('code', $couponCode)->first() : null;
        $discount = 0;
        if ($coupon && $coupon->isValidFor($subtotal)) {
            $discount = $coupon->calculateDiscount($subtotal);
        }

        $totalAmount = max(0, $subtotal + $taxAmount + $deliveryFee - $discount);

        $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(5));

        $order = DB::transaction(function () use ($validated, $cart, $orderNumber, $subtotal, $taxAmount, $deliveryFee, $discount, $totalAmount, $coupon) {
            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'order_type' => $validated['order_type'],
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'delivery_address' => $validated['delivery_address'] ?? null,
                'delivery_city' => $validated['delivery_city'] ?? 'Metropolis',
                'delivery_postal_code' => $validated['delivery_postal_code'] ?? null,
                'delivery_notes' => $validated['delivery_notes'] ?? null,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'delivery_fee' => $deliveryFee,
                'discount_amount' => $discount,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => ($validated['payment_method'] === 'online' || $validated['payment_method'] === 'card') ? 'paid' : 'pending',
                'order_status' => 'pending',
                'coupon_id' => $coupon ? $coupon->id : null,
                'estimated_delivery_time' => ($validated['order_type'] === 'takeaway') ? '15-20 mins' : '30-45 mins',
            ]);

            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'price' => $cartItem->product->effective_price,
                    'quantity' => $cartItem->quantity,
                    'subtotal' => $cartItem->product->effective_price * $cartItem->quantity,
                    'notes' => $cartItem->notes,
                ]);
            }

            // Record payment
            Payment::create([
                'order_id' => $order->id,
                'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
                'payment_method' => strtoupper($validated['payment_method']),
                'amount' => $totalAmount,
                'currency' => \App\Models\CafeSetting::get('currency_code', 'INR'),
                'status' => ($validated['payment_method'] === 'online' || $validated['payment_method'] === 'card') ? 'completed' : 'pending',
            ]);

            // If coupon used
            if ($coupon) {
                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'user_id' => Auth::id(),
                    'order_id' => $order->id,
                    'discount_amount' => $discount,
                ]);
                $coupon->increment('used_count');
            }

            // Clear cart
            $cart->items()->delete();
            session()->forget('applied_coupon');

            return $order;
        });

        return redirect()->route('order.confirmation', $order->order_number)
            ->with('success', 'Your order #' . $order->order_number . ' has been placed successfully!');
    }

    public function confirmation($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->with(['items.product', 'payment', 'coupon'])->firstOrFail();
        return view('orders.confirmation', compact('order'));
    }

    public function trackOrder(Request $request)
    {
        $orderNumber = $request->input('order_number');
        $order = null;

        if ($orderNumber) {
            $order = Order::where('order_number', trim($orderNumber))->with(['items.product', 'payment'])->first();
            if (!$order) {
                session()->flash('error', 'No order found with number: ' . htmlspecialchars($orderNumber));
            }
        }

        return view('orders.track', compact('order', 'orderNumber'));
    }
}
