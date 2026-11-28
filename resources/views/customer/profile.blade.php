@extends('layouts.app')

@section('title', 'My Customer Profile | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 gsap-reveal">
            <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Account Center</span>
            <h1 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-1">Hello, {{ $user->name }}</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Sidebar Navigation (Left 4 cols) -->
            <div class="lg:col-span-4 space-y-6 gsap-reveal-left">
                
                <!-- Profile Summary Card -->
                <div class="bg-st-obsidian rounded-3xl p-6 border border-white/10 shadow-2xl text-center card-interactive">
                    <div class="relative w-24 h-24 mx-auto mb-4">
                        @if($user->avatar)
                            <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover border-4 border-st-caramel/40 shadow-glow-gold">
                        @else
                            <div class="w-full h-full rounded-full bg-gradient-to-br from-st-caramel to-st-gold text-st-dark flex items-center justify-center font-cinzel font-bold text-3xl shadow-glow-gold">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <h2 class="font-cinzel font-bold text-xl text-st-cream">{{ $user->name }}</h2>
                    <p class="text-xs text-st-cream/60 mt-0.5">{{ $user->email }}</p>
                    <span class="inline-block mt-2 text-[10px] uppercase tracking-wider font-bold px-3 py-1 rounded-full bg-st-caramel/20 text-st-gold border border-st-caramel/30">
                        {{ ucfirst($user->role) }} Member
                    </span>
                </div>

                <!-- Navigation links -->
                <div class="bg-st-obsidian rounded-3xl p-4 border border-white/10 shadow-2xl space-y-1 text-sm font-semibold card-interactive">
                    <a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold shadow-glow-gold">
                        <i class="fa-regular fa-user w-4"></i> Profile & Security
                    </a>
                    <a href="{{ route('customer.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-st-cream/80 hover:bg-white/5 transition hover:text-st-gold">
                        <i class="fa-solid fa-receipt w-4"></i> My Orders ({{ $user->orders->count() }})
                    </a>
                    <a href="{{ route('customer.reservations') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-st-cream/80 hover:bg-white/5 transition hover:text-st-gold">
                        <i class="fa-regular fa-calendar-check w-4"></i> Table Bookings ({{ $user->reservations->count() }})
                    </a>
                    <a href="{{ route('customer.wishlist') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-st-cream/80 hover:bg-white/5 transition hover:text-st-gold">
                        <i class="fa-regular fa-heart w-4"></i> Wishlist ({{ $wishlistCount }})
                    </a>
                    <div class="pt-2 border-t border-white/10">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-2xl text-rose-400 hover:bg-rose-500/10 transition text-sm">
                                <i class="fa-solid fa-arrow-right-from-bracket w-4"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            <!-- Content Area (Right 8 cols) -->
            <div class="lg:col-span-8 space-y-8 gsap-reveal-right">
                
                <!-- Edit Personal Information -->
                <div class="bg-st-obsidian rounded-3xl p-6 sm:p-8 border border-white/10 shadow-2xl card-interactive">
                    <h3 class="font-cinzel font-bold text-xl text-st-cream mb-6 pb-2 border-b border-white/10">Personal Information</h3>

                    <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Email Address</label>
                                <input type="email" disabled value="{{ $user->email }}" class="w-full px-4 py-2.5 rounded-xl border border-white/10 text-xs text-st-cream/40 bg-white/[0.02] cursor-not-allowed">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Phone Number</label>
                                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Change Avatar Photo</label>
                                <input type="file" name="avatar" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-white/15 text-xs text-st-cream/70 bg-white/5 file:mr-3 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:bg-gradient-to-r file:from-st-caramel file:to-st-gold file:text-st-dark file:font-bold">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Default Delivery Address</label>
                                <input type="text" name="address" value="{{ old('address', $user->address ?? $address->address_line1 ?? '') }}" placeholder="House / Flat / Street name" class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            </div>
                        </div>

                        <div class="pt-4 border-t border-white/10 flex justify-end">
                            <button type="submit" class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-8 py-3 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                                Save Profile Changes &rarr;
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password -->
                <div class="bg-st-obsidian rounded-3xl p-6 sm:p-8 border border-white/10 shadow-2xl card-interactive">
                    <h3 class="font-cinzel font-bold text-xl text-st-cream mb-6 pb-2 border-b border-white/10">Change Account Password</h3>

                    <form action="{{ route('customer.password.change') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-st-cream/70 mb-1">Current Password</label>
                            <input type="password" name="current_password" required class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">New Password</label>
                                <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-st-cream/70 mb-1">Confirm New Password</label>
                                <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            </div>
                        </div>

                        <div class="pt-4 border-t border-white/10 flex justify-end">
                            <button type="submit" class="bg-white/10 hover:bg-white/20 text-st-cream font-bold text-xs px-8 py-3 rounded-full transition border border-white/15 btn-magnetic">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>

    </div>
</section>

@endsection
