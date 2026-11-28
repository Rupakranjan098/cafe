@extends('layouts.app')

@section('title', 'Order Confirmed #' . $order->order_number . ' | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Confirmation Card -->
        <div class="bg-st-obsidian rounded-3xl p-8 sm:p-12 border border-white/10 shadow-2xl text-center gsap-reveal-scale card-interactive">
            
            <!-- Animated Icon -->
            <div class="w-20 h-20 rounded-full bg-emerald-950/60 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-4xl mx-auto mb-6 shadow-glow-gold anim-float">
                <i class="fa-solid fa-check"></i>
            </div>

            <span class="text-xs font-bold uppercase tracking-widest text-emerald-400 bg-emerald-950/80 px-3 py-1 rounded-full border border-emerald-500/30">
                Order Received & Queued
            </span>

            <h1 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-3">
                Thank You, {{ $order->customer_name }}!
            </h1>

            <p class="text-sm text-st-cream/70 mt-2 max-w-md mx-auto font-light">
                Your order has been forwarded to our head barista. We are warming the portafilters and preparing your handcrafted creations.
            </p>

            <!-- Order Badge Details -->
            <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-2xl bg-white/5 border border-white/10 text-left">
                <div>
                    <span class="text-[10px] uppercase font-bold text-st-gold block tracking-wider">Order Number</span>
                    <span class="font-mono font-bold text-xs text-st-cream">{{ $order->order_number }}</span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-st-gold block tracking-wider">Fulfillment</span>
                    <span class="font-bold text-xs text-st-cream uppercase">{{ str_replace('_', ' ', $order->order_type) }}</span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-st-gold block tracking-wider">Payment</span>
                    <span class="font-bold text-xs text-emerald-400 uppercase">{{ $order->payment_method }} ({{ $order->payment_status }})</span>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-st-gold block tracking-wider">Est. Time</span>
                    <span class="font-bold text-xs text-st-cream">{{ $order->estimated_delivery_time ?? '20-30 mins' }}</span>
                </div>
            </div>

            <!-- Items Ordered Breakdown -->
            <div class="mt-8 text-left border-t border-white/10 pt-6">
                <h3 class="font-cinzel font-bold text-base text-st-cream mb-4">Ordered Items</h3>
                <div class="divide-y divide-white/10 text-xs">
                    @foreach($order->items as $item)
                    <div class="py-3 flex justify-between items-center">
                        <div>
                            <span class="font-bold text-st-cream">{{ $item->product_name }}</span>
                            <span class="text-st-cream/50 ml-2">&times; {{ $item->quantity }}</span>
                            @if($item->notes)
                            <p class="text-[10px] text-st-gold italic">Instruction: {{ $item->notes }}</p>
                            @endif
                        </div>
                        <span class="font-mono text-st-gold font-bold">${{ number_format($item->subtotal, 2) }}</span>
                    </div>
                    @endforeach
                </div>

                <!-- Totals -->
                <div class="pt-4 border-t border-white/10 space-y-1.5 text-xs text-st-cream/70">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span class="font-mono text-st-cream">${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Tax</span>
                        <span class="font-mono text-st-cream">${{ number_format($order->tax_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Delivery</span>
                        <span class="font-mono text-st-cream">{{ $order->delivery_fee == 0 ? 'FREE' : '$' . number_format($order->delivery_fee, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-400 font-bold">
                        <span>Coupon Savings</span>
                        <span class="font-mono">-${{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                    @endif
                    <div class="pt-2 border-t border-white/10 flex justify-between font-cinzel font-extrabold text-base text-st-gold">
                        <span>Total Paid / Payable</span>
                        <span class="text-xl">${{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="w-full sm:w-auto bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-8 py-3.5 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                    <i class="fa-solid fa-map-location-dot mr-2"></i> Track Live Status
                </a>
                <a href="{{ route('menu') }}" class="w-full sm:w-auto border border-white/20 hover:border-st-gold text-st-cream font-bold text-xs px-8 py-3.5 rounded-full transition btn-magnetic">
                    Continue Browsing
                </a>
            </div>

        </div>

    </div>
</section>

@endsection
