@extends('layouts.app')

@section('title', 'Our Story & Atelier Craft | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<!-- Header Banner -->
<section class="bg-st-obsidian text-st-cream pt-24 sm:pt-28 pb-20 border-b border-white/10 text-center relative overflow-hidden gsap-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <span class="text-xs font-bold uppercase tracking-[0.28em] text-st-gold font-syne">The Atelier Philosophy</span>
        <h1 class="font-cinzel text-4xl sm:text-5xl lg:text-6xl font-extrabold text-st-cream mt-2 tracking-tight">The Story of CAFE</h1>
        <p class="text-sm sm:text-base text-st-cream/70 max-w-2xl mx-auto mt-3 font-light leading-relaxed">
            Born out of an uncompromising obsession: to engineer the ultimate harmony of slow cold-extraction, velvety molecular cloud foam, and single-origin roast profiles.
        </p>
    </div>
</section>

<!-- Story Section -->
<section class="py-24 bg-st-dark relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <div class="lg:col-span-6 relative gsap-reveal-left">
                <div class="h-96 sm:h-[500px] rounded-3xl overflow-hidden shadow-2xl border border-white/10 card-interactive">
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=80" alt="CAFE Atelier" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                </div>
                <div class="absolute -bottom-6 -right-6 bg-st-obsidian/95 backdrop-blur-xl text-st-cream p-6 rounded-3xl shadow-2xl max-w-xs hidden sm:block border border-st-gold/40 anim-float">
                    <p class="font-cinzel font-extrabold text-lg text-st-gold">Sensory Architecture</p>
                    <p class="text-xs text-st-cream/70 mt-1 font-light leading-relaxed">Direct-trade micro-lots roasted slowly and paired with house-spun caramel and nitrogen cloud foam.</p>
                </div>
            </div>

            <div class="lg:col-span-6 space-y-6 gsap-reveal-right">
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Sweet Meets Bold</span>
                <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-extrabold text-st-cream tracking-tight leading-tight">
                    Where Molecular Craft Meets Timeless Roasting
                </h2>
                
                <p class="text-sm sm:text-base text-st-cream/80 font-light leading-relaxed">
                    CAFE is an experimental coffee brand founded in the pursuit of sensory transcendence. We view each extraction not as routine, but as a balanced formula: high-altitude heirloom beans, 20-hour glacier immersion, and silky artisanal cloud foam.
                </p>

                <p class="text-xs sm:text-sm text-st-cream/70 font-light leading-relaxed">
                    We eliminate the sharp bitterness of traditional roasts through ultra-slow micro-filtration. The result is a velvety, sweet-meets-bold sip that lingers with notes of dark cocoa ganache, wildflower honey, and golden amber caramel.
                </p>

                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/10 text-center">
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 card-interactive">
                        <span class="font-cinzel font-extrabold text-2xl sm:text-3xl text-st-gold block">100%</span>
                        <span class="text-[11px] text-st-cream/60 uppercase tracking-wider font-semibold">Single Origin</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 card-interactive">
                        <span class="font-cinzel font-extrabold text-2xl sm:text-3xl text-st-gold block">20 HR</span>
                        <span class="text-[11px] text-st-cream/60 uppercase tracking-wider font-semibold">Cold Steep</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 card-interactive">
                        <span class="font-cinzel font-extrabold text-2xl sm:text-3xl text-st-gold block">50K+</span>
                        <span class="text-[11px] text-st-cream/60 uppercase tracking-wider font-semibold">Cloud Sips</span>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ route('menu') }}" class="btn-shimmer btn-magnetic inline-flex items-center gap-2 bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs uppercase tracking-widest px-8 py-3.5 rounded-full shadow-glow-gold hover:scale-105 transition">
                        <span>Taste The Collection</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-24 bg-st-obsidian border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-16 gsap-reveal">
            <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">The Alchemists</span>
            <h2 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-2 tracking-tight">Meet Our Master Craftsmen</h2>
            <p class="text-xs sm:text-sm text-st-cream/70 font-light mt-2">Dedicated roasters, sensory sommeliers, and French pastry masters.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 gsap-stagger-parent">
            @foreach($team as $member)
            <div class="card-interactive bg-st-dark/80 rounded-3xl overflow-hidden border border-white/10 hover:border-st-gold/40 shadow-2xl group text-center p-8 flex flex-col justify-between">
                <div>
                    <div class="w-32 h-32 rounded-full overflow-hidden mx-auto mb-6 p-1 bg-gradient-to-br from-st-caramel to-st-gold shadow-glow-gold">
                        <img src="{{ $member['image'] }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover rounded-full group-hover:scale-110 transition duration-500">
                    </div>
                    <h3 class="font-cinzel font-bold text-xl text-st-cream group-hover:text-st-gold transition-colors">{{ $member['name'] }}</h3>
                    <span class="text-xs font-bold uppercase tracking-widest text-st-caramel block mt-1">{{ $member['role'] }}</span>
                    <p class="text-xs text-st-cream/70 font-light mt-3 leading-relaxed">{{ $member['bio'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

@endsection
