@extends('layouts.app')

@section('title', 'Guest Reviews & Ratings | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="bg-st-obsidian text-white pt-24 sm:pt-28 pb-16 border-b border-white/10 text-center relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 gsap-reveal">
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Authentic Guest Feedback</span>
        <h1 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream mt-1">Customer Testimonials</h1>
        <p class="text-sm text-st-cream/70 max-w-xl mx-auto mt-2 font-light">
            Read real verified reviews from patrons who share our passion for handcrafted specialty coffee and hospitality.
        </p>
    </div>
</section>

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Ratings Overview Card -->
        <div class="bg-st-obsidian rounded-3xl p-8 border border-white/10 shadow-2xl mb-12 flex flex-col sm:flex-row items-center justify-between gap-6 gsap-reveal card-interactive">
            <div class="flex items-center gap-6">
                <div class="text-center sm:border-r border-white/10 sm:pr-8">
                    <span class="font-cinzel font-extrabold text-5xl text-st-gold block">{{ number_format($averageRating, 1) }}</span>
                    <div class="flex text-st-gold text-sm justify-center my-1">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <span class="text-xs text-st-cream/50">Based on {{ $totalReviews }} reviews</span>
                </div>
                <div>
                    <h3 class="font-cinzel font-bold text-lg text-st-cream">98% Patron Satisfaction</h3>
                    <p class="text-xs text-st-cream/60 mt-1 max-w-md">Our baristas and pastry chefs consistently uphold international culinary standards for freshness and hospitality.</p>
                </div>
            </div>

            <a href="{{ route('menu') }}" class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-8 py-3.5 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                Order & Experience Now &rarr;
            </a>
        </div>

        <!-- Reviews Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 gsap-stagger-parent">
            @foreach($reviews as $review)
            <div class="bg-st-obsidian rounded-3xl p-6 sm:p-8 border border-white/10 shadow-2xl flex flex-col justify-between card-interactive">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-st-caramel to-st-gold text-st-dark font-bold flex items-center justify-center text-sm shadow-glow-gold">
                                {{ substr($review->user->name ?? 'G', 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-st-cream">{{ $review->user->name ?? 'Verified Guest' }}</h4>
                                <span class="text-[10px] text-st-cream/50">{{ $review->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                        <div class="flex text-st-gold text-xs">
                            @for($i = 0; $i < $review->rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </div>
                    </div>

                    @if($review->product)
                    <span class="inline-block bg-white/5 border border-white/10 text-st-gold text-[10px] font-bold px-2.5 py-0.5 rounded-md mb-2">
                        Dish: {{ $review->product->name }}
                    </span>
                    @endif

                    @if($review->title)
                    <h5 class="font-cinzel font-bold text-base text-st-cream mb-1.5">"{{ $review->title }}"</h5>
                    @endif
                    <p class="text-xs text-st-cream/70 leading-relaxed italic">{{ $review->comment }}</p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $reviews->links() }}
        </div>

    </div>
</section>

@endsection
