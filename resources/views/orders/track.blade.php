@extends('layouts.app')

@section('title', 'Track Order | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-xl mx-auto mb-10 gsap-reveal">
            <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Live Kitchen Tracker</span>
            <h1 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-1">Track Your Order</h1>
            <p class="text-xs text-st-cream/60 mt-2">Enter your unique order number to check kitchen and dispatch progress.</p>
        </div>

        <!-- Search Order Bar -->
        <div class="bg-st-obsidian rounded-3xl p-4 sm:p-6 border border-white/10 shadow-2xl mb-8 gsap-reveal card-interactive">
            <form action="{{ route('order.track') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-st-cream/40"></i>
                    <input type="text" name="order_number" value="{{ $orderNumber }}" placeholder="Enter Order # (e.g. ORD-20261127-1001)" required class="w-full pl-12 pr-4 py-3 rounded-2xl bg-white/5 border border-white/15 text-xs text-st-cream font-mono uppercase focus:outline-none focus:ring-1 focus:ring-st-gold">
                </div>
                <button type="submit" class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-8 py-3 rounded-2xl transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                    Track Order &rarr;
                </button>
            </form>
        </div>

        @if($order)
        <!-- Order Progress Details Card -->
        <div class="bg-st-obsidian rounded-3xl p-6 sm:p-10 border border-white/10 shadow-2xl space-y-8 gsap-reveal-scale card-interactive">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-white/10 gap-4">
                <div>
                    <span class="text-xs text-st-cream/50 block">Order Status:</span>
                    <h2 class="font-cinzel text-2xl font-bold text-st-cream flex items-center gap-2">
                        <span class="inline-block w-3 h-3 rounded-full {{ $order->order_status === 'delivered' ? 'bg-emerald-400' : 'bg-st-gold animate-pulse' }}"></span>
                        {{ strtoupper(str_replace('_', ' ', $order->order_status)) }}
                    </h2>
                </div>
                <div class="text-left sm:text-right">
                    <p class="font-mono text-sm font-bold text-st-gold">{{ $order->order_number }}</p>
                    <p class="text-xs text-st-cream/60">Placed on {{ $order->created_at->format('M d, Y - h:i A') }}</p>
                </div>
            </div>

            <!-- Progress Tracker Stages -->
            @php
                $statuses = ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'delivered'];
                $currentIndex = array_search($order->order_status, $statuses);
                if($currentIndex === false && $order->order_status === 'cancelled') $currentIndex = -1;
            @endphp

            @if($order->order_status === 'cancelled')
            <div class="bg-rose-950/60 border border-rose-500/30 rounded-2xl p-4 text-center text-rose-300">
                <i class="fa-solid fa-ban text-2xl text-rose-400 mb-1"></i>
                <p class="font-bold text-sm">This order has been cancelled.</p>
                <p class="text-xs mt-1">If you have any questions, please reach out to our barista team.</p>
            </div>
            @else
            <div>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-center">
                    
                    <!-- 1. Placed -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-base mb-2 {{ $currentIndex >= 0 ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold font-bold' : 'bg-white/5 text-st-cream/30 border border-white/10' }}">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <span class="text-xs font-bold {{ $currentIndex >= 0 ? 'text-st-cream' : 'text-st-cream/40' }}">Order Placed</span>
                    </div>

                    <!-- 2. Confirmed -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-base mb-2 {{ $currentIndex >= 1 ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold font-bold' : 'bg-white/5 text-st-cream/30 border border-white/10' }}">
                            <i class="fa-solid fa-check-double"></i>
                        </div>
                        <span class="text-xs font-bold {{ $currentIndex >= 1 ? 'text-st-cream' : 'text-st-cream/40' }}">Confirmed</span>
                    </div>

                    <!-- 3. Preparing -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-base mb-2 {{ $currentIndex >= 2 ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold font-bold' : 'bg-white/5 text-st-cream/30 border border-white/10' }}">
                            <i class="fa-solid fa-fire-burner"></i>
                        </div>
                        <span class="text-xs font-bold {{ $currentIndex >= 2 ? 'text-st-cream' : 'text-st-cream/40' }}">Brewing & Baking</span>
                    </div>

                    <!-- 4. Ready / Out -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-base mb-2 {{ $currentIndex >= 4 ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold font-bold' : 'bg-white/5 text-st-cream/30 border border-white/10' }}">
                            <i class="fa-solid fa-motorcycle"></i>
                        </div>
                        <span class="text-xs font-bold {{ $currentIndex >= 4 ? 'text-st-cream' : 'text-st-cream/40' }}">Out for Delivery</span>
                    </div>

                    <!-- 5. Delivered -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-base mb-2 {{ $currentIndex >= 5 ? 'bg-emerald-500 text-st-dark shadow-md font-bold' : 'bg-white/5 text-st-cream/30 border border-white/10' }}">
                            <i class="fa-solid fa-house-circle-check"></i>
                        </div>
                        <span class="text-xs font-bold {{ $currentIndex >= 5 ? 'text-emerald-400' : 'text-st-cream/40' }}">Delivered</span>
                    </div>

                </div>
            </div>
            @endif

            <!-- Delivery & Details Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-6 border-t border-white/10 text-xs">
                <div>
                    <h4 class="font-cinzel font-bold text-sm text-st-gold mb-2">Delivery Destination</h4>
                    <p class="text-st-cream font-medium">{{ $order->customer_name }}</p>
                    <p class="text-st-cream/70">{{ $order->customer_phone }}</p>
                    <p class="text-st-cream/70">{{ $order->delivery_address ?? 'Takeaway pickup at counter' }}</p>
                </div>
                <div>
                    <h4 class="font-cinzel font-bold text-sm text-st-gold mb-2">Order Items ({{ $order->items->count() }})</h4>
                    <ul class="space-y-1 text-st-cream/80">
                        @foreach($order->items as $item)
                        <li class="flex justify-between">
                            <span>{{ $item->product_name }} &times; {{ $item->quantity }}</span>
                            <span class="font-mono text-st-gold font-bold">${{ number_format($item->subtotal, 2) }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- WhatsApp help button -->
            <div class="pt-4 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-xs text-st-cream/60 gap-2">
                <span>Need to modify delivery instructions or check rider location?</span>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $globalSettings['whatsapp_number'] ?? '15557654321') }}?text={{ urlencode('Hi CAFE! I am asking about my order: ' . $order->order_number) }}" target="_blank" class="text-emerald-400 font-bold hover:underline flex items-center gap-1">
                    <i class="fa-brands fa-whatsapp text-sm"></i> WhatsApp Support
                </a>
            </div>

        </div>
        @endif

    </div>
</section>

@endsection
