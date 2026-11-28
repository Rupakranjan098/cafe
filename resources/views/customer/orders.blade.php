@extends('layouts.app')

@section('title', 'My Orders | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 gsap-reveal">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Order History</span>
                <h1 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-1">My Orders</h1>
            </div>
            <a href="{{ route('menu') }}" class="inline-flex bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-6 py-2.5 rounded-full transition shadow-glow-gold hover:scale-105 self-start btn-shimmer btn-magnetic">
                Order Again &rarr;
            </a>
        </div>

        <div class="bg-st-obsidian rounded-3xl border border-white/10 shadow-2xl overflow-hidden gsap-reveal card-interactive">
            @if($orders->isEmpty())
            <div class="p-12 text-center gsap-reveal-scale">
                <div class="w-16 h-16 rounded-full bg-white/5 text-st-gold flex items-center justify-center text-3xl mx-auto mb-3 border border-white/10 anim-float">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <h3 class="font-cinzel font-bold text-xl text-st-cream">No orders placed yet</h3>
                <p class="text-xs text-st-cream/60 mt-1 mb-6">Explore our menu and experience handcrafted specialty coffee today.</p>
                <a href="{{ route('menu') }}" class="inline-block bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-extrabold px-6 py-2.5 rounded-full shadow-glow-gold hover:scale-105 transition btn-shimmer">
                    Explore Menu &rarr;
                </a>
            </div>
            @else
            <div class="divide-y divide-white/10">
                @foreach($orders as $order)
                <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-white/[0.02] transition duration-300">
                    <div class="space-y-1">
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-bold text-sm text-st-cream">{{ $order->order_number }}</span>
                            <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ $order->order_status === 'delivered' ? 'bg-emerald-950 text-emerald-400 border border-emerald-500/30' : 'bg-st-caramel/20 text-st-gold border border-st-gold/30' }}">
                                {{ str_replace('_', ' ', $order->order_status) }}
                            </span>
                        </div>
                        <p class="text-xs text-st-cream/60">
                            Placed on {{ $order->created_at->format('M d, Y - h:i A') }} &bull; {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}
                        </p>
                        <div class="pt-1 text-xs text-st-cream/80">
                            {{ $order->items->pluck('product_name')->join(', ') }}
                        </div>
                    </div>

                    <div class="flex items-center justify-between lg:justify-end gap-6 border-t lg:border-t-0 pt-3 lg:pt-0 border-white/10">
                        <div class="text-right">
                            <span class="text-[10px] text-st-cream/50 block uppercase font-bold tracking-wider">Total Amount</span>
                            <span class="font-cinzel font-bold text-lg text-st-gold">
                                ${{ number_format($order->total_amount, 2) }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('order.confirmation', $order->order_number) }}" class="text-xs font-bold text-st-cream/80 hover:text-white px-3.5 py-2 rounded-xl border border-white/15 hover:border-st-gold transition">
                                Invoice
                            </a>
                            <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-extrabold px-4 py-2 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer">
                                Track
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="p-6 border-t border-white/10">
                {{ $orders->links() }}
            </div>
            @endif
        </div>

    </div>
</section>

@endsection
