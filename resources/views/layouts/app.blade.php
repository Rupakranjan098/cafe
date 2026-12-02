<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', ($globalSettings['cafe_name'] ?? 'CAFE') . ' | Your Daily Brew Heaven')</title>
    <meta name="description" content="@yield('meta_description', $globalSettings['cafe_description'] ?? 'Experience rich, handcrafted blends brewed with passion and conscience. Luxury coffee, artisanal bakery, and comforting cafe ambience at CAFE.')">
    <meta name="keywords" content="@yield('meta_keywords', 'coffee shop, cafe near me, artisan coffee, fresh brew, espresso, cappuccino, pastry, cafe, breakfast cafe, table reservation')">
    <meta name="author" content="{{ $globalSettings['cafe_name'] ?? 'CAFE' }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Google Search Console Verification -->
    @if(!empty($globalSettings['google_search_console_code']))
    <meta name="google-site-verification" content="{{ $globalSettings['google_search_console_code'] }}">
    @else
    <meta name="google-site-verification" content="GSC_CAFE_VERIFICATION_TOKEN">
    @endif

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', ($globalSettings['cafe_name'] ?? 'CAFE') . ' | Handcrafted Brews & Artisan Cafe')">
    <meta property="og:description" content="@yield('meta_description', 'Experience rich, handcrafted blends brewed with passion and conscience.')">
    <meta property="og:image" content="{{ asset('images/og-cafe.jpg') }}">
    <meta property="og:site_name" content="{{ $globalSettings['cafe_name'] ?? 'CAFE' }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', ($globalSettings['cafe_name'] ?? 'CAFE'))">
    <meta name="twitter:description" content="@yield('meta_description', 'Experience rich, handcrafted blends brewed with passion and conscience.')">
    <meta name="twitter:image" content="{{ asset('images/og-cafe.jpg') }}">

    <!-- Google Analytics 4 (GA4) -->
    @if(!empty($globalSettings['google_analytics_id']))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $globalSettings['google_analytics_id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $globalSettings['google_analytics_id'] }}');
    </script>
    @endif

    <!-- JSON-LD Structured Data Schema (CafeOrCoffeeShop) -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "CafeOrCoffeeShop",
        "name": "{{ $globalSettings['cafe_name'] ?? 'CAFE' }}",
        "image": "{{ url('/images/cafe-hero.jpg') }}",
        "telephone": "{{ $globalSettings['cafe_phone'] ?? '+1 (555) 234-5678' }}",
        "email": "{{ $globalSettings['cafe_email'] ?? 'hello@cafe.com' }}",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "{{ $globalSettings['cafe_address'] ?? '108 Artisan Boulevard, Espresso Square' }}",
            "addressLocality": "Metro City",
            "addressRegion": "NY",
            "postalCode": "10001",
            "addressCountry": "US"
        },
        "url": "{{ url('/') }}",
        "hasMenu": "{{ route('menu') }}",
        "servesCuisine": "Coffee, Artisan Pastries, Cafe, Breakfast",
        "priceRange": "$$",
        "openingHours": "Mo-Su 07:00-22:00",
        "acceptsReservations": "True"
    }
    </script>

    <!-- Google Fonts: Editorial & Modern Luxury Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&family=Cinzel:wght@500;600;700;800;900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Three.js r128 for 3D WebGL Coffee Scene -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    <!-- GSAP & Plugins for Award-Winning Awwwards Animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/Draggable.min.js"></script>

    <!-- Tailwind CSS with CAFE Dark Luxury Palette -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        st: {
                            deep: '#452319',      // Deep Coffee Brown
                            choco: '#603321',     // Chocolate Brown
                            caramel: '#C47B43',   // Caramel
                            cream: '#FFF0D8',     // Cream
                            gold: '#E9B66B',      // Golden Yellow
                            dark: '#170E0B',      // Dark Black
                            obsidian: '#0E0806',  // Pure Coffee Obsidian
                        },
                        coffee: {
                            50: '#FBF8F5',
                            100: '#F5EBE1',
                            200: '#EAD7C5',
                            300: '#DCBDA4',
                            400: '#C79A77',
                            500: '#A7744D',
                            600: '#8B5738',
                            700: '#6B3F27',
                            800: '#4A2B1B',
                            900: '#2C1810',
                            950: '#170E0B',
                        },
                        cream: {
                            50: '#FCFBF9',
                            100: '#FFF0D8',
                            200: '#F7E6CE',
                            300: '#EAD1B3',
                            400: '#DAC5A1',
                        },
                        amberGold: {
                            400: '#E9B66B',
                            500: '#C47B43',
                            600: '#A65E2A',
                        }
                    },
                    fontFamily: {
                        caveat: ['"Caveat"', 'cursive'],
                        cinzel: ['"Cinzel"', 'serif'],
                        syne: ['"Syne"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    boxShadow: {
                        'glow-caramel': '0 0 50px -10px rgba(196, 123, 67, 0.45)',
                        'glow-gold': '0 0 30px -5px rgba(233, 182, 107, 0.4)',
                        'pill': '0 12px 35px -8px rgba(0, 0, 0, 0.6), 0 4px 12px -2px rgba(0, 0, 0, 0.4)',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #170E0B;
            color: #FFF0D8;
            -webkit-tap-highlight-color: transparent;
            overflow-x: hidden;
        }
        h1, h2, h3, .font-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .font-cinzel {
            font-family: 'Cinzel', serif;
        }
        .font-syne {
            font-family: 'Syne', sans-serif;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #170E0B;
        }
        ::-webkit-scrollbar-thumb {
            background: #603321;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #C47B43;
        }
        /* Luxury text stroke */
        .text-outline {
            -webkit-text-stroke: 1px rgba(255, 240, 216, 0.08);
            color: transparent;
        }
        .text-outline-gold {
            -webkit-text-stroke: 1.5px rgba(233, 182, 107, 0.25);
            color: transparent;
        }
        /* Subtle radial ambient gradients */
        .ambient-radial-glow {
            background: radial-gradient(circle at 65% 38%, rgba(69, 35, 25, 0.85) 0%, rgba(23, 14, 11, 0.95) 60%, #0E0806 100%);
        }
        /* Glass styling */
        .glass-nav {
            background: rgba(14, 10, 8, 0.90);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 240, 216, 0.12);
        }
        .ambient-warmth-active {
            filter: drop-shadow(0 0 30px rgba(233, 182, 107, 0.35));
        }

        /* ========================================================= */
        /* GLOBAL LUXURY ANIMATIONS (GSAP & CSS KEYFRAMES)           */
        /* ========================================================= */
        @keyframes subtleFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-7px) rotate(0.8deg); }
        }
        .anim-float {
            animation: subtleFloat 5s ease-in-out infinite;
        }
        .anim-float-delayed {
            animation: subtleFloat 6.5s ease-in-out 1.5s infinite;
        }

        @keyframes glowPulse {
            0%, 100% { box-shadow: 0 0 20px rgba(196, 123, 67, 0.25); }
            50% { box-shadow: 0 0 40px rgba(233, 182, 107, 0.45); }
        }
        .anim-glow-pulse {
            animation: glowPulse 3.5s ease-in-out infinite;
        }

        /* Shimmer Button Highlight Effect */
        .btn-shimmer {
            position: relative;
            overflow: hidden;
        }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -80%;
            width: 50%;
            height: 200%;
            background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.28), transparent);
            transform: rotate(25deg);
            transition: all 0.75s ease;
        }
        .btn-shimmer:hover::after {
            left: 130%;
        }

        /* Interactive 3D Card Hover */
        .card-interactive {
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease, border-color 0.35s ease;
            will-change: transform, box-shadow;
        }
        .card-interactive:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.75), 0 0 25px rgba(196, 123, 67, 0.28);
            border-color: rgba(233, 182, 107, 0.5);
        }

        /* Ensure all cards, text and sections are always 100% visible and never blacked out */
        .gsap-reveal,
        .gsap-reveal-left,
        .gsap-reveal-right,
        .gsap-reveal-scale,
        .gsap-stagger-parent > * {
            opacity: 1 !important;
            visibility: visible !important;
        }

        /* Prevent iOS Safari / Mobile WebKit date & form inputs from overflowing parent cards */
        input, select, textarea {
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
        }
        input[type="date"],
        input[type="time"],
        input[type="datetime-local"] {
            display: block;
            width: 100%;
            -webkit-appearance: none;
            appearance: none;
            color-scheme: dark;
        }
        input[type="date"]::-webkit-date-and-time-value {
            text-align: left;
        }
    </style>
    @stack('styles')
