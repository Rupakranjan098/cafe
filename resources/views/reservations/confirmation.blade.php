@extends('layouts.app')

@section('title', 'Reservation Confirmed | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="pt-24 sm:pt-28 pb-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-st-obsidian rounded-3xl p-8 sm:p-12 border border-white/10 shadow-2xl text-center space-y-6 gsap-reveal-scale card-interactive">
            
            <div class="w-20 h-20 rounded-full bg-emerald-950/60 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-4xl mx-auto shadow-glow-gold anim-float">
                <i class="fa-regular fa-calendar-check"></i>
            </div>

            <span class="text-xs font-bold uppercase tracking-widest text-emerald-400 bg-emerald-950/80 px-3.5 py-1 rounded-full border border-emerald-500/30">
                Table Reserved & Confirmed
            </span>

            <h1 class="font-cinzel text-3xl font-extrabold text-st-cream">
                We Look Forward to Welcoming You!
            </h1>

            <p class="text-xs text-st-cream/70 max-w-md mx-auto">
                Your reservation has been recorded in our maître d' guest book. Please present your reservation reference upon arrival.
            </p>

            <!-- Reservation summary box -->
            <div class="bg-white/5 rounded-2xl p-6 border border-white/10 text-left space-y-3 text-xs">
                <div class="flex justify-between items-center pb-3 border-b border-white/10">
                    <span class="text-st-gold font-bold uppercase text-[10px] tracking-wider">Reservation Code</span>
                    <span class="font-mono font-bold text-sm text-st-cream">{{ $reservation->reservation_code }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-st-cream/60">Guest Name</span>
                    <span class="font-bold text-st-cream">{{ $reservation->customer_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-st-cream/60">Date & Time</span>
                    <span class="font-bold text-st-cream">{{ $reservation->reservation_date->format('l, F j, Y') }} at {{ date('h:i A', strtotime($reservation->reservation_time)) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-st-cream/60">Party Size</span>
                    <span class="font-bold text-st-cream">{{ $reservation->guest_count }} Guests</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-st-cream/60">Assigned Table</span>
                    <span class="font-bold text-st-gold">{{ $reservation->table->table_number ?? 'Auto-Assigned' }} ({{ ucfirst($reservation->table->location ?? 'Indoor Lounge') }})</span>
                </div>
                @if($reservation->special_requests)
                <div class="pt-2 border-t border-white/10">
                    <span class="text-st-gold block text-[10px] uppercase font-bold">Special Notes:</span>
                    <p class="text-st-cream/80 italic mt-0.5">{{ $reservation->special_requests }}</p>
                </div>
                @endif
            </div>

            <!-- Actions -->
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('menu') }}" class="w-full sm:w-auto bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-8 py-3.5 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                    Pre-browse Menu Dishes &rarr;
                </a>
                <a href="{{ route('home') }}" class="w-full sm:w-auto border border-white/20 hover:border-st-gold text-st-cream font-bold text-xs px-8 py-3.5 rounded-full transition btn-magnetic">
                    Return to Homepage
                </a>
            </div>

        </div>

    </div>
</section>

@endsection
