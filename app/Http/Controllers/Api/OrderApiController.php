<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OrderApiController extends Controller
{
    /**
     * List authenticated user's orders (Strict Object Ownership).
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $orders = Order::where('user_id', $user->id)
            ->with(['items.product:id,name,image', 'payment:id,order_id,method,status,transaction_id'])
            ->latest()
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $orders->items(),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'total' => $orders->total(),
            ]
        ]);
    }

    /**
     * View specific order with Object Ownership Enforcement.
     */
    public function show(Request $request, string $orderNumber): JsonResponse
    {
        $user = $request->user();

        $order = Order::where('order_number', $orderNumber)
            ->with(['items.product:id,name,image', 'payment'])
            ->first();

        if (!$order) {
            return response()->json(['status' => 'error', 'message' => 'Order not found.'], 404);
        }

        // OBJECT OWNERSHIP CHECK: Only the customer who placed the order or staff/admin can view it!
        if ($order->user_id !== $user->id && !$user->isAdmin() && !$user->isStaff()) {
            AuditLog::log('unauthorized_order_access_attempt', [
                'user_id' => $user->id,
                'target_order' => $orderNumber,
                'ip' => $request->ip()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden: You do not have permission to access this order resource.'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'data' => $order
        ]);
    }

    /**
     * Place order via API with server-side price validation.
     */
    public function checkout(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'delivery_type' => ['required', 'in:delivery,takeaway'],
            'delivery_address' => ['required_if:delivery_type,delivery', 'nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'payment_method' => ['required', 'in:cod,stripe,razorpay,card'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $cart = Cart::where('user_id', $user->id)->with('items.product')->first();
        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Your cart is empty. Please add items before checking out.'
            ], 400);
        }

        // SERVER-SIDE PRICE COMPUTATION - Never trust frontend amounts
        $subtotal = 0;
        $orderItemsData = [];

        foreach ($cart->items as $cartItem) {
            $product = $cartItem->product;
            if (!$product || !$product->is_available) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Item '{$product->name}' is no longer available."
                ], 400);
            }

            $unitPrice = $product->discount_price ?? $product->price;
            $lineTotal = round($unitPrice * $cartItem->quantity, 2);
            $subtotal += $lineTotal;

            $orderItemsData[] = [
                'product_id' => $product->id,
                'quantity' => $cartItem->quantity,
                'price' => $unitPrice,
                'subtotal' => $lineTotal,
                'notes' => $cartItem->notes,
            ];
        }

        $discount = (float) ($cart->discount_amount ?? 0);
        $tax = round(max(0, $subtotal - $discount) * 0.05, 2);
        $deliveryFee = ($request->delivery_type === 'delivery' && $subtotal < 30) ? 3.50 : 0.00;
        $finalTotal = round(max(0, $subtotal - $discount + $tax + $deliveryFee), 2);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'CH-' . strtoupper(Str::random(8)),
                'customer_name' => strip_tags($request->customer_name),
                'customer_email' => strtolower(trim($request->customer_email)),
                'customer_phone' => preg_replace('/[^0-9+\-() ]/', '', $request->customer_phone),
                'order_type' => $request->delivery_type,
                'delivery_address' => strip_tags($request->delivery_address ?? ''),
                'delivery_city' => strip_tags($request->city ?? ''),
                'delivery_postal_code' => strip_tags($request->postal_code ?? ''),
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'tax_amount' => $tax,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $finalTotal,
                'order_status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'completed',
                'delivery_notes' => strip_tags($request->notes ?? ''),
            ]);

            foreach ($orderItemsData as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            Payment::create([
                'order_id' => $order->id,
                'amount' => $finalTotal,
                'method' => $request->payment_method,
                'status' => $request->payment_method === 'cod' ? 'pending' : 'completed',
                'transaction_id' => 'TXN-' . strtoupper(Str::random(12)),
            ]);

            // Clear user's cart
            $cart->items()->delete();
            $cart->update(['coupon_code' => null, 'discount_amount' => 0]);

            AuditLog::log('api_order_created', [
                'user_id' => $user->id,
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total' => $finalTotal
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Order placed successfully',
                'data' => [
                    'order_number' => $order->order_number,
                    'total' => $order->total,
                    'status' => $order->status,
                    'delivery_type' => $order->delivery_type,
                ]
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to process order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Public order tracking status by order number.
     */
    public function track(string $orderNumber): JsonResponse
    {
        $order = Order::where('order_number', $orderNumber)->first(['order_number', 'status', 'created_at', 'delivery_type']);

        if (!$order) {
            return response()->json(['status' => 'error', 'message' => 'Order not found.'], 404);
        }

        $stages = ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered'];
        $currentStageIndex = array_search($order->status, $stages);

        return response()->json([
            'status' => 'success',
            'data' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'delivery_type' => $order->delivery_type,
                'placed_at' => $order->created_at->format('M d, Y h:i A'),
                'progress_step' => $currentStageIndex !== false ? $currentStageIndex + 1 : 1,
                'total_steps' => count($stages),
            ]
        ]);
    }
}
