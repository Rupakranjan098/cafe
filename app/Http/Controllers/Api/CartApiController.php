<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartApiController extends Controller
{
    /**
     * Resolve active cart for the authenticated user or session token.
     */
    protected function getCart(Request $request): Cart
    {
        $user = $request->user();
        if ($user) {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
        } else {
            $sessionToken = $request->header('X-Session-Token') ?? $request->cookie('cart_token') ?? session()->getId();
            $cart = Cart::firstOrCreate(['session_id' => $sessionToken]);
        }
        return $cart;
    }

    /**
     * Get current cart details and recalculated breakdown.
     */
    public function index(Request $request): JsonResponse
    {
        $cart = $this->getCart($request);
        $cart->load('items.product');

        $subtotal = 0;
        $items = [];

        foreach ($cart->items as $item) {
            if (!$item->product || !$item->product->is_available) {
                continue;
            }
            $price = $item->product->discount_price ?? $item->product->price;
            $lineTotal = round($price * $item->quantity, 2);
            $subtotal += $lineTotal;

            $items[] = [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'product_slug' => $item->product->slug,
                'image' => $item->product->image,
                'unit_price' => (float) $price,
                'quantity' => $item->quantity,
                'line_total' => $lineTotal,
                'notes' => $item->notes,
            ];
        }

        $discount = (float) ($cart->discount_amount ?? 0);
        $taxRate = 0.05; // 5% cafe tax
        $tax = round(max(0, $subtotal - $discount) * $taxRate, 2);
        $deliveryFee = $subtotal > 30 || $subtotal == 0 ? 0 : 3.50;
        $total = round(max(0, $subtotal - $discount + $tax + $deliveryFee), 2);

        return response()->json([
            'status' => 'success',
            'data' => [
                'cart_id' => $cart->id,
                'items' => $items,
                'item_count' => count($items),
                'subtotal' => $subtotal,
                'coupon_code' => $cart->coupon_code,
                'discount' => $discount,
                'tax' => $tax,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
            ]
        ]);
    }

    /**
     * Add item to cart with server-side validation.
     */
    public function addItem(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid cart item data',
                'errors' => $validator->errors()
            ], 422);
        }

        $product = Product::findOrFail($request->product_id);
        if (!$product->is_available) {
            return response()->json([
                'status' => 'error',
                'message' => 'This product is currently out of stock.'
            ], 400);
        }

        $cart = $this->getCart($request);
        $price = $product->discount_price ?? $product->price;

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity = min(20, $cartItem->quantity + $request->quantity);
            if ($request->filled('notes')) {
                $cartItem->notes = strip_tags($request->notes);
            }
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $price,
                'notes' => strip_tags($request->notes ?? ''),
            ]);
        }

        return $this->index($request);
    }

    /**
     * Update item quantity (with ownership validation).
     */
    public function updateItem(Request $request, int $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $cart = $this->getCart($request);
        $item = CartItem::where('cart_id', $cart->id)->where('id', $id)->first();

        if (!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item not found in your cart (ownership check failed).'
            ], 404);
        }

        $item->quantity = $request->quantity;
        $item->save();

        return $this->index($request);
    }

    /**
     * Remove item from cart (with ownership validation).
     */
    public function removeItem(Request $request, int $id): JsonResponse
    {
        $cart = $this->getCart($request);
        $item = CartItem::where('cart_id', $cart->id)->where('id', $id)->first();

        if (!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item not found in your cart.'
            ], 404);
        }

        $item->delete();

        return $this->index($request);
    }

    /**
     * Apply coupon code to cart.
     */
    public function applyCoupon(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'code' => ['required', 'string', 'max:50'],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $code = strtoupper(trim(strip_tags($request->code)));
        $coupon = Coupon::where('code', $code)->where('is_active', true)->first();

        if (!$coupon) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or expired coupon code.'
            ], 400);
        }

        if ($coupon->valid_until && now()->gt($coupon->valid_until)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Coupon has expired.'
            ], 400);
        }

        $cart = $this->getCart($request);
        $subtotal = 0;
        foreach ($cart->items as $item) {
            $price = $item->product ? ($item->product->discount_price ?? $item->product->price) : 0;
            $subtotal += $price * $item->quantity;
        }

        if ($subtotal < ($coupon->min_order_amount ?? 0)) {
            return response()->json([
                'status' => 'error',
                'message' => "Minimum order of \${$coupon->min_order_amount} required for this coupon."
            ], 400);
        }

        $discount = $coupon->discount_type === 'percentage'
            ? ($subtotal * $coupon->discount_value / 100)
            : $coupon->discount_value;

        if ($coupon->max_discount && $discount > $coupon->max_discount) {
            $discount = $coupon->max_discount;
        }

        $cart->coupon_code = $code;
        $cart->discount_amount = round($discount, 2);
        $cart->save();

        return response()->json([
            'status' => 'success',
            'message' => "Coupon '{$code}' applied! You saved \${$cart->discount_amount}.",
            'discount_amount' => $cart->discount_amount
        ]);
    }
}
