@extends('layouts.app')

@section('title', 'Book a Table | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<!-- Header Banner -->
<section class="bg-st-obsidian text-white pt-24 sm:pt-28 pb-16 border-b border-white/10 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center gsap-reveal">
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Atmosphere & Hospitality</span>
        <h1 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream mt-1">Reserve Your Table</h1>
        <p class="text-sm text-st-cream/70 max-w-xl mx-auto mt-2 font-light">
            Guarantee your spot in our indoor botanical reading lounge, sun-dappled garden patio, or panoramic sunset rooftop.
        </p>
    </div>
</section>

<section class="py-12 sm:py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-st-obsidian rounded-3xl p-5 sm:p-10 border border-white/10 shadow-2xl gsap-reveal card-interactive overflow-hidden">
            
            <form action="{{ route('reservation.store') }}" method="POST" id="reservationForm" class="space-y-8">
                @csrf

                <!-- 1. Date, Time & Guests -->
                <div>
                    <h3 class="font-cinzel font-bold text-lg sm:text-xl text-st-cream flex items-start sm:items-center gap-3 mb-4">
                        <span class="w-7 h-7 shrink-0 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-bold flex items-center justify-center mt-0.5 sm:mt-0">1</span>
                        <span>Choose Date, Time & Party Size</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="min-w-0">
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Reservation Date *</label>
                            <input type="date" name="reservation_date" id="resDate" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" class="block w-full max-w-full min-w-0 appearance-none px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>

                        <div class="min-w-0">
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Reservation Time *</label>
                            <select name="reservation_time" id="resTime" required class="block w-full max-w-full min-w-0 px-4 py-2.5 rounded-xl border border-white/15 bg-st-obsidian text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                                <option value="09:00:00">09:00 AM (Morning Brew)</option>
                                <option value="11:30:00">11:30 AM (Artisan Brunch)</option>
                                <option value="14:00:00">02:00 PM (Afternoon Coffee & Pastries)</option>
                                <option value="16:30:00">04:30 PM (Evening Relaxation)</option>
                                <option value="18:00:00">06:00 PM (Golden Hour Sunset)</option>
                                <option value="19:30:00" selected>07:30 PM (Dinner & Jazz Lounge)</option>
                                <option value="21:00:00">09:00 PM (Late Night Espresso & Dessert)</option>
                            </select>
                        </div>

                        <div class="min-w-0">
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Number of Guests *</label>
                            <select name="guest_count" id="guestCount" required class="block w-full max-w-full min-w-0 px-4 py-2.5 rounded-xl border border-white/15 bg-st-obsidian text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                                <option value="1">1 Person (Solo Reading / Work)</option>
                                <option value="2" selected>2 Guests (Intimate Date)</option>
                                <option value="4">4 Guests (Family / Friends)</option>
                                <option value="6">6 Guests (Celebration Table)</option>
                                <option value="8">8 Guests (Banquet Table)</option>
                                <option value="12">12 Guests (Private VIP Room)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Live availability check trigger -->
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                        <button type="button" onclick="checkTableAvailability()" class="text-xs font-bold text-st-gold hover:text-white underline flex items-center gap-1.5 transition">
                            <i class="fa-solid fa-arrows-rotate"></i> Check Live Table Availability
                        </button>
                        <span id="availabilityBadge" class="text-xs font-semibold text-emerald-400 bg-emerald-950/60 px-3 py-1 rounded-full border border-emerald-500/30 whitespace-nowrap">
                            Tables Available
                        </span>
                    </div>
                </div>

                <!-- 2. Seating Preferences -->
                <div class="pt-4 border-t border-white/10">
                    <h3 class="font-cinzel font-bold text-lg sm:text-xl text-st-cream flex items-start sm:items-center gap-3 mb-4">
                        <span class="w-7 h-7 shrink-0 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-bold flex items-center justify-center mt-0.5 sm:mt-0">2</span>
                        <span>Preferred Seating Area (Optional)</span>
                    </h3>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($tables as $tbl)
                        <label class="cursor-pointer border-2 border-white/10 rounded-2xl p-3 flex flex-col justify-between hover:border-st-gold/50 transition has-[:checked]:border-st-gold has-[:checked]:bg-st-caramel/15 card-interactive">
                            <input type="radio" name="table_id" value="{{ $tbl->id }}" class="hidden">
                            <div>
                                <span class="font-mono font-bold text-xs text-st-cream block">{{ $tbl->table_number }}</span>
                                <span class="text-[10px] uppercase font-bold text-st-gold">{{ $tbl->location }}</span>
                            </div>
                            <span class="text-[10px] text-st-cream/50 mt-2">Up to {{ $tbl->capacity }} guests</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Contact & Special Requests -->
                <div class="pt-4 border-t border-white/10">
                    <h3 class="font-cinzel font-bold text-lg sm:text-xl text-st-cream flex items-start sm:items-center gap-3 mb-4">
                        <span class="w-7 h-7 shrink-0 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-bold flex items-center justify-center mt-0.5 sm:mt-0">3</span>
                        <span>Guest Contact & Requests</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="min-w-0">
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Full Name *</label>
                            <input type="text" name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}" class="block w-full min-w-0 px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>

                        <div class="min-w-0">
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Email Address *</label>
                            <input type="email" name="customer_email" required value="{{ old('customer_email', auth()->user()->email ?? '') }}" class="block w-full min-w-0 px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>

                        <div class="min-w-0">
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Mobile Phone *</label>
                            <input type="tel" name="customer_phone" required value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" placeholder="+1 (555) 000-0000" class="block w-full min-w-0 px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>

                        <div class="sm:col-span-3 min-w-0">
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Special Occasion or Dining Preferences (Optional)</label>
                            <textarea name="special_requests" rows="3" placeholder="e.g., Anniversary flowers setup, high-chair needed for toddler, quiet corner for business meeting..." class="block w-full min-w-0 px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <p class="text-[11px] text-st-cream/50">
                        <i class="fa-solid fa-circle-info text-st-gold mr-1"></i> Reservations are held for 15 minutes past scheduled time.
                    </p>
                    <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-10 py-3.5 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                        Confirm Table Reservation &rarr;
                    </button>
                </div>

            </form>

        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    function checkTableAvailability() {
        const date = document.getElementById('resDate').value;
        const time = document.getElementById('resTime').value;
        const guests = document.getElementById('guestCount').value;
        const badge = document.getElementById('availabilityBadge');

        badge.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Checking...';

        fetch("{{ route('reservation.check') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                "Accept": "application/json"
            },
            body: JSON.stringify({
                reservation_date: date,
                reservation_time: time,
                guest_count: guests
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                if(data.available_count > 0) {
                    badge.className = "text-xs font-semibold text-emerald-400 bg-emerald-950/60 px-3 py-1 rounded-full border border-emerald-500/30";
                    badge.innerHTML = `<i class="fa-solid fa-circle-check mr-1"></i> ${data.available_count} Tables Available`;
                } else {
                    badge.className = "text-xs font-semibold text-rose-400 bg-rose-950/60 px-3 py-1 rounded-full border border-rose-500/30";
                    badge.innerHTML = '<i class="fa-solid fa-circle-xmark mr-1"></i> Rush Hour - Limited Slots';
                }
            }
        })
        .catch(err => {
            badge.innerText = "Error checking availability";
        });
    }
</script>
@endpush