</head>
<body id="pageBody" class="bg-st-dark text-st-cream antialiased min-h-screen flex flex-col ambient-radial-glow selection:bg-st-caramel selection:text-white">


    <!-- Top Status Bar & Scroll Mask (prevents page text from bleeding above floating nav) -->
    <div class="fixed top-0 left-0 right-0 h-16 sm:h-20 bg-gradient-to-b from-[#0e0805] via-[#0e0805]/95 to-transparent pointer-events-none z-40 backdrop-blur-sm"></div>

    <!-- Floating Pill Header (Exact Match to Atelier Reference Design) -->
    <header id="floating-pill-nav" class="fixed top-3 sm:top-4 left-1/2 -translate-x-1/2 z-50 w-[94%] max-w-7xl transition-all duration-300 floating-pill-nav">
        <div class="rounded-full border border-st-gold/30 bg-[#0e0805]/90 backdrop-blur-2xl px-4 sm:px-6 py-2.5 shadow-[0_15px_45px_rgba(0,0,0,0.85),0_0_30px_rgba(233,182,107,0.18)] hover:border-st-gold/50 transition-all duration-300">
            <div class="flex items-center justify-between">
                
                <!-- Left: CAFÉ Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-gradient-to-br from-st-caramel via-st-gold to-st-choco flex items-center justify-center text-st-dark shadow-glow-gold group-hover:scale-105 group-hover:rotate-6 transition-all duration-300 border border-st-gold/60">
                        <i class="fa-solid fa-mug-saucer text-sm sm:text-base text-st-dark"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-cinzel text-lg sm:text-xl font-black tracking-widest text-[#fff0d8] flex items-center gap-1.5 group-hover:text-st-gold transition-colors">
                            CAFÉ
                        </span>
                        <span class="text-[8px] sm:text-[9px] tracking-[0.28em] uppercase font-bold text-st-gold -mt-0.5">
                            PREMIUM QUALITY
                        </span>
                    </div>
                </a>

                <!-- Center: Navigation Links -->
                <nav class="hidden lg:flex items-center space-x-7 text-xs sm:text-sm font-medium tracking-wide">
                    <a href="{{ route('home') }}" class="relative py-1 text-st-cream hover:text-st-gold transition-colors {{ request()->routeIs('home') ? 'text-st-gold font-bold' : '' }}">
                        Home
                        @if(request()->routeIs('home'))
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-gradient-to-r from-st-caramel via-st-gold to-st-caramel rounded-full shadow-glow-gold"></span>
                        @endif
                    </a>
                    <a href="{{ route('home') }}#signature-drinks" class="py-1 text-st-cream/80 hover:text-st-gold transition-colors">Our Drinks</a>
                    <a href="{{ route('menu') }}" class="relative py-1 text-st-cream hover:text-st-gold transition-colors {{ request()->routeIs('menu*') ? 'text-st-gold font-bold' : '' }}">
                        Menu
                        @if(request()->routeIs('menu*'))
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-gradient-to-r from-st-caramel via-st-gold to-st-caramel rounded-full shadow-glow-gold"></span>
                        @endif
                    </a>
                    <a href="{{ route('about') }}" class="relative py-1 text-st-cream hover:text-st-gold transition-colors {{ request()->routeIs('about') ? 'text-st-gold font-bold' : '' }}">
                        Our Story
                        @if(request()->routeIs('about'))
                        <span class="absolute -bottom-1 left-0 w-full h-[2px] bg-gradient-to-r from-st-caramel via-st-gold to-st-caramel rounded-full shadow-glow-gold"></span>
                        @endif
                    </a>
                    <a href="{{ route('reservation.index') }}" class="py-1 text-st-cream/80 hover:text-st-gold transition-colors {{ request()->routeIs('reservation.*') ? 'text-st-gold font-bold' : '' }}">
                        Book Table
                    </a>
                    <a href="{{ route('contact') }}" class="py-1 text-st-cream/80 hover:text-st-gold transition-colors {{ request()->routeIs('contact') ? 'text-st-gold font-bold' : '' }}">
                        Contact
                    </a>
                </nav>

                <!-- Right: Ambient Toggle, Search, Cart, Account & Order Now Button -->
                <div class="flex items-center space-x-1.5 sm:space-x-3 shrink-0">
                    
                    <!-- Ambient Theme / Lighting Glow Toggle -->
                    <button onclick="toggleAmbientLighting()" id="ambientLightBtn" aria-label="Toggle Lighting" class="hidden sm:flex w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/5 hover:bg-white/10 text-amber-300 hover:text-amber-200 items-center justify-center transition border border-amber-300/40 shadow-[0_0_15px_rgba(251,191,36,0.3)]" title="Toggle Roastery Warm Glow">
                        <i class="fa-solid fa-sun text-xs sm:text-sm"></i>
                    </button>

                    <!-- Search Icon Trigger -->
                    <button onclick="toggleSearchModal()" aria-label="Search Menu" class="hidden sm:flex w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/5 hover:bg-white/10 text-st-cream/80 hover:text-st-gold items-center justify-center transition border border-white/10">
                        <i class="fa-solid fa-magnifying-glass text-xs sm:text-sm"></i>
                    </button>

                    <!-- Shopping Bag Icon with Live Counter -->
                    <a href="{{ route('cart.index') }}" class="relative w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/5 hover:bg-white/10 text-st-cream/80 hover:text-st-gold flex items-center justify-center transition border border-white/10" title="Shopping Bag">
                        <i class="fa-solid fa-bag-shopping text-xs sm:text-sm"></i>
                        <span id="headerCartCount" class="absolute -top-1 -right-1 bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-black text-[9px] rounded-full h-4 w-4 sm:h-5 sm:w-5 flex items-center justify-center shadow-glow-gold">
                            {{ $globalCartCount ?? 0 }}
                        </span>
                    </a>

                    <!-- User Account / Profile -->
                    @auth
                    <div class="relative group">
                        <button class="flex items-center gap-1.5 p-1 rounded-full bg-white/5 hover:bg-white/15 border border-white/15 transition text-white">
                            @if(auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full object-cover">
                            @else
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-st-caramel text-white flex items-center justify-center font-bold text-xs">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif
                            <i class="fa-solid fa-chevron-down text-[9px] text-st-cream/60 pr-1"></i>
                        </button>
                        <div class="absolute right-0 mt-3 w-56 bg-st-obsidian/95 backdrop-blur-2xl rounded-2xl shadow-2xl border border-white/10 py-2 hidden group-hover:block hover:block z-50 text-st-cream animate-in fade-in slide-in-from-top-2">
                            <div class="px-4 py-2 border-b border-white/10">
                                <p class="text-[11px] text-st-cream/60">Signed in as</p>
                                <p class="text-sm font-bold text-white truncate">{{ auth()->user()->email }}</p>
                                <span class="inline-block mt-1 text-[10px] uppercase tracking-wider font-semibold px-2 py-0.5 rounded bg-st-caramel/20 text-st-gold border border-st-caramel/30">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </div>
                            @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs sm:text-sm text-st-gold hover:bg-white/5 font-semibold transition">
                                    <i class="fa-solid fa-chart-line w-4"></i> Admin Portal
                                </a>
                            @endif
                            <a href="{{ route('customer.profile') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs sm:text-sm text-st-cream/80 hover:bg-white/5 transition">
                                <i class="fa-regular fa-user w-4"></i> My Profile
                            </a>
                            <a href="{{ route('customer.orders') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs sm:text-sm text-st-cream/80 hover:bg-white/5 transition">
                                <i class="fa-solid fa-receipt w-4"></i> My Orders
                            </a>
                            <a href="{{ route('customer.wishlist') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs sm:text-sm text-st-cream/80 hover:bg-white/5 transition">
                                <i class="fa-regular fa-heart w-4"></i> Wishlist
                            </a>
                            <div class="border-t border-white/10 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2 text-xs sm:text-sm text-rose-400 hover:bg-rose-500/10 font-medium transition">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-4"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="hidden md:inline-flex items-center gap-1.5 text-xs font-semibold text-st-cream/90 hover:text-white border border-white/20 hover:border-st-gold/60 px-3.5 py-1.5 sm:py-2 rounded-full hover:bg-white/5 transition shadow-sm">
                        <i class="fa-regular fa-user text-xs"></i>
                        <span>Sign In</span>
                    </a>
                    @endauth

                    <!-- Order Now Button (Golden Gradient Pill with Arrow) -->
                    <a href="{{ route('menu') }}" class="btn-shimmer inline-flex items-center gap-1.5 sm:gap-2 bg-gradient-to-r from-[#d98236] via-[#e9b66b] to-[#d98236] text-[#120a06] px-3.5 sm:px-6 py-1.5 sm:py-2.5 rounded-full text-[10px] sm:text-xs font-black uppercase tracking-wider sm:tracking-widest shadow-[0_4px_25px_rgba(233,182,107,0.38)] hover:scale-105 active:scale-95 transition-all duration-300 shrink-0 whitespace-nowrap">
                        <span>ORDER NOW</span>
                        <i class="fa-solid fa-arrow-right text-[9px] sm:text-[11px]"></i>
                    </a>

                    <!-- Mobile Hamburger Menu Button -->
                    <button onclick="toggleMobileMenu()" aria-label="Toggle Navigation Menu" class="lg:hidden w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/5 hover:bg-white/10 text-st-cream flex items-center justify-center transition border border-white/10 shrink-0">
                        <i id="menuIcon" class="fa-solid fa-bars text-sm"></i>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Floating Glass Dropdown Menu -->
        <div id="mobileMenu" class="hidden lg:hidden mt-2 bg-st-obsidian/95 backdrop-blur-2xl border border-white/10 rounded-3xl p-5 space-y-2.5 shadow-2xl animate-in fade-in slide-in-from-top-2">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-st-caramel/20 text-st-gold' : 'hover:bg-white/5 text-st-cream' }}">
                <i class="fa-solid fa-house w-5 text-st-gold"></i> Home
            </a>
            <a href="{{ route('home') }}#signature-drinks" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-white/5 text-st-cream">
                <i class="fa-solid fa-sparkles w-5 text-st-gold"></i> Our Drinks
            </a>
            <a href="{{ route('menu') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('menu*') ? 'bg-st-caramel/20 text-st-gold' : 'hover:bg-white/5 text-st-cream' }}">
                <i class="fa-solid fa-utensils w-5 text-st-gold"></i> Full Menu
            </a>
            <a href="{{ route('about') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('about') ? 'bg-st-caramel/20 text-st-gold' : 'hover:bg-white/5 text-st-cream' }}">
                <i class="fa-solid fa-book-open w-5 text-st-gold"></i> Our Story
            </a>
            <a href="{{ route('reservation.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('reservation.*') ? 'bg-st-caramel/20 text-st-gold' : 'hover:bg-white/5 text-st-cream' }}">
                <i class="fa-solid fa-calendar-check w-5 text-st-gold"></i> Table Reservation
            </a>
            <a href="{{ route('offers') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-white/5 text-st-cream">
                <i class="fa-solid fa-tags w-5 text-st-gold"></i> Special Offers
            </a>
            <a href="{{ route('contact') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition hover:bg-white/5 text-st-cream">
                <i class="fa-regular fa-envelope w-5 text-st-gold"></i> Contact Us
            </a>
            <div class="pt-3 border-t border-white/10 flex flex-col gap-2">
                <a href="{{ route('menu') }}" class="w-full text-center py-2.5 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs uppercase tracking-widest shadow-glow-gold flex items-center justify-center gap-2">
                    <i class="fa-solid fa-bag-shopping"></i> Order Now
                </a>
            </div>
        </div>
    </header>

    <!-- Flash Message Toasts -->
    <div class="fixed top-24 right-5 z-50 max-w-sm space-y-3 pointer-events-none">
        @if(session('success'))
        <div class="pointer-events-auto bg-coffee-900 text-white px-5 py-4 rounded-2xl shadow-2xl border-l-4 border-amberGold-400 flex items-center justify-between gap-3 animate-in slide-in-from-right duration-300" role="alert">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-amberGold-400 text-lg"></i>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-coffee-300 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        @endif

        @if(session('error'))
        <div class="pointer-events-auto bg-rose-900 text-white px-5 py-4 rounded-2xl shadow-2xl border-l-4 border-rose-400 flex items-center justify-between gap-3" role="alert">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-rose-300 text-lg"></i>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        @endif

        @if(session('info'))
        <div class="pointer-events-auto bg-coffee-800 text-white px-5 py-4 rounded-2xl shadow-2xl border-l-4 border-amberGold-300 flex items-center justify-between gap-3" role="alert">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-info text-amberGold-300 text-lg"></i>
                <span class="text-sm font-medium">{{ session('info') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-coffee-300 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        @endif
    </div>

    <!-- Page Body Content -->
    <main class="flex-grow pt-20 sm:pt-24">
        @yield('content')
    </main>

    <!-- Floating WhatsApp Action Button -->
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $globalSettings['whatsapp_number'] ?? '15557478436') }}?text={{ urlencode('Hello CAFE! I would like to enquire about your signature cloud drinks and coffee atelier.') }}" 
       target="_blank" 
       rel="noopener noreferrer"
       class="fixed bottom-3 right-3 sm:bottom-6 sm:right-6 z-40 bg-gradient-to-r from-st-caramel to-st-gold text-st-dark w-10 h-10 sm:w-14 sm:h-14 rounded-full flex items-center justify-center shadow-glow-gold hover:scale-110 active:scale-95 transition-all duration-300 group border border-st-gold/40"
       title="Chat with CAFE Barista Concierge">
        <i class="fa-brands fa-whatsapp text-lg sm:text-2xl text-st-dark"></i>
        <span class="absolute right-12 sm:right-16 bg-st-obsidian text-st-gold text-xs font-bold px-3 py-1.5 rounded-xl whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity shadow-2xl border border-st-gold/20 pointer-events-none">
            Barista Concierge
        </span>
    </a>

    <!-- Global Search Modal (Dark Luxury) -->
    <div id="searchModal" class="fixed inset-0 bg-st-dark/85 backdrop-blur-md z-50 hidden flex items-start justify-center pt-24 px-4">
        <div class="bg-st-obsidian w-full max-w-2xl rounded-3xl shadow-2xl border border-white/10 overflow-hidden transform transition-all p-6 text-st-cream">
            <div class="flex items-center justify-between pb-4 border-b border-white/10">
                <h3 class="font-cinzel text-xl font-bold text-st-gold">Search Cafe Menu</h3>
                <button onclick="toggleSearchModal()" class="text-st-cream/60 hover:text-st-gold text-lg transition"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form action="{{ route('menu') }}" method="GET" class="mt-4">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-st-gold"></i>
                    <input type="text" name="search" placeholder="Type Caramel Cloud, Iced Vanilla, Matcha Cream, Cold Brew..." class="w-full pl-12 pr-4 py-3.5 rounded-2xl bg-white/5 border border-white/15 focus:outline-none focus:ring-2 focus:ring-st-gold font-medium text-st-cream placeholder-white/30 text-sm">
                </div>
                <div class="mt-4 flex flex-wrap gap-2 text-xs text-st-cream/60">
                    <span class="font-bold py-1 text-st-gold">Signatures:</span>
                    <a href="{{ route('menu', ['search' => 'Caramel Cloud']) }}" class="px-3 py-1 bg-white/5 rounded-full hover:bg-st-caramel hover:text-white transition">Caramel Cloud</a>
                    <a href="{{ route('menu', ['search' => 'Strawberry Cloud']) }}" class="px-3 py-1 bg-white/5 rounded-full hover:bg-st-caramel hover:text-white transition">Strawberry Cloud</a>
                    <a href="{{ route('menu', ['search' => 'Matcha Cream']) }}" class="px-3 py-1 bg-white/5 rounded-full hover:bg-st-caramel hover:text-white transition">Matcha Cream</a>
                    <a href="{{ route('menu', ['search' => 'Mocha Supreme']) }}" class="px-3 py-1 bg-white/5 rounded-full hover:bg-st-caramel hover:text-white transition">Mocha Supreme</a>
                </div>
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark px-6 py-2.5 rounded-full font-extrabold text-xs uppercase tracking-wider hover:scale-105 transition shadow-glow-gold">
                        Find Drink
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Master Footer: Awwwards-Style Dark Editorial Luxury -->
    <footer class="bg-st-obsidian text-st-cream/80 pt-20 pb-10 border-t border-white/10 relative overflow-hidden">
        
        <!-- Ambient Background Glow -->
        <div class="absolute -bottom-24 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-st-caramel/10 blur-[120px] pointer-events-none rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 pb-14 border-b border-white/10">
                
                <!-- Col 1: Brand & Philosophy -->
                <div class="lg:col-span-2 space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-st-caramel to-st-gold flex items-center justify-center text-st-dark shadow-glow-gold font-bold">
                            <i class="fa-solid fa-mug-saucer text-base text-st-dark"></i>
                        </div>
                        <span class="font-cinzel text-2xl font-black tracking-wider text-st-cream">
                            {{ $globalSettings['cafe_name'] ?? 'CAFE' }}
                        </span>
                    </div>
                    <p class="text-sm text-st-cream/70 leading-relaxed pr-6 font-light">
                        {{ $globalSettings['cafe_description'] ?? 'Sweet meets bold. Rich espresso, golden caramel and silky cream in every indulgent sip. An Awwwards-inspired 3D sensory coffee atelier.' }}
                    </p>
                    <div class="flex items-center space-x-3 pt-2">
                        <a href="{{ $globalSettings['facebook_url'] ?? '#' }}" target="_blank" class="w-9 h-9 rounded-full bg-white/5 hover:bg-st-caramel flex items-center justify-center text-st-cream hover:text-white transition border border-white/10"><i class="fa-brands fa-facebook-f text-xs"></i></a>
                        <a href="{{ $globalSettings['instagram_url'] ?? '#' }}" target="_blank" class="w-9 h-9 rounded-full bg-white/5 hover:bg-st-caramel flex items-center justify-center text-st-cream hover:text-white transition border border-white/10"><i class="fa-brands fa-instagram text-xs"></i></a>
                        <a href="{{ $globalSettings['twitter_url'] ?? '#' }}" target="_blank" class="w-9 h-9 rounded-full bg-white/5 hover:bg-st-caramel flex items-center justify-center text-st-cream hover:text-white transition border border-white/10"><i class="fa-brands fa-x-twitter text-xs"></i></a>
                        <a href="{{ $globalSettings['youtube_url'] ?? '#' }}" target="_blank" class="w-9 h-9 rounded-full bg-white/5 hover:bg-st-caramel flex items-center justify-center text-st-cream hover:text-white transition border border-white/10"><i class="fa-brands fa-youtube text-xs"></i></a>
                    </div>
                </div>

                <!-- Col 2: Atelier Nav -->
                <div>
                    <h4 class="font-cinzel text-sm font-bold text-st-gold uppercase tracking-widest mb-4">The Atelier</h4>
                    <ul class="space-y-2.5 text-sm text-st-cream/70">
                        <li><a href="{{ route('home') }}" class="hover:text-st-gold transition">Home Canvas</a></li>
                        <li><a href="{{ route('home') }}#signature-drinks" class="hover:text-st-gold transition">Signature Drinks</a></li>
                        <li><a href="{{ route('menu') }}" class="hover:text-st-gold transition">Full Tasting Menu</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-st-gold transition">Our Story & Craft</a></li>
                        <li><a href="{{ route('reservation.index') }}" class="hover:text-st-gold transition">Table Reservation</a></li>
                        <li><a href="{{ route('offers') }}" class="hover:text-st-gold transition">Exclusive Offers</a></li>
                    </ul>
                </div>

                <!-- Col 3: Customer Care -->
                <div>
                    <h4 class="font-cinzel text-sm font-bold text-st-gold uppercase tracking-widest mb-4">Concierge</h4>
                    <ul class="space-y-2.5 text-sm text-st-cream/70">
                        <li><a href="{{ route('order.track') }}" class="hover:text-st-gold transition">Track Live Order</a></li>
                        <li><a href="{{ route('reviews') }}" class="hover:text-st-gold transition">Customer Reviews</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-st-gold transition">FAQs</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-st-gold transition">Contact & Locations</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-st-gold transition">Privacy Policy</a></li>
                        <li><a href="{{ route('terms') }}" class="hover:text-st-gold transition">Terms of Service</a></li>
                    </ul>
                </div>

                <!-- Col 4: Newsletter -->
                <div>
                    <h4 class="font-cinzel text-sm font-bold text-st-gold uppercase tracking-widest mb-4">Sip Society</h4>
                    <p class="text-xs text-st-cream/60 mb-3">Join our private tasting list for limited-batch seasonal micro-lots.</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-2">
                        @csrf
                        <div class="relative">
                            <input type="email" name="email" required placeholder="Enter your email" class="w-full px-3.5 py-2.5 rounded-xl bg-white/5 border border-white/10 text-xs text-white placeholder-white/30 focus:outline-none focus:ring-1 focus:ring-st-gold">
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-st-caramel to-st-gold hover:from-st-gold hover:to-st-caramel text-st-dark font-extrabold text-xs py-2.5 rounded-xl transition shadow-glow-gold">
                            Join Atelier
                        </button>
                    </form>
                    <div class="mt-4 pt-3 border-t border-white/10 text-xs text-st-cream/60 space-y-1">
                        <p><i class="fa-solid fa-phone text-st-gold mr-2"></i>{{ $globalSettings['contact_phone'] ?? '+1 (555) 747-8436' }}</p>
                        <p><i class="fa-solid fa-envelope text-st-gold mr-2"></i>{{ $globalSettings['contact_email'] ?? 'hello@cafe.com' }}</p>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright & Credit -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-st-cream/50 gap-4">
                <p>&copy; {{ date('Y') }} {{ $globalSettings['cafe_name'] ?? 'CAFE' }}. Handcrafted with Passion & WebGL 3D.</p>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('privacy') }}" class="hover:text-st-gold">Privacy</a>
                    <a href="{{ route('terms') }}" class="hover:text-st-gold">Terms</a>
                    <a href="{{ route('login') }}" class="hover:text-st-gold">Staff Portal</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        function toggleAmbientLighting() {
            const body = document.getElementById('pageBody');
            const btn = document.getElementById('ambientLightBtn');
            const isActive = body.classList.toggle('ambient-warmth-active');
            if (isActive) {
                if (btn) btn.classList.add('bg-amber-400/25', 'text-amber-200');
                showToast('✨ Roastery Warm Lighting Enabled');
            } else {
                if (btn) btn.classList.remove('bg-amber-400/25', 'text-amber-200');
                showToast('🌙 Ambient Lighting Mode');
            }
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        function toggleSearchModal() {
            const modal = document.getElementById('searchModal');
            modal.classList.toggle('hidden');
        }

        // Global AJAX Add to Cart helper
        function addToCartAjax(productId, quantity = 1, notes = '') {
            fetch("{{ route('cart.add') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity,
                    notes: notes
                })
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    const badge = document.getElementById('headerCartCount');
                    if(badge) {
                        badge.innerText = data.cart_count;
                        if (typeof gsap !== 'undefined') {
                            gsap.fromTo(badge, { scale: 1.8, rotate: -15 }, { scale: 1, rotate: 0, duration: 0.5, ease: 'elastic.out(1.3, 0.35)' });
                        }
                    }
                    showToast(data.message);
                } else {
                    showToast(data.message || 'Error adding product', 'error');
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Something went wrong. Please try again.', 'error');
            });
        }

        function showToast(message, type = 'success') {
            const container = document.querySelector('.fixed.top-24.right-5');
            const toast = document.createElement('div');
            toast.className = `pointer-events-auto ${type === 'success' ? 'bg-coffee-900 border-amberGold-400' : 'bg-rose-900 border-rose-400'} text-white px-5 py-4 rounded-2xl shadow-2xl border-l-4 flex items-center justify-between gap-3 transition-all duration-300`;
            toast.innerHTML = `
                <div class="flex items-center gap-3">
                    <i class="fa-solid ${type === 'success' ? 'fa-circle-check text-amberGold-400' : 'fa-circle-exclamation text-rose-300'} text-lg"></i>
                    <span class="text-sm font-medium">${message}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-coffee-300 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            `;
            container.appendChild(toast);
            setTimeout(() => {
                toast.remove();
            }, 4000);
        }

        /* ========================================================= */
        /* GLOBAL GSAP SCROLLTRIGGER ANIMATION INITIALIZER           */
        /* ========================================================= */
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof gsap !== 'undefined') {
                if (typeof ScrollTrigger !== 'undefined') {
                    gsap.registerPlugin(ScrollTrigger);
                }

                // Ensure all elements and cards are 100% visible immediately (no blackouts)
                document.querySelectorAll('.gsap-reveal, .gsap-reveal-left, .gsap-reveal-right, .gsap-reveal-scale, .gsap-stagger-parent > *').forEach(el => {
                    el.style.opacity = '1';
                    el.style.visibility = 'visible';
                });

                // 7. Interactive Magnetic Buttons (.btn-magnetic)
                document.querySelectorAll('.btn-magnetic').forEach(btn => {
                    btn.addEventListener('mousemove', (e) => {
                        const rect = btn.getBoundingClientRect();
                        const x = e.clientX - rect.left - rect.width / 2;
                        const y = e.clientY - rect.top - rect.height / 2;
                        gsap.to(btn, { x: x * 0.22, y: y * 0.22, duration: 0.25, ease: 'power2.out' });
                    });
                    btn.addEventListener('mouseleave', () => {
                        gsap.to(btn, { x: 0, y: 0, duration: 0.5, ease: 'elastic.out(1.1, 0.4)' });
                    });
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
