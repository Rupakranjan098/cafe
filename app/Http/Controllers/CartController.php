<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    private function getCart()
    {
        $sessionId = session()->get('cart_session_id');
        if (!$sessionId) {
            $sessionId = Str::uuid()->toString();
            session()->put('cart_session_id', $sessionId);
        }

        if (Auth::check()) {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
            // If there was an anonymous session cart, merge it
            $anonCart = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();
            if ($anonCart && $anonCart->id !== $cart->id) {
                foreach ($anonCart->items as $anonItem) {
                    $existingItem = CartItem::where('cart_id', $cart->id)->where('product_id', $anonItem->product_id)->first();
                    if ($existingItem) {
                        $existingItem->quantity += $anonItem->quantity;
                        $existingItem->save();
                    } else {
                        $anonItem->cart_id = $cart->id;
                        $anonItem->save();
                    }
                }
                $anonCart->delete();
            }
            return $cart;
        }

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function viewCart()
    {
        $cart = $this->getCart();
        $cart->load(['items.product.category']);

        $subtotal = $cart->subtotal;
        $taxPercentage = (float) \App\Models\CafeSetting::get('tax_percentage', 5);
        $taxAmount = round(($subtotal * $taxPercentage) / 100, 2);
        
        $deliveryFeeSetting = (float) \App\Models\CafeSetting::get('delivery_fee', 40);
        $freeThreshold = (float) \App\Models\CafeSetting::get('free_delivery_threshold', 500);
        $deliveryFee = ($subtotal >= $freeThreshold || $subtotal == 0) ? 0 : $deliveryFeeSetting;

        // Check coupon
        $couponCode = session()->get('applied_coupon');
        $coupon = $couponCode ? Coupon::where('code', $couponCode)->first() : null;
        $discount = 0;
        if ($coupon && $coupon->isValidFor($subtotal)) {
            $discount = $coupon->calculateDiscount($subtotal);
        } else if ($couponCode) {
            session()->forget('applied_coupon');
            $coupon = null;
        }

        $total = max(0, $subtotal + $taxAmount + $deliveryFee - $discount);

        return view('cart.index', compact('cart', 'subtotal', 'taxAmount', 'deliveryFee', 'discount', 'total', 'coupon'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1|max:50',
            'notes' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($request->product_id);
        if (!$product->is_available) {
            return back()->with('error', 'Sorry, ' . $product->name . ' is currently out of stock.');
        }

        $quantity = $request->input('quantity', 1);
        $cart = $this->getCart();

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            if ($request->filled('notes')) {
                $cartItem->notes = $request->notes;
            }
            $cartItem->unit_price = $product->effective_price;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->effective_price,
                'notes' => $request->notes,
            ]);
        }

        if ($request->wantsJson()) {
            $cart->refresh();
            return response()->json([
                'status' => 'success',
                'message' => $product->name . ' added to your cart!',
                'cart_count' => $cart->total_quantity,
                'cart_subtotal' => $cart->subtotal,
            ]);
        }

        return redirect()->back()->with('success', $product->name . ' added to your order!');
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:0|max:99',
        ]);

        $cart = $this->getCart();
        $cartItem = CartItem::where('cart_id', $cart->id)->where('id', $request->cart_item_id)->firstOrFail();

        if ($request->quantity <= 0) {
            $cartItem->delete();
        } else {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
        }

        if ($request->wantsJson()) {
            $cart->refresh();
            return response()->json([
                'status' => 'success',
                'cart_count' => $cart->total_quantity,
                'cart_subtotal' => $cart->subtotal,
            ]);
        }

        return back()->with('success', 'Cart updated successfully.');
    }

    public function removeItem($itemId)
    {
        $cart = $this->getCart();
        $cartItem = CartItem::where('cart_id', $cart->id)->where('id', $itemId)->first();

        if ($cartItem) {
            $cartItem->delete();
        }

        return back()->with('success', 'Item removed from your basket.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);
        $cart = $this->getCart();

        $coupon = Coupon::where('code', strtoupper(trim($request->coupon_code)))->first();

        if (!$coupon) {
            return back()->withErrors(['coupon_code' => 'Invalid promotional coupon code.']);
        }

        if (!$coupon->isValidFor($cart->subtotal)) {
            $msg = 'Coupon conditions not met.';
            if ($coupon->min_spend > $cart->subtotal) {
                $msg = 'This coupon requires a minimum subtotal of ' . \App\Models\CafeSetting::get('currency_symbol', '₹') . $coupon->min_spend;
            }
            return back()->withErrors(['coupon_code' => $msg]);
        }

        session()->put('applied_coupon', $coupon->code);

        return back()->with('success', 'Coupon "' . $coupon->code . '" applied successfully!');
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon');
        return back()->with('success', 'Coupon removed.');
    }
}
