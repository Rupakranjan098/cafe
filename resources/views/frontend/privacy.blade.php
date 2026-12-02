@extends('layouts.app')

@section('title', 'Privacy Policy | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="pt-24 sm:pt-28 pb-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-st-obsidian rounded-3xl p-8 sm:p-12 border border-white/10 shadow-2xl text-xs text-st-cream/80 leading-relaxed space-y-6 gsap-reveal card-interactive">
            
            <h1 class="font-cinzel text-3xl font-extrabold text-st-cream border-b border-white/10 pb-4">Privacy Policy</h1>
            <p class="text-st-gold text-[11px] font-mono">Last Updated: November 2026</p>

            <h3 class="font-cinzel text-lg font-bold text-st-gold">1. Information We Collect</h3>
            <p>At {{ $globalSettings['cafe_name'] ?? 'CAFE' }}, we respect your privacy. When you place an online food and drink order, reserve a table, or subscribe to our coffee club newsletter, we collect personal information including your full name, email address, phone number, and delivery address.</p>

            <h3 class="font-cinzel text-lg font-bold text-st-gold">2. How We Use Your Information</h3>
            <p>Your details are used strictly to fulfill food delivery orders, send real-time order status updates, verify table booking confirmations, and provide optional newsletter promotions if you opt in. We never sell, trade, or share your data with unauthorized third parties.</p>

            <h3 class="font-cinzel text-lg font-bold text-st-gold">3. Payment Security</h3>
            <p>All online debit and credit card transactions are processed through encrypted, PCI-DSS compliant payment gateways. We do not store full credit card numbers on our local servers.</p>

            <h3 class="font-cinzel text-lg font-bold text-st-gold">4. Cookies & Session Storage</h3>
            <p>We use session cookies solely to preserve your active shopping basket contents and customer authentication state across visits.</p>

            <h3 class="font-cinzel text-lg font-bold text-st-gold">5. Contact Us</h3>
            <p>If you have any questions about this privacy statement, please contact us at {{ $globalSettings['contact_email'] ?? 'hello@cafe.com' }}.</p>
        </div>
    </div>
</section>

@endsection
