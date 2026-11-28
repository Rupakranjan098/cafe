@extends('layouts.app')

@section('title', 'Reset Password | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="py-20 bg-st-dark min-h-[85vh] flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4 sm:px-6">
        
        <div class="bg-st-obsidian rounded-3xl p-8 sm:p-10 border border-white/10 shadow-2xl gsap-reveal-scale card-interactive">
            
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-full bg-white/5 text-st-gold flex items-center justify-center text-2xl mx-auto mb-3 border border-white/10 anim-float">
                    <i class="fa-solid fa-unlock-keyhole"></i>
                </div>
                <h1 class="font-cinzel text-2xl font-extrabold text-st-cream">Forgot Password?</h1>
                <p class="text-xs text-st-cream/60 mt-1">Enter your registered email and we'll send instructions to reset your account password.</p>
            </div>

            @if(session('status'))
            <div class="bg-emerald-950/60 border border-emerald-500/30 rounded-2xl p-4 text-xs text-emerald-300 mb-6 font-medium anim-glow-pulse">
                {{ session('status') }}
            </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-st-cream/70 mb-1">Email Address</label>
                    <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                    @error('email')
                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs py-3.5 rounded-full transition shadow-glow-gold hover:scale-[1.02] active:scale-95 btn-shimmer btn-magnetic">
                    Send Password Reset Link &rarr;
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-white/10 text-center text-xs">
                <a href="{{ route('login') }}" class="text-st-cream/70 hover:text-st-gold font-bold flex items-center justify-center gap-1.5 transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Sign In
                </a>
            </div>

        </div>

    </div>
</section>

@endsection
