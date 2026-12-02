@extends('layouts.app')

@section('title', 'Contact Us & Location | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="bg-st-obsidian text-white pt-24 sm:pt-28 pb-16 border-b border-white/10 text-center relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 gsap-reveal">
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Get In Touch</span>
        <h1 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream mt-1">Visit or Contact Us</h1>
        <p class="text-sm text-st-cream/70 max-w-xl mx-auto mt-2 font-light">
            Have a catering enquiry, corporate booking, or coffee roast question? Our team is always ready to connect.
        </p>
    </div>
</section>

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Contact Info & Hours (Left 5 cols) -->
            <div class="lg:col-span-5 space-y-6 gsap-reveal-left">
                
                <div class="bg-st-obsidian rounded-3xl p-6 sm:p-8 border border-white/10 shadow-2xl space-y-5 card-interactive">
                    <h3 class="font-cinzel font-bold text-xl text-st-cream">Atelier Information</h3>

                    <div class="space-y-4 text-xs text-st-cream/80">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-full bg-white/5 border border-white/10 text-st-gold flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <span class="font-bold text-st-cream block">Address</span>
                                <p>{{ $globalSettings['address'] ?? '742 Evergreen Terrace, Downtown District, New York, NY 10001' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-full bg-white/5 border border-white/10 text-st-gold flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <span class="font-bold text-st-cream block">Telephone</span>
                                <p>{{ $globalSettings['contact_phone'] ?? '+1 (555) 765-4321' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-full bg-white/5 border border-white/10 text-st-gold flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <span class="font-bold text-st-cream block">Email Inquiries</span>
                                <p>{{ $globalSettings['contact_email'] ?? 'hello@cafe.com' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-full bg-emerald-950/60 border border-emerald-500/30 text-emerald-400 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fa-brands fa-whatsapp text-lg"></i>
                            </div>
                            <div>
                                <span class="font-bold text-st-cream block">WhatsApp Desk</span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $globalSettings['whatsapp_number'] ?? '15557654321') }}" target="_blank" class="text-emerald-400 font-bold hover:underline">
                                    Instant Message Chat &rarr;
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-white/10">
                        <span class="text-xs font-bold text-st-gold block mb-2">Opening Hours:</span>
                        <div class="space-y-1.5 text-xs text-st-cream/70 font-mono">
                            @foreach($openingHours as $h)
                            <div class="flex justify-between">
                                <span>{{ $h->day_of_week }}:</span>
                                <span>{{ $h->is_closed ? 'Closed' : date('h:i A', strtotime($h->open_time)) . ' - ' . date('h:i A', strtotime($h->close_time)) }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <!-- Contact Form (Right 7 cols) -->
            <div class="lg:col-span-7 bg-st-obsidian rounded-3xl p-6 sm:p-10 border border-white/10 shadow-2xl gsap-reveal-right card-interactive">
                <span class="text-xs font-bold uppercase tracking-widest text-st-gold font-syne">Send Us a Message</span>
                <h3 class="font-cinzel text-2xl font-bold text-st-cream mt-1 mb-6">Drop Us a Note</h3>

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Your Name *</label>
                            <input type="text" name="name" required value="{{ old('name') }}" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Email Address *</label>
                            <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Phone Number (Optional)</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Subject *</label>
                            <input type="text" name="subject" required value="{{ old('subject') }}" placeholder="e.g. Catering Enquiry, Feedback" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-st-cream/70 mb-1">Message *</label>
                        <textarea name="message" rows="5" required placeholder="How can our cafe staff assist you today?" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-8 py-3.5 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                        Send Message &rarr;
                    </button>
                </form>
            </div>

        </div>

    </div>
</section>

@endsection
