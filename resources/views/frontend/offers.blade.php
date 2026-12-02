@extends('layouts.app')

@section('title', 'Special Offers & Coupons | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="bg-st-obsidian text-white pt-24 sm:pt-28 pb-16 border-b border-white/10 text-center relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 gsap-reveal">
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Exclusive Savings</span>
        <h1 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream mt-1">Offers & Discount Vouchers</h1>
        <p class="text-sm text-st-cream/70 max-w-xl mx-auto mt-2 font-light">
            Save on artisanal cold brews, signature 3D cloud drinks, and European dessert platters with these active deals.
        </p>
    </div>
</section>

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Featured Promotional Banners -->
        <div class="gsap-reveal">
            <h2 class="font-cinzel text-2xl font-bold text-st-cream mb-6">Seasonal Promotions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 gsap-stagger-parent">
                @foreach($offers as $offer)
                <div class="bg-st-obsidian rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex flex-col justify-between card-interactive">
                    @if($offer->image_path)
                    <div class="h-48 overflow-hidden bg-st-dark relative">
                        <img src="{{ $offer->image_path }}" alt="{{ $offer->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    @endif
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            @if($offer->badge_text)
                            <span class="inline-block bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-2">
                                {{ $offer->badge_text }}
                            </span>
                            @endif
                            <h3 class="font-cinzel font-bold text-lg text-st-cream group-hover:text-st-gold transition-colors">{{ $offer->title }}</h3>
                            <p class="text-xs text-st-cream/60 mt-2 leading-relaxed">{{ $offer->subtitle }}</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                            <span class="font-bold text-xs text-st-gold font-mono tracking-wider">
                                CODE: {{ $offer->code ?? 'WELCOME20' }}
                            </span>
                            <a href="{{ route('menu') }}" class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-4 py-2 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer">
                                Order Now
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Available Coupon Codes to Copy -->
        <div class="pt-8 border-t border-white/10 gsap-reveal">
            <h2 class="font-cinzel text-2xl font-bold text-st-cream mb-6">Redeemable Coupon Codes</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 gsap-stagger-parent">
                @foreach($coupons as $coupon)
                <div class="bg-st-obsidian rounded-3xl p-6 border-2 border-dashed border-st-caramel/50 shadow-2xl relative flex flex-col justify-between card-interactive hover:border-st-gold">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-mono font-bold text-sm text-st-gold bg-white/5 border border-white/10 px-3 py-1 rounded-xl shadow-inner">
                                {{ $coupon->code }}
                            </span>
                            <span class="text-xs font-bold text-emerald-400 bg-emerald-950/80 border border-emerald-500/30 px-2.5 py-0.5 rounded-full">
                                {{ $coupon->discount_type === 'percentage' ? $coupon->discount_amount . '% OFF' : '$' . $coupon->discount_amount . ' OFF' }}
                            </span>
                        </div>
                        <h4 class="font-cinzel font-bold text-base text-st-cream">{{ $coupon->title }}</h4>
                        <p class="text-xs text-st-cream/60 mt-1">{{ $coupon->description }}</p>
                        <p class="text-[10px] text-st-cream/40 mt-2">
                            Min spend: ${{ $coupon->min_spend }}
                            @if($coupon->max_discount) | Max discount: ${{ $coupon->max_discount }} @endif
                        </p>
                    </div>

                    <button onclick="copyCouponCode('{{ $coupon->code }}')" class="mt-5 w-full bg-white/10 hover:bg-gradient-to-r hover:from-st-caramel hover:to-st-gold text-st-cream hover:text-st-dark font-bold text-xs py-2.5 rounded-xl transition flex items-center justify-center gap-1.5 shadow-sm border border-white/15 hover:border-transparent btn-shimmer">
                        <i class="fa-regular fa-copy"></i>
                        <span>Copy Coupon Code</span>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    function copyCouponCode(code) {
        navigator.clipboard.writeText(code).then(() => {
            showToast(`Coupon code ${code} copied to clipboard!`);
        });
    }
</script>
@endpush
