@extends('layouts.app')

@section('title', 'My Reservations | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 gsap-reveal">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Table Bookings</span>
                <h1 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-1">My Reservations</h1>
            </div>
            <a href="{{ route('reservation.index') }}" class="inline-flex bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-6 py-2.5 rounded-full transition shadow-glow-gold hover:scale-105 self-start btn-shimmer btn-magnetic">
                Book Another Table &rarr;
            </a>
        </div>

        <div class="bg-st-obsidian rounded-3xl border border-white/10 shadow-2xl overflow-hidden gsap-reveal card-interactive">
            @if($reservations->isEmpty())
            <div class="p-12 text-center gsap-reveal-scale">
                <div class="w-16 h-16 rounded-full bg-white/5 text-st-gold flex items-center justify-center text-3xl mx-auto mb-3 border border-white/10 anim-float">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
                <h3 class="font-cinzel font-bold text-xl text-st-cream">No upcoming reservations</h3>
                <p class="text-xs text-st-cream/60 mt-1 mb-6">Guarantee your favorite window table or outdoor patio spot today.</p>
                <a href="{{ route('reservation.index') }}" class="inline-block bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-extrabold px-6 py-2.5 rounded-full shadow-glow-gold hover:scale-105 transition btn-shimmer">
                    Book a Table &rarr;
                </a>
            </div>
            @else
            <div class="divide-y divide-white/10">
                @foreach($reservations as $res)
                <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-white/[0.02] transition duration-300">
                    <div class="space-y-1">
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-bold text-sm text-st-cream">{{ $res->reservation_code }}</span>
                            <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ in_array($res->status, ['confirmed', 'completed']) ? 'bg-emerald-950 text-emerald-400 border border-emerald-500/30' : ($res->status === 'cancelled' ? 'bg-rose-950 text-rose-400 border border-rose-500/30' : 'bg-st-caramel/20 text-st-gold border border-st-gold/30') }}">
                                {{ $res->status }}
                            </span>
                        </div>
                        <p class="text-xs font-bold text-st-cream">
                            {{ $res->reservation_date->format('l, F j, Y') }} at {{ date('h:i A', strtotime($res->reservation_time)) }}
                        </p>
                        <p class="text-xs text-st-cream/60">
                            Party of {{ $res->guest_count }} guests &bull; {{ $res->table->table_number ?? 'Table Assigned on Arrival' }} ({{ ucfirst($res->table->location ?? 'Indoor Lounge') }})
                        </p>
                        @if($res->special_requests)
                        <p class="text-[11px] text-st-cream/40 italic">Notes: {{ $res->special_requests }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('reservation.confirmation', $res->reservation_code) }}" class="text-xs font-bold text-st-cream/80 hover:text-white px-3.5 py-2 rounded-xl border border-white/15 hover:border-st-gold transition">
                            View Pass
                        </a>
                        @if(!in_array($res->status, ['completed', 'cancelled', 'rejected']))
                        <form action="{{ route('customer.reservation.cancel', $res->id) }}" method="POST" onsubmit="return confirm('Are you sure you wish to cancel this reservation?')">
                            @csrf
                            <button type="submit" class="text-xs font-bold text-rose-400 hover:bg-rose-500/10 px-3.5 py-2 rounded-xl border border-rose-400/30 transition">
                                Cancel Booking
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <div class="p-6 border-t border-white/10">
                {{ $reservations->links() }}
            </div>
            @endif
        </div>

    </div>
</section>

@endsection
