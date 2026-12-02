@extends('layouts.app')

@section('title', 'Your Order Basket | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="pt-24 sm:pt-28 pb-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 gsap-reveal">
            <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Atelier Basket</span>
            <h1 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-1">Review Your Selections</h1>
        </div>

        @if(!$cart || $cart->items->isEmpty())
        <div class="bg-st-obsidian rounded-3xl p-12 text-center border border-white/10 max-w-lg mx-auto shadow-2xl gsap-reveal-scale card-interactive">
            <div class="w-20 h-20 rounded-full bg-white/5 text-st-gold flex items-center justify-center text-3xl mx-auto mb-4 border border-white/10 anim-float">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <h3 class="font-cinzel text-2xl font-bold text-st-cream">Your basket is empty</h3>
            <p class="text-xs text-st-cream/60 mt-2 mb-6 font-light">Explore our award-winning signature 3D cloud drinks and fresh bakes.</p>
            <a href="{{ route('menu') }}" class="inline-flex bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-8 py-3 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                Explore The Menu &rarr;
            </a>
        </div>
        @else

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Items Table (Left 8 cols) -->
            <div class="lg:col-span-8 bg-st-obsidian rounded-3xl p-6 sm:p-8 border border-white/10 shadow-2xl space-y-6 gsap-reveal-left">
                
                <!-- Free delivery indicator -->
                @php
                    $freeThreshold = (float)($globalSettings['free_delivery_threshold'] ?? 35);
                    $diff = $freeThreshold - $subtotal;
                @endphp
                @if($diff > 0)
                <div class="bg-white/5 border border-st-gold/30 rounded-2xl p-4 flex items-center gap-3 text-xs text-st-gold">
                    <i class="fa-solid fa-truck text-st-gold text-sm anim-float"></i>
                    <span>Add <strong>${{ number_format($diff, 2) }}</strong> more to unlock <strong>FREE Direct Delivery</strong>!</span>
                </div>
                @else
                <div class="bg-emerald-950/60 border border-emerald-500/30 rounded-2xl p-4 flex items-center gap-3 text-xs text-emerald-300 font-medium anim-glow-pulse">
                    <i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
                    <span>Congratulations! You qualify for <strong>FREE Direct Delivery</strong>!</span>
                </div>
                @endif

                <div class="divide-y divide-white/10">
                    @foreach($cart->items as $item)
                    <div class="py-6 flex flex-col sm:flex-row items-center justify-between gap-4 group hover:bg-white/[0.02] -mx-4 px-4 rounded-2xl transition duration-300">
                        
                        <div class="flex items-center gap-4 w-full sm:w-auto">
                            <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-20 h-20 rounded-2xl object-cover bg-st-dark border border-white/10 group-hover:scale-105 transition duration-300">
                            <div>
                                <span class="text-[10px] font-bold text-st-caramel uppercase tracking-wider">{{ $item->product->category->name ?? 'Drink' }}</span>
                                <h4 class="font-cinzel font-bold text-base text-st-cream group-hover:text-st-gold transition-colors">{{ $item->product->name }}</h4>
                                <span class="text-sm font-extrabold text-st-gold">
                                    ${{ number_format($item->price, 2) }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto">
                            <!-- Quantity Controls -->
                            <div class="flex items-center border border-white/15 rounded-full bg-white/5 p-1 shadow-inner">
                                <form action="{{ route('cart.update') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="quantity" value="{{ max(1, $item->quantity - 1) }}">
                                    <button type="submit" class="w-7 h-7 rounded-full text-st-cream hover:bg-white/10 flex items-center justify-center text-xs transition active:scale-90">
                                        <i class="fa-solid fa-minus"></i>
                                    </button>
                                </form>
                                <span class="px-3 text-xs font-bold text-st-cream">{{ $item->quantity }}</span>
                                <form action="{{ route('cart.update') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                    <button type="submit" class="w-7 h-7 rounded-full text-st-cream hover:bg-white/10 flex items-center justify-center text-xs transition active:scale-90">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </form>
                            </div>

                            <span class="font-cinzel font-bold text-base text-st-cream">
                                ${{ number_format($item->subtotal, 2) }}
                            </span>

                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-st-cream/40 hover:text-rose-400 p-2 text-sm transition hover:scale-110 active:scale-95" title="Remove item">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                    @endforeach
                </div>

            </div>

            <!-- Order Summary (Right 4 cols) -->
            <div class="lg:col-span-4 bg-st-obsidian rounded-3xl p-6 sm:p-8 border border-white/10 shadow-2xl space-y-6 gsap-reveal-right card-interactive">
                
                <h3 class="font-cinzel text-xl font-bold text-st-cream border-b border-white/10 pb-4">Order Summary</h3>

                <!-- Coupon Form -->
                <form action="{{ route('cart.coupon.apply') }}" method="POST" class="space-y-2">
                    @csrf
                    <label class="block text-[11px] font-bold text-st-cream/60 uppercase tracking-widest">Atelier Promo Code</label>
                    <div class="flex gap-2">
                        <input type="text" name="code" value="{{ $cart->coupon_code }}" placeholder="e.g. WELCOME20" class="flex-1 px-4 py-2.5 rounded-full bg-white/5 border border-white/15 text-xs text-st-cream placeholder-white/30 uppercase focus:outline-none focus:ring-1 focus:ring-st-gold font-mono">
                        <button type="submit" class="px-5 py-2.5 rounded-full bg-white/10 hover:bg-st-caramel text-st-cream hover:text-white text-xs font-bold transition btn-shimmer">
                            Apply
                        </button>
                    </div>
                </form>

                @if($cart->coupon_code)
                <div class="p-3 bg-st-caramel/15 border border-st-caramel/30 rounded-2xl flex items-center justify-between text-xs text-st-gold anim-glow-pulse">
                    <span>Coupon <strong>{{ $cart->coupon_code }}</strong> Applied</span>
                    <form action="{{ route('cart.coupon.remove') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-rose-400 hover:underline text-[11px] font-bold">Remove</button>
                    </form>
                </div>
                @endif

                <!-- Calculation Breakdown -->
                <div class="space-y-3 text-xs text-st-cream/70 pt-2 border-t border-white/10">
                    <div class="flex justify-between">
                        <span>Items Subtotal</span>
                        <span class="font-mono text-st-cream">${{ number_format($subtotal, 2) }}</span>
                    </div>

                    @if($discount > 0)
                    <div class="flex justify-between text-emerald-400">
                        <span>Voucher Discount</span>
                        <span class="font-mono">-${{ number_format($discount, 2) }}</span>
                    </div>
                    @endif

                    <div class="flex justify-between">
                        <span>Estimated Tax (5%)</span>
                        <span class="font-mono text-st-cream">${{ number_format($taxAmount, 2) }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span>Delivery Fee</span>
                        <span class="font-mono text-st-cream">
                            {{ $deliveryFee == 0 ? 'FREE' : '$' . number_format($deliveryFee, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between text-base font-cinzel font-extrabold text-st-gold pt-3 border-t border-white/10">
                        <span>Total Due</span>
                        <span class="text-xl">${{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout') }}" class="w-full block text-center py-4 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs uppercase tracking-widest shadow-glow-gold hover:scale-[1.02] active:scale-95 transition btn-shimmer btn-magnetic">
                    Proceed to Checkout &rarr;
                </a>

            </div>

        </div>
        @endif

    </div>
</section>

@endsection
