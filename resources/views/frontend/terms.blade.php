@extends('layouts.app')

@section('title', 'Terms & Conditions | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="pt-24 sm:pt-28 pb-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-st-obsidian rounded-3xl p-8 sm:p-12 border border-white/10 shadow-2xl text-xs text-st-cream/80 leading-relaxed space-y-6 gsap-reveal card-interactive">
            
            <h1 class="font-cinzel text-3xl font-extrabold text-st-cream border-b border-white/10 pb-4">Terms & Conditions</h1>
            <p class="text-st-gold text-[11px] font-mono">Effective Date: November 2026</p>

            <h3 class="font-cinzel text-lg font-bold text-st-gold">1. Acceptance of Terms</h3>
            <p>By accessing this website, placing food & beverage orders, or making table reservations with {{ $globalSettings['cafe_name'] ?? 'CAFE' }}, you agree to be bound by these Terms and Conditions.</p>

            <h3 class="font-cinzel text-lg font-bold text-st-gold">2. Ordering & Payment</h3>
            <p>Prices listed on our online menu are quoted in {{ $globalSettings['currency_code'] ?? 'USD' }} and include applicable taxes. Orders placed via Cash on Delivery must be settled in full upon delivery or counter pickup.</p>

            <h3 class="font-cinzel text-lg font-bold text-st-gold">3. Table Reservations</h3>
            <p>Reserved tables will be held for up to 15 minutes past the confirmed booking time before being released to walk-in patrons. Please notify our staff in advance if you anticipate a delay.</p>

            <h3 class="font-cinzel text-lg font-bold text-st-gold">4. Food Allergies & Custom Orders</h3>
            <p>While we take extraordinary care in our preparation areas, our kitchen handles nuts, dairy, gluten, and eggs. Guests with severe allergies are advised to communicate directly with our head barista prior to ordering.</p>
        </div>
    </div>
</section>

@endsection
