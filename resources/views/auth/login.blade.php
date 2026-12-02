@extends('layouts.app')

@section('title', 'Sign In | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="pt-24 sm:pt-28 pb-16 bg-st-dark min-h-[85vh] flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4 sm:px-6">
        
        <div class="bg-st-obsidian rounded-3xl p-8 sm:p-10 border border-white/10 shadow-2xl gsap-reveal-scale card-interactive">
            
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-st-caramel via-st-gold to-st-choco flex items-center justify-center text-st-dark text-2xl mx-auto mb-3 shadow-glow-gold anim-float border border-st-gold/40">
                    <i class="fa-solid fa-mug-saucer"></i>
                </div>
                <h1 class="font-cinzel text-2xl sm:text-3xl font-extrabold text-st-cream">Welcome Back</h1>
                <p class="text-xs text-st-cream/60 mt-1">Sign in to manage orders, reservations and rewards.</p>
            </div>

            <!-- Quick Demo Credentials Box for Instant Testing -->
            <div class="bg-white/5 rounded-2xl p-4 border border-st-gold/30 mb-6 text-xs">
                <span class="font-bold text-st-gold block mb-2 flex items-center gap-1.5">
                    <i class="fa-solid fa-key text-st-gold"></i> One-Click Demo Credentials:
                </span>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillCredentials('admin@cafe.com', 'password123')" class="bg-st-caramel hover:bg-st-gold text-white hover:text-st-dark font-bold text-[10px] py-2 rounded-xl transition btn-shimmer">
                        Admin
                    </button>
                    <button type="button" onclick="fillCredentials('staff@cafe.com', 'password123')" class="bg-white/10 hover:bg-st-gold text-st-cream hover:text-st-dark font-bold text-[10px] py-2 rounded-xl transition btn-shimmer">
                        Staff
                    </button>
                    <button type="button" onclick="fillCredentials('customer@cafe.com', 'password123')" class="bg-white/10 hover:bg-st-gold text-st-cream hover:text-st-dark font-bold text-[10px] py-2 rounded-xl transition btn-shimmer">
                        Customer
                    </button>
                </div>
            </div>

            <form action="{{ route('login') }}" method="POST" id="loginForm" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-st-cream/70 mb-1">Email Address</label>
                    <input type="email" name="email" id="loginEmail" required value="{{ old('email') }}" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                    @error('email')
                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-bold text-st-cream/70">Password</label>
                        <a href="{{ route('password.request') }}" class="text-[11px] text-st-gold hover:underline">Forgot password?</a>
                    </div>
                    <input type="password" name="password" id="loginPassword" required class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                    @error('password')
                    <p class="text-[11px] text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-white/20 bg-white/5 text-st-caramel focus:ring-0">
                    <label for="remember" class="ml-2 text-xs text-st-cream/70">Remember this device</label>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs py-3.5 rounded-full transition shadow-glow-gold hover:scale-[1.02] active:scale-95 mt-2 btn-shimmer btn-magnetic">
                    Sign In to Account &rarr;
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-white/10 text-center text-xs text-st-cream/60">
                Don't have an account yet? 
                <a href="{{ route('register') }}" class="text-st-gold font-bold hover:underline">Create an account</a>
            </div>

        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    function fillCredentials(email, password) {
        document.getElementById('loginEmail').value = email;
        document.getElementById('loginPassword').value = password;
        showToast(`Filled credentials for ${email}`);
    }
</script>
@endpush
