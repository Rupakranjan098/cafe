@extends('layouts.app')

@section('title', 'Frequently Asked Questions | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="bg-st-obsidian text-white pt-24 sm:pt-28 pb-16 border-b border-white/10 text-center relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 gsap-reveal">
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Help & Assistance</span>
        <h1 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream mt-1">Frequently Asked Questions</h1>
        <p class="text-sm text-st-cream/70 max-w-xl mx-auto mt-2 font-light">
            Answers to common questions regarding online orders, table reservations, bean origins, and event catering.
        </p>
    </div>
</section>

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4 gsap-stagger-parent">
        
        @php
            $faqs = [
                [
                    'q' => 'How does the online ordering & delivery system work?',
                    'a' => 'You can browse our menu, add dishes or drinks with custom barista instructions, choose Home Delivery or Store Takeaway, and pay via Cash on Delivery or Secure Online Gateway. Delivery typically takes 20-30 minutes within our city delivery zone.'
                ],
                [
                    'q' => 'Can I reserve a table for large groups or private celebrations?',
                    'a' => 'Yes! We have dedicated indoor booths, sunlit patio seating, and an 8-12 guest private VIP lounge. Simply use our Table Reservation page to select your preferred date, time, and table location.'
                ],
                [
                    'q' => 'Are dairy-free milk alternatives and vegan pastries available?',
                    'a' => 'Absolutely. We carry certified organic Oatly oat milk, unsweetened almond milk, and creamy soy milk. Our menu clearly badges all 100% vegetarian dishes, and our bakery serves vegan sourdough toast and gluten-conscious treats.'
                ],
                [
                    'q' => 'Where do you source your coffee beans?',
                    'a' => 'Our master roaster works directly with fair-trade smallholder cooperatives in Huila (Colombia), Yirgacheffe (Ethiopia), and Antigua (Guatemala). All beans are 100% Grade 1 Arabica, roasted in micro-lots each Tuesday.'
                ],
                [
                    'q' => 'What is your cancellation and refund policy?',
                    'a' => 'Orders can be cancelled before our kitchen begins preparation by contacting our barista desk. Table reservations can be freely cancelled anytime up to 1 hour before scheduled time via your customer dashboard.'
                ],
                [
                    'q' => 'Do you provide high-speed WiFi for remote workers and students?',
                    'a' => 'Yes, our main lounge and outdoor garden patio are equipped with complimentary high-speed fiber WiFi and plenty of accessible charging outlets.'
                ]
            ];
        @endphp

        @foreach($faqs as $faq)
        <details class="bg-st-obsidian rounded-3xl p-6 border border-white/10 shadow-2xl group card-interactive">
            <summary class="font-cinzel font-bold text-base text-st-cream cursor-pointer list-none flex items-center justify-between">
                <span>{{ $faq['q'] }}</span>
                <i class="fa-solid fa-chevron-down text-xs text-st-gold transition-transform group-open:rotate-180"></i>
            </summary>
            <p class="text-xs text-st-cream/70 leading-relaxed mt-4 pt-3 border-t border-white/10">
                {{ $faq['a'] }}
            </p>
        </details>
        @endforeach

        <div class="text-center pt-8 gsap-reveal">
            <p class="text-xs text-st-cream/60 mb-3">Still have a question that isn't answered here?</p>
            <a href="{{ route('contact') }}" class="inline-block bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-6 py-2.5 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                Contact Our Baristas Directly &rarr;
            </a>
        </div>

    </div>
</section>

@endsection
