@extends('layouts.app')

@section('title', 'Create Account | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="pt-24 sm:pt-28 pb-16 bg-st-dark min-h-[85vh] flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4 sm:px-6">
        
        <div class="bg-st-obsidian rounded-3xl p-8 sm:p-10 border border-white/10 shadow-2xl gsap-reveal-scale card-interactive">
            
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-st-caramel via-st-gold to-st-choco flex items-center justify-center text-st-dark text-2xl mx-auto mb-3 shadow-glow-gold anim-float border border-st-gold/40">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h1 class="font-cinzel text-2xl sm:text-3xl font-extrabold text-st-cream">Join CAFE</h1>
                <p class="text-xs text-st-cream/60 mt-1">Register for instant rewards, expedited ordering and table concierge.</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-st-cream/70 mb-1">Full Name *</label>
                    <input type="text" name="name" required value="{{ old('name') }}" placeholder="e.g. Emily Watson" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                    @error('name')
                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-st-cream/70 mb-1">Email Address *</label>
                    <input type="email" name="email" required value="{{ old('email') }}" placeholder="emily@example.com" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                    @error('email')
                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-st-cream/70 mb-1">Mobile Phone (Optional)</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                    @error('phone')
                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-st-cream/70 mb-1">Password *</label>
                    <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                    @error('password')
                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-st-cream/70 mb-1">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                </div>

                <div class="text-[11px] text-st-cream/60 pt-1">
                    By registering, you agree to our <a href="{{ route('terms') }}" class="underline hover:text-st-gold">Terms of Service</a> and <a href="{{ route('privacy') }}" class="underline hover:text-st-gold">Privacy Policy</a>.
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs py-3.5 rounded-full transition shadow-glow-gold hover:scale-[1.02] active:scale-95 mt-2 btn-shimmer btn-magnetic">
                    Create My Account &rarr;
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-white/10 text-center text-xs text-st-cream/60">
                Already have an account? 
                <a href="{{ route('login') }}" class="text-st-gold font-bold hover:underline">Sign In</a>
            </div>

        </div>

    </div>
</section>

@endsection
