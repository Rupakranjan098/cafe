@extends('layouts.admin')

@section('title', 'Order #' . $order->order_number . ' | Coffee Haven Admin')
@section('page_title', 'Order Details: ' . $order->order_number)

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-2xl text-gray-900">Order #{{ $order->order_number }}</h3>
            <p class="text-xs text-gray-500">Placed on {{ $order->created_at->format('l, F j, Y - h:i A') }}</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('order.confirmation', $order->order_number) }}" target="_blank" class="px-4 py-2 rounded-full border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 transition">
                <i class="fa-solid fa-print mr-1"></i> Public Invoice
            </a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-full bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-800 transition">
                &larr; Back to Orders
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left 8 cols: Order Items & Customer details -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Items Table -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/80 shadow-sm">
                <h4 class="font-serif font-bold text-lg text-gray-900 mb-4">Kitchen Order Ticket (Items)</h4>
                
                <div class="divide-y divide-gray-100 text-xs">
                    @foreach($order->items as $item)
                    <div class="py-4 flex items-center justify-between">
                        <div>
                            <span class="font-bold text-sm text-gray-900">{{ $item->product_name }}</span>
                            <span class="text-gray-500 ml-2">&times; {{ $item->quantity }}</span>
                            @if($item->notes)
                            <p class="text-amber-800 font-semibold bg-amber-50 px-2 py-0.5 rounded mt-1 inline-block">
                                <i class="fa-regular fa-comment-dots mr-1"></i> Note: {{ $item->notes }}
                            </p>
                            @endif
                        </div>
                        <span class="font-bold text-gray-900 font-mono text-sm">
                            {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($item->subtotal, 2) }}
                        </span>
                    </div>
                    @endforeach
                </div>

                <!-- Price summary -->
                <div class="pt-4 border-t border-gray-200 space-y-1.5 text-xs text-gray-700">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span>{{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Tax</span>
                        <span>{{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($order->tax_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Delivery Charge</span>
                        <span>{{ $order->delivery_fee == 0 ? 'FREE' : ($globalSettings['currency_symbol'] ?? '₹') . number_format($order->delivery_fee, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-700 font-bold">
                        <span>Coupon Savings ({{ $order->coupon->code ?? '' }})</span>
                        <span>-{{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                    @endif
                    <div class="pt-2 border-t border-gray-200 flex justify-between font-serif font-bold text-base text-gray-900">
                        <span>Grand Total</span>
                        <span>{{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Customer & Destination Details -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/80 shadow-sm grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
                <div>
                    <h4 class="font-serif font-bold text-base text-gray-900 mb-2">Customer Profile</h4>
                    <p class="font-bold text-gray-900">{{ $order->customer_name }}</p>
                    <p class="text-gray-600">{{ $order->customer_email }}</p>
                    <p class="text-gray-600">{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <h4 class="font-serif font-bold text-base text-gray-900 mb-2">Delivery Instructions</h4>
                    <p class="text-gray-900 font-medium">{{ $order->delivery_address ?? 'Takeaway pickup at cafe' }}</p>
                    @if($order->delivery_city)
                    <p class="text-gray-600">{{ $order->delivery_city }} ({{ $order->delivery_postal_code }})</p>
                    @endif
                    @if($order->delivery_notes)
                    <p class="text-amber-800 font-semibold bg-amber-50 p-2 rounded mt-2">
                        Instructions: {{ $order->delivery_notes }}
                    </p>
                    @endif
                </div>
            </div>

        </div>

        <!-- Right 4 cols: Live Status Updater -->
        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-coffee space-y-4">
                <h4 class="font-serif font-bold text-lg text-gray-900 pb-2 border-b border-gray-100">Update Order Status</h4>

                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Kitchen / Delivery Status</label>
                        <select name="order_status" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                            <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending (Received)</option>
                            <option value="confirmed" {{ $order->order_status === 'confirmed' ? 'selected' : '' }}>Confirmed by Barista</option>
                            <option value="preparing" {{ $order->order_status === 'preparing' ? 'selected' : '' }}>Preparing / Brewing</option>
                            <option value="ready" {{ $order->order_status === 'ready' ? 'selected' : '' }}>Ready for Pickup/Dispatch</option>
                            <option value="out_for_delivery" {{ $order->order_status === 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                            <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered / Completed</option>
                            <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Payment Status</label>
                        <select name="payment_status" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                            <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs py-3 rounded-xl transition shadow">
                        Update Status
                    </button>
                </form>

                <div class="pt-3 border-t border-gray-100 text-[11px] text-gray-500 space-y-1">
                    <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
                    @if($order->payment)
                    <p><strong>Transaction ID:</strong> {{ $order->payment->transaction_id }}</p>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
