@extends('layouts.app')

@section('title', ($globalSettings['cafe_name'] ?? 'CAFE') . ' | Premium 3D Interactive Coffee Atelier')

@section('content')

<!-- ========================================================================= -->
<!-- HERO SECTION: CAFE 3D IMMERSIVE COFFEE EXPERIENCE                   -->
<!-- (EXACT COMPOSITION MATCHING LAPTOP REFERENCE SCREEN)                      -->
<!-- ========================================================================= -->
<section id="hero-section" class="relative min-h-screen flex flex-col justify-center overflow-hidden bg-gradient-to-br from-[#452319] via-[#2c140d] to-[#170e0b] pt-16 pb-16 lg:py-0">

    <!-- Ambient Oversized Editorial Background Typography (Matches Reference "CARAMEL") -->
    <div class="absolute inset-0 flex items-center justify-end pointer-events-none select-none overflow-hidden z-0 pr-4 lg:pr-16">
        <span id="heroBgText" class="font-cinzel text-[20vw] font-black uppercase tracking-widest text-[#c47b43]/15 select-none pointer-events-none leading-none drop-shadow-sm">
            CARAMEL
        </span>
    </div>

    <!-- Warm Cinematic Lighting Glow Orbs -->
    <div class="absolute top-1/4 right-1/3 w-[550px] h-[550px] bg-[#c47b43]/20 rounded-full blur-[150px] pointer-events-none"></div>
    <div class="absolute bottom-12 left-12 w-[400px] h-[400px] bg-[#e9b66b]/12 rounded-full blur-[130px] pointer-events-none"></div>

    <!-- Floating 3D Manual Controls Deck (Centered Below Navbar - Matches Reference) -->
    <div class="w-full flex items-center justify-center gap-2 sm:gap-3 pt-14 sm:pt-28 pb-1 px-4 z-40 relative">
        <div class="flex items-center gap-1.5 p-1.5 rounded-full bg-[#0e0a08]/90 backdrop-blur-2xl border border-st-gold/30 shadow-[0_8px_32px_rgba(0,0,0,0.65),0_0_25px_rgba(233,182,107,0.15)]">
            <!-- Play/Pause Toggle -->
            <button type="button" onclick="toggle3DAnimation()" id="ctrlPlayPause" class="w-8 h-8 rounded-full bg-white/5 hover:bg-st-gold hover:text-st-dark text-st-cream flex items-center justify-center transition border border-white/10 text-xs shadow-sm" title="Play / Pause Animation">
                <i class="fa-solid fa-pause text-[11px]" id="ctrlPlayPauseIcon"></i>
            </button>
            <!-- 360 Spin -->
            <button type="button" onclick="trigger3DSpin()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-st-gold hover:text-st-dark text-st-cream flex items-center justify-center transition border border-white/10 text-xs shadow-sm" title="360° Product Rotation">
                <i class="fa-solid fa-rotate text-[11px]"></i>
            </button>
            <!-- Cinematic Tour -->
            <button type="button" onclick="triggerCinematicTour()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-st-gold hover:text-st-dark text-st-cream flex items-center justify-center transition border border-white/10 text-xs shadow-sm" title="Cinematic Coffee Presentation">
                <i class="fa-solid fa-video text-[11px]"></i>
            </button>
            <div class="w-[1px] h-4 bg-white/20 my-auto"></div>
            <!-- Zoom In -->
            <button type="button" onclick="zoom3DCamera(-1.8)" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 text-st-cream hover:text-st-gold flex items-center justify-center transition border border-white/10 text-xs" title="Zoom In (+)">
                <i class="fa-solid fa-plus text-[11px]"></i>
            </button>
            <!-- Zoom Out -->
            <button type="button" onclick="zoom3DCamera(1.8)" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/15 text-st-cream hover:text-st-gold flex items-center justify-center transition border border-white/10 text-xs" title="Zoom Out (-)">
                <i class="fa-solid fa-minus text-[11px]"></i>
            </button>
            <!-- Reset View -->
            <button type="button" onclick="reset3DView()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-st-caramel hover:text-white text-st-cream flex items-center justify-center transition border border-white/10 text-xs shadow-sm" title="Reset Cup Position & View">
                <i class="fa-solid fa-arrows-rotate text-[11px]"></i>
            </button>
        </div>

        <!-- 3D Interaction Hint Badge with Pulsing Green Dot -->
        <div class="hidden md:flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0e0a08]/80 backdrop-blur-md border border-white/10 text-[10px] text-st-cream/70 select-none shadow-md">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>Drag to Rotate • Scroll to Zoom • Click Objects</span>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 py-2 sm:py-4 lg:py-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-4 items-center min-h-[70vh]">

            <!-- ============================================================= -->
            <!-- HERO BLOCK 1: CATEGORY & TITLE (Mobile Order 1, Desktop Col 5) -->
            <!-- ============================================================= -->
            <div class="order-1 lg:col-span-5 space-y-3 sm:space-y-6 z-20">
                
                <!-- Small Category Tag with Seedling/Coffee Icon (e.g., "01 — ICED CARAMEL COFFEE") -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-st-gold/30 backdrop-blur-md">
                    <i class="fa-solid fa-seedling text-st-gold text-xs"></i>
                    <span id="heroCategory" class="text-st-gold text-[11px] sm:text-sm font-bold tracking-[0.2em] sm:tracking-[0.25em] uppercase font-mono">
                        01 — ICED CARAMEL COFFEE
                    </span>
                    <span class="sr-only">Daily Brew Heaven</span>
                </div>

                <!-- Main Editorial Heading ("Caramel Cloud") with Artistic Golden Swoosh -->
                <div class="relative">
                    <h1 class="font-serif italic lg:not-italic text-4xl sm:text-6xl xl:text-7xl font-extrabold text-[#fff0d8] tracking-tight leading-[1.05] drop-shadow-2xl">
                        <span id="heroTitle">Caramel Cloud</span>
                    </h1>
                    
                    <!-- Elegant Flowing Golden Swoosh Underline (Matches Reference Screenshot) -->
                    <div class="relative w-full max-w-xs sm:max-w-md -mt-1 sm:-mt-2 mb-1.5 pointer-events-none select-none">
                        <svg viewBox="0 0 320 28" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                            <path d="M4 14C85 24 185 26 316 6" stroke="url(#goldenSwooshGrad)" stroke-width="3.5" stroke-linecap="round"/>
                            <defs>
                                <linearGradient id="goldenSwooshGrad" x1="4" y1="14" x2="316" y2="6" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#C47B43" stop-opacity="0.3"/>
                                    <stop offset="0.45" stop-color="#E9B66B"/>
                                    <stop offset="1" stop-color="#C47B43"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>

                    <!-- Subheading ("SWEET MEETS BOLD.") -->
                    <p id="heroSubtitle" class="text-st-gold font-syne font-extrabold text-[11px] sm:text-sm tracking-[0.2em] sm:tracking-[0.25em] uppercase mt-1">
                        SWEET MEETS BOLD.
                    </p>
                </div>

            </div>

            <!-- ============================================================= -->
            <!-- HERO BLOCK 2: 3D THREE.JS WEBGL COFFEE CANVAS                 -->
            <!-- (Mobile Order 2: Right under Title; Desktop: Col 7, Row-Span 2)-->
            <!-- ============================================================= -->
            <div class="order-2 lg:col-span-7 lg:row-span-2 relative flex justify-center items-center h-[300px] sm:h-[420px] lg:h-[740px] w-full my-1 lg:my-0">
                
                <!-- 3D Canvas Container -->
                <div id="canvas-container" class="relative w-full h-full flex items-center justify-center cursor-grab active:cursor-grabbing select-none">
                    <canvas id="webgl-canvas" class="w-full h-full block relative z-10"></canvas>

                    <!-- Realistic Product Photography Fallback / Ambient Halo -->
                    <div id="fallback-render" class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-0 transition-opacity duration-700">
                        <img id="fallbackImg" src="https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=85" alt="3D Coffee Glass" class="max-h-[85%] object-contain drop-shadow-[0_20px_50px_rgba(196,123,67,0.35)]">
                    </div>

                    <!-- Ambient Center Glow Behind 3D Cup -->
                    <div id="cupGlow" class="absolute w-64 h-64 sm:w-[420px] sm:h-[420px] rounded-full bg-st-caramel/30 blur-3xl pointer-events-none transition-colors duration-700"></div>
                </div>

            </div>

            <!-- ============================================================= -->
            <!-- HERO BLOCK 3: DESCRIPTION, TAGS & CTA BUTTONS                 -->
            <!-- (Mobile Order 3; Desktop: Col 5)                              -->
            <!-- ============================================================= -->
            <div class="order-3 lg:col-span-5 space-y-4 sm:space-y-6 z-20">

                <!-- Product Description -->
                <p id="heroDescription" class="text-[#fff0d8]/85 text-xs sm:text-base max-w-md font-light leading-relaxed">
                    Rich espresso, golden caramel and silky cream in every indulgent sip.
                </p>

                <!-- Ingredient Tags: ESPRESSO | GOLDEN CARAMEL | SILKY CREAM -->
                <div>
                    <div id="heroIngredients" class="flex flex-wrap items-center gap-1.5 sm:gap-2.5">
                        <span class="px-3 sm:px-4 py-1 sm:py-1.5 rounded-full bg-white/5 border border-white/10 text-[10px] sm:text-xs font-semibold tracking-wider text-[#fff0d8]/90 uppercase hover:border-st-gold/50 transition">
                            ESPRESSO
                        </span>
                        <span class="px-3 sm:px-4 py-1 sm:py-1.5 rounded-full bg-st-caramel/25 border border-st-caramel/60 text-[10px] sm:text-xs font-semibold tracking-wider text-st-gold uppercase shadow-glow-caramel">
                            GOLDEN CARAMEL
                        </span>
                        <span class="px-3 sm:px-4 py-1 sm:py-1.5 rounded-full bg-white/5 border border-white/10 text-[10px] sm:text-xs font-semibold tracking-wider text-[#fff0d8]/90 uppercase hover:border-st-gold/50 transition">
                            SILKY CREAM
                        </span>
                    </div>
                </div>

                <!-- Price Pill & Primary Action CTA (Matches Reference) -->
                <div class="pt-1 sm:pt-2 flex flex-wrap items-center gap-2.5 sm:gap-6">
                    <button id="heroOrderBtn" onclick="orderActiveDrink()" class="btn-shimmer btn-magnetic bg-gradient-to-r from-[#5a2818] via-[#8B4513] to-[#C47B43] hover:from-st-caramel hover:to-st-gold text-[#fff0d8] font-bold text-[11px] sm:text-xs uppercase tracking-wider sm:tracking-widest px-5 sm:px-8 py-2.5 sm:py-3.5 rounded-full border border-st-gold/70 shadow-glow-caramel hover:scale-105 active:scale-95 transition-all duration-300 flex items-center gap-2">
                        <span>GOLDEN CARAMEL</span>
                        <i class="fa-solid fa-arrow-right text-[10px] sm:text-xs"></i>
                    </button>

                    <div class="px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-full bg-black/45 border border-st-gold/40 backdrop-blur-md shadow-lg flex items-center gap-1.5 sm:gap-2">
                        <span class="text-[8px] sm:text-[9px] uppercase tracking-widest text-[#fff0d8]/60 font-bold">FROM</span>
                        <span id="heroPrice" class="font-cinzel text-lg sm:text-2xl font-black text-st-gold">
                            $6.50
                        </span>
                        <i class="fa-solid fa-seedling text-[10px] sm:text-xs text-st-gold"></i>
                    </div>

                    <a id="heroExploreBtn" href="{{ route('menu') }}" class="btn-magnetic px-3.5 sm:px-5 py-2 sm:py-3 rounded-full border border-white/15 text-st-cream hover:text-st-gold hover:border-st-gold/50 text-[10px] sm:text-xs font-bold uppercase tracking-wider transition">
                        Explore Menu
                    </a>
                </div>

            </div>

        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- BOTTOM HERO BAR: CURATED DRINK SLIDER                                 -->
    <!-- ===================================================================== -->
    <div class="relative lg:absolute bottom-0 lg:bottom-3 left-0 right-0 z-30 px-4 sm:px-8 flex items-center justify-center lg:justify-end mt-6 lg:mt-0 pointer-events-none">

        <!-- Interactive Curated Drinks Slider Bar (Centered on Mobile, Right on Desktop) -->
        <div class="pointer-events-auto flex items-center gap-2 sm:gap-4 bg-[#0e0a08]/90 backdrop-blur-2xl border border-white/12 rounded-full px-3.5 sm:px-6 py-2 sm:py-2.5 shadow-[0_12px_40px_rgba(0,0,0,0.6)] max-w-full overflow-hidden">
            
            <!-- Previous Button -->
            <button onclick="prevDrink()" aria-label="Previous Drink" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/20 text-st-cream hover:text-st-gold flex items-center justify-center transition border border-white/10 text-xs">
                <i class="fa-solid fa-arrow-left"></i>
            </button>

            <!-- 6 Miniature Drink Color Capsules -->
            <div id="drinkThumbnailsContainer" class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
                <!-- 01. Matcha (Emerald Green) -->
                <div onclick="selectDrink(3)" data-index="3" class="drink-thumb group flex items-center shrink-0 cursor-pointer transition-all duration-300 opacity-60 hover:opacity-100" title="Matcha Cream">
                    <div class="thumb-circle w-9 h-9 sm:w-10 sm:h-10 rounded-full p-0.5 border-2 border-transparent group-hover:border-emerald-400 relative overflow-hidden transition-all duration-300 group-hover:scale-110 bg-[#2e4a20] flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-mug-saucer text-emerald-300 text-xs"></i>
                    </div>
                </div>

                <!-- 02. Caramel Cloud (Amber/Caramel - Active) -->
                <div onclick="selectDrink(0)" data-index="0" class="drink-thumb active group flex items-center shrink-0 cursor-pointer transition-all duration-300" title="Caramel Cloud">
                    <div class="thumb-circle w-9 h-9 sm:w-10 sm:h-10 rounded-full p-0.5 border-2 border-st-gold shadow-glow-gold relative overflow-hidden transition-all duration-300 group-hover:scale-110 bg-[#5a2d18] flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-glass-water text-st-gold text-xs"></i>
                    </div>
                </div>

                <!-- 03. Strawberry Cloud (Pink Berry) -->
                <div onclick="selectDrink(2)" data-index="2" class="drink-thumb group flex items-center shrink-0 cursor-pointer transition-all duration-300 opacity-60 hover:opacity-100" title="Strawberry Cloud">
                    <div class="thumb-circle w-9 h-9 sm:w-10 sm:h-10 rounded-full p-0.5 border-2 border-transparent group-hover:border-rose-400 relative overflow-hidden transition-all duration-300 group-hover:scale-110 bg-[#6d2139] flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-heart text-rose-300 text-xs"></i>
                    </div>
                </div>

                <!-- 04. Iced Vanilla / Golden Sunrise -->
                <div onclick="selectDrink(1)" data-index="1" class="drink-thumb group flex items-center shrink-0 cursor-pointer transition-all duration-300 opacity-60 hover:opacity-100" title="Iced Vanilla">
                    <div class="thumb-circle w-9 h-9 sm:w-10 sm:h-10 rounded-full p-0.5 border-2 border-transparent group-hover:border-amber-400 relative overflow-hidden transition-all duration-300 group-hover:scale-110 bg-[#7a481c] flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-sun text-amber-300 text-xs"></i>
                    </div>
                </div>

                <!-- 05. Blueberry Ice (Purple Indigo) -->
                <div onclick="selectDrink(4)" data-index="4" class="drink-thumb group flex items-center shrink-0 cursor-pointer transition-all duration-300 opacity-60 hover:opacity-100" title="Blueberry Ice">
                    <div class="thumb-circle w-9 h-9 sm:w-10 sm:h-10 rounded-full p-0.5 border-2 border-transparent group-hover:border-indigo-400 relative overflow-hidden transition-all duration-300 group-hover:scale-110 bg-[#352a5a] flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-snowflake text-indigo-300 text-xs"></i>
                    </div>
                </div>

                <!-- 06. Mocha Supreme (Dark Chocolate) -->
                <div onclick="selectDrink(5)" data-index="5" class="drink-thumb group flex items-center shrink-0 cursor-pointer transition-all duration-300 opacity-60 hover:opacity-100" title="Mocha Supreme">
                    <div class="thumb-circle w-9 h-9 sm:w-10 sm:h-10 rounded-full p-0.5 border-2 border-transparent group-hover:border-amber-700 relative overflow-hidden transition-all duration-300 group-hover:scale-110 bg-[#241008] flex items-center justify-center shadow-md">
                        <i class="fa-solid fa-fire-flame-curved text-amber-500 text-xs"></i>
                    </div>
                </div>
            </div>

            <!-- Active Number Counter (Matches "03 / 06") -->
            <div class="flex items-center gap-2 pl-1 border-l border-white/10">
                <span id="carouselCounter" class="font-cinzel text-xs font-bold text-st-gold">
                    01 / 06
                </span>
                <!-- Golden Slider Progress Track Line -->
                <div class="w-12 sm:w-20 h-1 bg-white/20 rounded-full overflow-hidden">
                    <div id="sliderProgress" class="h-full bg-gradient-to-r from-st-caramel to-st-gold transition-all duration-500" style="width: 16.66%;"></div>
                </div>
            </div>

            <!-- Next Button -->
            <button onclick="nextDrink()" aria-label="Next Drink" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/20 text-st-cream hover:text-st-gold flex items-center justify-center transition border border-white/10 text-xs">
                <i class="fa-solid fa-arrow-right"></i>
            </button>

            <!-- Drag to Explore Hint -->
            <span class="text-[10px] tracking-[0.25em] font-mono text-st-cream/60 uppercase hidden md:inline-block pl-2 border-l border-white/10">
                — DRAG TO EXPLORE
            </span>
        </div>

    </div>

</section>

<!-- ========================================================================= -->
<!-- SECTION 0: BEST SELLERS (3 CLASSIC CUPS - FRESHLY PULLED DAILY)           -->
<!-- ========================================================================= -->
<section id="best-sellers" class="py-24 bg-[#140b08] relative border-t border-white/5 overflow-hidden">
    
    <!-- Top-Right Dynamic Golden Liquid Ribbon Splash (Matches Reference Screenshot) -->
    <div class="absolute top-0 right-0 w-[420px] lg:w-[580px] h-[360px] pointer-events-none select-none z-0 opacity-80">
        <svg viewBox="0 0 600 400" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <path d="M600 20C480 30 380 90 320 180C260 270 310 360 420 370C530 380 580 290 560 220C540 150 460 120 400 150C340 180 320 250 370 290" stroke="url(#liquidWaveGrad1)" stroke-width="28" stroke-linecap="round" stroke-linejoin="round" opacity="0.85" filter="url(#goldWaveGlow)"/>
            <path d="M600 60C490 80 410 130 370 200C330 270 380 330 460 320" stroke="url(#liquidWaveGrad2)" stroke-width="12" stroke-linecap="round" opacity="0.6"/>
            <defs>
                <filter id="goldWaveGlow" x="-20%" y="-20%" width="140%" height="140%">
                    <feGaussianBlur stdDeviation="8" result="blur"/>
                    <feComposite in="SourceGraphic" in2="blur" operator="over"/>
                </filter>
                <linearGradient id="liquidWaveGrad1" x1="600" y1="20" x2="320" y2="350" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#E9B66B"/>
                    <stop offset="0.5" stop-color="#C47B43"/>
                    <stop offset="1" stop-color="#603321" stop-opacity="0.2"/>
                </linearGradient>
                <linearGradient id="liquidWaveGrad2" x1="600" y1="60" x2="370" y2="300" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#FFF0D8" stop-opacity="0.9"/>
                    <stop offset="1" stop-color="#C47B43" stop-opacity="0.3"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <!-- Floating Coffee Beans & Leaves Decorative Accents -->
    <div class="absolute top-12 right-24 pointer-events-none select-none z-10 anim-float hidden sm:block">
        <div class="w-6 h-8 rounded-full bg-gradient-to-br from-[#4a2412] to-[#170e0b] border border-st-gold/40 shadow-glow-gold rotate-45 flex items-center justify-center">
            <div class="w-[1px] h-6 bg-[#170e0b]"></div>
        </div>
    </div>
    <div class="absolute top-36 right-64 pointer-events-none select-none z-10 anim-float-delayed hidden md:block">
        <div class="w-7 h-9 rounded-full bg-gradient-to-br from-[#381a0d] to-[#120804] border border-st-gold/30 shadow-md rotate-12 flex items-center justify-center">
            <div class="w-[1px] h-7 bg-[#0e0603]"></div>
        </div>
    </div>
    <div class="absolute top-28 left-8 pointer-events-none select-none z-10 anim-float hidden lg:block opacity-75">
        <i class="fa-solid fa-leaf text-emerald-500 text-xl rotate-[-25deg] filter drop-shadow-[0_4px_12px_rgba(46,125,50,0.5)]"></i>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        
        <!-- Header: Freshly Pulled Daily / Best Sellers -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gsap-reveal">
            <div>
                <span class="inline-flex items-center gap-2 text-st-gold font-syne text-xs font-bold uppercase tracking-[0.25em] mb-2">
                    <i class="fa-solid fa-mug-saucer text-xs"></i>
                    FRESHLY PULLED DAILY
                </span>
                <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#fff0d8] tracking-tight flex items-center gap-2">
                    <span class="text-st-gold">✦</span> Best Sellers
                </h2>
            </div>
            <p class="text-[#fff0d8]/75 text-sm sm:text-base max-w-md font-light mt-3 md:mt-0 leading-relaxed">
                Our timeless classic barista extractions. Pure, bold, and crafted to resolute perfection.
            </p>
        </div>

        <!-- 3 Cards: Espresso, Americano, Cappuccino (Exact Match to Reference Screenshot) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 lg:gap-8 gsap-stagger-parent">
            
            <!-- Card 1: Espresso -->
            <div class="card-interactive bg-gradient-to-b from-[#381a0e]/95 via-[#231008]/95 to-[#150a06]/95 border border-st-gold/30 hover:border-st-gold/60 rounded-3xl p-6 pt-10 text-center relative shadow-[0_20px_45px_rgba(0,0,0,0.7)] group transition-all duration-300 overflow-hidden flex flex-col justify-between">
                <!-- Inner Arch Highlight -->
                <div class="absolute top-0 left-0 right-0 h-28 bg-gradient-to-b from-st-caramel/15 to-transparent rounded-t-3xl pointer-events-none"></div>

                <div>
                    <!-- Center Inset Dish / Coffee Cup Photo -->
                    <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto rounded-full p-1.5 bg-[#0e0704] border border-st-gold/50 shadow-[0_0_25px_rgba(233,182,107,0.35)] overflow-hidden relative group-hover:scale-105 transition-transform duration-300">
                        <img src="https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?auto=format&fit=crop&w=400&q=85" alt="Espresso" class="w-full h-full object-cover rounded-full">
                    </div>
                    <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-[#fff0d8] mt-4 group-hover:text-st-gold transition-colors">
                        Espresso
                    </h3>
                    <p class="text-xs text-[#fff0d8]/70 font-light mt-1.5 leading-relaxed max-w-xs mx-auto">
                        Rich concentrated shot of pure coffee.
                    </p>
                </div>

                <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
                    <span class="font-cinzel font-bold text-xl text-st-gold">$3.50</span>
                    <button onclick="addToCartAjax(1)" class="btn-shimmer bg-gradient-to-r from-st-caramel to-st-gold text-st-dark px-5 py-2 rounded-full font-bold text-xs uppercase tracking-wider shadow-glow-gold hover:scale-105 active:scale-95 transition-all flex items-center gap-1.5">
                        <span>ORDER NOW</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </div>

            <!-- Card 2: Americano -->
            <div class="card-interactive bg-gradient-to-b from-[#381a0e]/95 via-[#231008]/95 to-[#150a06]/95 border border-st-gold/30 hover:border-st-gold/60 rounded-3xl p-6 pt-10 text-center relative shadow-[0_20px_45px_rgba(0,0,0,0.7)] group transition-all duration-300 overflow-hidden flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-28 bg-gradient-to-b from-st-caramel/15 to-transparent rounded-t-3xl pointer-events-none"></div>

                <div>
                    <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto rounded-full p-1.5 bg-[#0e0704] border border-st-gold/50 shadow-[0_0_25px_rgba(233,182,107,0.35)] overflow-hidden relative group-hover:scale-105 transition-transform duration-300">
                        <img src="https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=400&q=85" alt="Americano" class="w-full h-full object-cover rounded-full">
                    </div>
                    <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-[#fff0d8] mt-4 group-hover:text-st-gold transition-colors">
                        Americano
                    </h3>
                    <p class="text-xs text-[#fff0d8]/70 font-light mt-1.5 leading-relaxed max-w-xs mx-auto">
                        Smooth and balanced with a refined flavour.
                    </p>
                </div>

                <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
                    <span class="font-cinzel font-bold text-xl text-st-gold">$3.75</span>
                    <button onclick="addToCartAjax(2)" class="btn-shimmer bg-gradient-to-r from-st-caramel to-st-gold text-st-dark px-5 py-2 rounded-full font-bold text-xs uppercase tracking-wider shadow-glow-gold hover:scale-105 active:scale-95 transition-all flex items-center gap-1.5">
                        <span>ORDER NOW</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </div>

            <!-- Card 3: Cappuccino -->
            <div class="card-interactive bg-gradient-to-b from-[#381a0e]/95 via-[#231008]/95 to-[#150a06]/95 border border-st-gold/30 hover:border-st-gold/60 rounded-3xl p-6 pt-10 text-center relative shadow-[0_20px_45px_rgba(0,0,0,0.7)] group transition-all duration-300 overflow-hidden flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-28 bg-gradient-to-b from-st-caramel/15 to-transparent rounded-t-3xl pointer-events-none"></div>

                <div>
                    <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto rounded-full p-1.5 bg-[#0e0704] border border-st-gold/50 shadow-[0_0_25px_rgba(233,182,107,0.35)] overflow-hidden relative group-hover:scale-105 transition-transform duration-300">
                        <img src="https://images.unsplash.com/photo-1534778101976-62847782c213?auto=format&fit=crop&w=400&q=85" alt="Cappuccino" class="w-full h-full object-cover rounded-full">
                    </div>
                    <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-[#fff0d8] mt-4 group-hover:text-st-gold transition-colors">
                        Cappuccino
                    </h3>
                    <p class="text-xs text-[#fff0d8]/70 font-light mt-1.5 leading-relaxed max-w-xs mx-auto">
                        Velvety blend of espresso, milk and airy foam.
                    </p>
                </div>

                <div class="mt-8 pt-4 border-t border-white/10 flex items-center justify-between">
                    <span class="font-cinzel font-bold text-xl text-st-gold">$4.25</span>
                    <button onclick="addToCartAjax(3)" class="btn-shimmer bg-gradient-to-r from-st-caramel to-st-gold text-st-dark px-5 py-2 rounded-full font-bold text-xs uppercase tracking-wider shadow-glow-gold hover:scale-105 active:scale-95 transition-all flex items-center gap-1.5">
                        <span>ORDER NOW</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- SECTION 1: OUR SIGNATURE DRINKS (EXACT MATCH TO REFERENCE SCREENSHOT)     -->
<!-- ========================================================================= -->
<section id="signature-drinks" class="py-24 bg-[#0e0705] relative border-t border-white/5 overflow-hidden">
    
    <!-- Flowing Golden Liquid Wave Ribbon (Right Margin Accent) -->
    <div class="absolute top-1/4 right-0 w-[480px] lg:w-[620px] h-[750px] pointer-events-none select-none z-0 opacity-75">
        <svg viewBox="0 0 500 800" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <path d="M500 50C380 120 320 280 410 420C500 560 380 720 220 780" stroke="url(#sigLiquidGrad)" stroke-width="24" stroke-linecap="round" opacity="0.75" filter="url(#goldWaveGlow)"/>
            <path d="M500 120C420 180 370 300 430 420C490 540 400 680 300 720" stroke="#FFF0D8" stroke-width="6" stroke-linecap="round" opacity="0.4"/>
            <defs>
                <linearGradient id="sigLiquidGrad" x1="500" y1="50" x2="220" y2="780" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#E9B66B"/>
                    <stop offset="0.5" stop-color="#C47B43"/>
                    <stop offset="1" stop-color="#452319" stop-opacity="0.3"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <!-- Floating Coffee Beans & Leaves Accents -->
    <div class="absolute top-20 right-16 pointer-events-none select-none z-10 anim-float hidden sm:block">
        <div class="w-6 h-8 rounded-full bg-gradient-to-br from-[#4a2412] to-[#170e0b] border border-st-gold/40 shadow-glow-gold rotate-[55deg] flex items-center justify-center">
            <div class="w-[1px] h-6 bg-[#170e0b]"></div>
        </div>
    </div>
    <div class="absolute top-1/2 right-8 pointer-events-none select-none z-10 anim-float-delayed hidden md:block">
        <div class="w-8 h-10 rounded-full bg-gradient-to-br from-[#381a0d] to-[#120804] border border-st-gold/40 shadow-xl rotate-[-35deg] flex items-center justify-center">
            <div class="w-[1px] h-8 bg-[#0e0603]"></div>
        </div>
    </div>
    <div class="absolute bottom-28 left-6 pointer-events-none select-none z-10 anim-float hidden lg:block opacity-75">
        <i class="fa-solid fa-leaf text-emerald-500 text-2xl rotate-45 filter drop-shadow-[0_4px_12px_rgba(46,125,50,0.5)]"></i>
    </div>
    <div class="absolute top-1/3 left-4 pointer-events-none select-none z-10 anim-float-delayed hidden lg:block">
        <div class="w-6 h-8 rounded-full bg-gradient-to-br from-[#4a2412] to-[#170e0b] border border-st-gold/30 shadow-md rotate-[-20deg] flex items-center justify-center">
            <div class="w-[1px] h-6 bg-[#170e0b]"></div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gsap-reveal">
            <div>
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-seedling text-st-gold text-2xl"></i>
                    <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#fff0d8] tracking-tight">
                        OUR SIGNATURE DRINKS
                    </h2>
                </div>
            </div>
            <p class="text-[#fff0d8]/75 text-sm sm:text-base max-w-md font-light mt-4 md:mt-0 leading-relaxed">
                Slow cold-steeped espresso, velvety house-spun creams, and botanical infusions. Handcrafted one cup at a time.
            </p>
        </div>

        <!-- 6 Signature Drinks Grid (2 Rows of 3 Columns - Matches Reference Image Exactly) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 gsap-stagger-parent">
            
            @php
            $displayDrinks = [
                [
                    'id' => 1,
                    'name' => 'Caramel Cloud',
                    'time' => '3 MINS',
                    'rating' => '4.9',
                    'tag' => 'SIGNATURE CLOUD DRINKS',
                    'desc' => 'A chilled caramel coffee with a velvety golden finish, topped with whipped cream.',
                    'price' => '6.50',
                    'effective_price' => 6.50,
                    'img' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=85'
                ],
                [
                    'id' => 2,
                    'name' => 'Iced Vanilla',
                    'time' => '3 MINS',
                    'rating' => '4.9',
                    'tag' => 'SIGNATURE CLOUD DRINKS',
                    'desc' => 'A smooth blend of cold brew and vanilla, finished with a silky touch.',
                    'price' => '5.50',
                    'effective_price' => 5.50,
                    'img' => 'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=800&q=85'
                ],
                [
                    'id' => 3,
                    'name' => 'Strawberry Cloud',
                    'time' => '4 MINS',
                    'rating' => '4.9',
                    'tag' => 'SIGNATURE CLOUD DRINKS',
                    'desc' => 'A refreshing strawberry-infused delight with a creamy finish.',
                    'price' => '6.80',
                    'effective_price' => 6.80,
                    'img' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=800&q=85'
                ],
                [
                    'id' => 4,
                    'name' => 'Matcha Cream',
                    'time' => '4 MINS',
                    'rating' => '4.8',
                    'tag' => 'SIGNATURE CLOUD DRINKS',
                    'desc' => 'Premium matcha blended with smooth cream.',
                    'price' => '6.20',
                    'effective_price' => 6.20,
                    'img' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=85'
                ],
                [
                    'id' => 5,
                    'name' => 'Blueberry Ice',
                    'time' => '3 MINS',
                    'rating' => '4.9',
                    'tag' => 'SIGNATURE CLOUD DRINKS',
                    'desc' => 'A cool burst of blueberry in every sip.',
                    'price' => '6.90',
                    'effective_price' => 6.90,
                    'img' => 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=85'
                ],
                [
                    'id' => 6,
                    'name' => 'Mocha Supreme',
                    'time' => '5 MINS',
                    'rating' => '5.0',
                    'tag' => 'SIGNATURE CLOUD DRINKS',
                    'desc' => 'Bold espresso with rich chocolate.',
                    'price' => '6.40',
                    'effective_price' => 6.40,
                    'img' => 'https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?auto=format&fit=crop&w=800&q=85'
                ]
            ];
            @endphp

            @foreach($displayDrinks as $index => $item)
            <div class="card-interactive bg-gradient-to-b from-[#24120a]/90 via-[#180b06]/95 to-[#0e0603]/95 rounded-3xl p-5 border border-white/10 hover:border-st-gold/50 shadow-[0_15px_40px_rgba(0,0,0,0.7)] transition-all duration-300 flex flex-col justify-between group overflow-hidden">
                
                <div>
                    <!-- Product Image Container -->
                    <div class="w-full h-56 sm:h-64 rounded-2xl overflow-hidden relative mb-5 bg-[#0a0402] flex items-center justify-center">
                        <img src="{{ $item['img'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                        
                        <!-- Top-Left Prep Time Badge -->
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-black/75 backdrop-blur-md border border-white/10 text-[10px] font-bold text-[#fff0d8] uppercase tracking-wider">
                            {{ $item['time'] }}
                        </span>

                        <!-- Top-Right Star Rating Badge -->
                        <div class="absolute top-3 right-3 flex items-center gap-1 px-2.5 py-1 rounded-full bg-black/75 backdrop-blur-md text-[11px] text-amber-400 font-bold border border-white/10">
                            <i class="fa-solid fa-star text-[10px]"></i>
                            <span>{{ $item['rating'] }}</span>
                        </div>
                    </div>

                    <!-- Category & Title -->
                    <span class="text-[9px] font-bold tracking-[0.22em] uppercase text-st-caramel block mb-1">
                        {{ $item['tag'] }}
                    </span>
                    <h3 class="font-cinzel text-xl sm:text-2xl font-bold text-[#fff0d8] group-hover:text-st-gold transition-colors">
                        {{ $item['name'] }}
                    </h3>
                    <p class="text-xs text-[#fff0d8]/70 font-light mt-1.5 line-clamp-2 leading-relaxed">
                        {{ $item['desc'] }}
                    </p>
                </div>

                <!-- Footer: Price, Quantity Stepper & ADD Button (Matches Reference Screen Exactly) -->
                <div class="pt-5 mt-5 border-t border-white/10 flex items-center justify-between gap-2">
                    <!-- Price -->
                    <span class="font-cinzel text-xl sm:text-2xl font-bold text-st-gold">
                        ${{ $item['price'] }}
                    </span>

                    <!-- Quantity Stepper [ - 1 + ] -->
                    <div class="flex items-center rounded-full bg-black/60 border border-white/15 px-2 py-1 text-xs">
                        <button type="button" onclick="changeCardQty({{ $item['id'] }}, -1)" class="w-5 h-5 flex items-center justify-center text-[#fff0d8]/70 hover:text-white transition font-bold text-sm select-none">
                            –
                        </button>
                        <span id="card-qty-{{ $item['id'] }}" class="w-6 text-center font-bold text-[#fff0d8] text-xs">
                            1
                        </span>
                        <button type="button" onclick="changeCardQty({{ $item['id'] }}, 1)" class="w-5 h-5 flex items-center justify-center text-[#fff0d8]/70 hover:text-white transition font-bold text-sm select-none">
                            +
                        </button>
                    </div>

                    <!-- ADD Pill Button -->
                    <button type="button" onclick="addCardQtyToCart({{ $item['id'] }}, {{ $item['id'] }})" class="btn-shimmer bg-gradient-to-r from-st-caramel to-st-gold text-st-dark px-4 py-2 rounded-full text-xs font-black uppercase tracking-wider flex items-center gap-1.5 shadow-glow-gold hover:scale-105 active:scale-95 transition-all">
                        <i class="fa-solid fa-cart-shopping text-xs"></i>
                        <span>ADD</span>
                    </button>
                </div>

            </div>
            @endforeach

        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- SECTION 2: OUR PHILOSOPHY – WHERE SWEET MEETS BOLD                        -->
<!-- ========================================================================= -->
<section id="our-story" class="py-24 bg-[#140b08] relative overflow-hidden border-t border-white/5">
    
    <!-- Flowing Coffee Wave Background Accent in Bottom-Right -->
    <div class="absolute bottom-0 right-0 w-[500px] lg:w-[650px] h-[450px] pointer-events-none select-none z-0 opacity-80">
        <svg viewBox="0 0 650 450" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <path d="M0 450C150 420 300 350 420 250C540 150 600 50 650 0" stroke="url(#philoWaveGrad)" stroke-width="26" stroke-linecap="round" opacity="0.8" filter="url(#goldWaveGlow)"/>
            <defs>
                <linearGradient id="philoWaveGrad" x1="0" y1="450" x2="650" y2="0" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#452319" stop-opacity="0.1"/>
                    <stop offset="0.5" stop-color="#C47B43"/>
                    <stop offset="1" stop-color="#E9B66B"/>
                </linearGradient>
            </defs>
        </svg>
    </div>

    <!-- Floating Coffee Beans & Leaves Accents -->
    <div class="absolute top-16 left-12 pointer-events-none select-none z-10 anim-float hidden sm:block">
        <div class="w-7 h-9 rounded-full bg-gradient-to-br from-[#4a2412] to-[#170e0b] border border-st-gold/40 shadow-glow-gold rotate-12 flex items-center justify-center">
            <div class="w-[1px] h-7 bg-[#170e0b]"></div>
        </div>
    </div>
    <div class="absolute bottom-16 right-72 pointer-events-none select-none z-10 anim-float-delayed hidden md:block">
        <div class="w-6 h-8 rounded-full bg-gradient-to-br from-[#381a0d] to-[#120804] border border-st-gold/30 shadow-md rotate-[-45deg] flex items-center justify-center">
            <div class="w-[1px] h-6 bg-[#0e0603]"></div>
        </div>
    </div>
    <div class="absolute top-1/2 right-12 pointer-events-none select-none z-10 anim-float hidden lg:block opacity-75">
        <i class="fa-solid fa-leaf text-emerald-500 text-2xl rotate-[-30deg] filter drop-shadow-[0_4px_12px_rgba(46,125,50,0.5)]"></i>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            
            <!-- Left: Cafe Interior Photography with 100% Single-Origin Arabica Glass Badge -->
            <div class="lg:col-span-6 relative gsap-reveal-left">
                <div class="relative z-10 rounded-3xl overflow-hidden border border-st-gold/30 shadow-2xl card-interactive">
                    <!-- Warm-Lit Cafe Interior Image -->
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=1000&q=85" alt="CAFE Artisan Atmosphere" class="w-full h-[400px] sm:h-[460px] object-cover hover:scale-105 transition-transform duration-700">
                    
                    <!-- Glowing Dark Glass Badge (Matches Reference Screenshot Exactly) -->
                    <div class="absolute bottom-4 left-4 right-4 sm:right-auto sm:left-4 sm:max-w-xs bg-[#0e0705]/90 backdrop-blur-xl border border-st-gold/40 rounded-2xl p-4 sm:p-5 shadow-2xl">
                        <span class="font-cinzel text-2xl sm:text-3xl font-black text-st-gold block leading-none">100%</span>
                        <span class="text-xs uppercase tracking-widest text-[#fff0d8] font-bold block mt-1">
                            SINGLE-ORIGIN ARABICA
                        </span>
                        <p class="text-[11px] text-[#fff0d8]/70 mt-1 leading-snug">
                            Sourced from the world's finest coffee farms.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right: Editorial Philosophy Content (Exact Match to Reference Screen) -->
            <div class="lg:col-span-6 space-y-6 gsap-reveal-right">
                
                <span class="inline-flex items-center gap-2 text-st-gold font-syne text-xs font-bold uppercase tracking-[0.25em]">
                    <i class="fa-solid fa-seedling text-xs"></i>
                    OUR PHILOSOPHY
                </span>

                <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#fff0d8] tracking-tight leading-tight">
                    Where Sweet Meets Bold
                </h2>

                <p class="text-[#fff0d8]/85 text-sm sm:text-base font-light leading-relaxed">
                    At <strong class="text-st-gold font-bold">CAFÉ</strong>, coffee is never an afterthought. It is an exacting intersection of culinary craft, molecular aeration, and sensory indulgence.
                </p>

                <p class="text-[#fff0d8]/70 text-xs sm:text-sm font-light leading-relaxed">
                    Every batch begins with single-estate beans, roasted to a perfect balance of acidity and body. We steep, infuse and refine — for a smoother, richer, and more memorable cup.
                </p>

                <!-- 3 Feature Badges in a Row (Matches Reference Screenshot) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                    <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-white/5 border border-white/10 card-interactive">
                        <i class="fa-solid fa-seedling text-st-gold text-base shrink-0"></i>
                        <div>
                            <span class="text-xs font-bold text-[#fff0d8] block">Rich & Artisanal</span>
                            <span class="text-[10px] text-[#fff0d8]/60 block font-light">Farming</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-white/5 border border-white/10 card-interactive">
                        <i class="fa-solid fa-droplet text-st-gold text-base shrink-0"></i>
                        <div>
                            <span class="text-xs font-bold text-[#fff0d8] block">Slow Nitro</span>
                            <span class="text-[10px] text-[#fff0d8]/60 block font-light">Cold Steep</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-white/5 border border-white/10 card-interactive">
                        <i class="fa-solid fa-star text-st-gold text-base shrink-0"></i>
                        <div>
                            <span class="text-xs font-bold text-[#fff0d8] block">Premium</span>
                            <span class="text-[10px] text-[#fff0d8]/60 block font-light">Ingredients</span>
                        </div>
                    </div>
                </div>

                <!-- Call to Action Button -->
                <div class="pt-3">
                    <a href="{{ route('about') }}" class="btn-shimmer inline-flex items-center gap-2.5 px-7 py-3 rounded-full border border-st-gold/60 bg-gradient-to-r from-[#452319] to-[#603321] hover:from-st-caramel hover:to-st-gold text-[#fff0d8] text-xs font-bold uppercase tracking-widest shadow-glow-caramel hover:scale-105 transition-all">
                        <span>READ OUR FULL STORY</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>

            </div>

        </div>
    </div>

</section>

<!-- ========================================================================= -->
<!-- SECTION 3: THE MENU (INTERACTIVE CATEGORIES & FILTERABLE CARDS)          -->
<!-- ========================================================================= -->
<section id="the-menu" class="py-24 bg-[#0e0705] relative border-t border-white/5 overflow-hidden">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        
        <div class="text-center max-w-2xl mx-auto mb-12 gsap-reveal">
            <span class="inline-flex items-center gap-2 text-st-gold font-syne text-xs font-bold uppercase tracking-[0.25em] mb-2">
                <i class="fa-solid fa-seedling text-xs"></i>
                ATELIER CATALOG
            </span>
            <h2 class="font-cinzel text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#fff0d8] tracking-tight">
                Explore The Menu
            </h2>
            <p class="text-[#fff0d8]/75 text-sm sm:text-base font-light mt-3">
                From hand-pulled espressos shots to botanical infusions and artisan French pastries.
            </p>
        </div>

        <!-- Filterable Category Pills (Exact Order from Reference Screen) -->
        <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3 mb-14 gsap-reveal">
            <button onclick="filterCategory('all', this)" class="cat-pill active px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold transition">
                ALL ITEMS
            </button>
            <button onclick="filterCategory('signature-drinks', this)" class="cat-pill px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-white/5 hover:bg-white/10 text-st-cream/80 hover:text-st-gold border border-white/10 transition">
                SIGNATURE CLOUD DRINKS
            </button>
            <button onclick="filterCategory('hot-coffees', this)" class="cat-pill px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-white/5 hover:bg-white/10 text-st-cream/80 hover:text-st-gold border border-white/10 transition">
                ESPRESSO & HOT COFFEE
            </button>
            <button onclick="filterCategory('cold-coffee', this)" class="cat-pill px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-white/5 hover:bg-white/10 text-st-cream/80 hover:text-st-gold border border-white/10 transition">
                COLD BREW & ICED COFFEE
            </button>
            <button onclick="filterCategory('matcha', this)" class="cat-pill px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-white/5 hover:bg-white/10 text-st-cream/80 hover:text-st-gold border border-white/10 transition">
                CEREMONIAL MATCHA
            </button>
            <button onclick="filterCategory('desserts', this)" class="cat-pill px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-white/5 hover:bg-white/10 text-st-cream/80 hover:text-st-gold border border-white/10 transition">
                DESSERTS & PASTRIES
            </button>
        </div>

        <!-- Products Grid -->
        <div id="menuProductsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 gsap-stagger-parent">
            @foreach($featured as $item)
            <div class="product-item card-interactive group bg-st-dark/80 rounded-2xl p-5 border border-white/10 hover:border-st-gold/40 shadow-lg transition-all duration-300 flex flex-col justify-between" data-category="{{ $item->category->slug ?? '' }}">
                <div>
                    <div class="w-full h-48 rounded-xl overflow-hidden relative mb-4 bg-st-obsidian flex items-center justify-center">
                        <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @if($item->is_bestseller)
                        <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-st-caramel text-[10px] font-bold text-white uppercase tracking-wider">
                            Bestseller
                        </span>
                        @endif
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-st-caramel">
                        {{ $item->category->name ?? 'Coffee' }}
                    </span>
                    <h4 class="font-cinzel text-lg font-bold text-st-cream group-hover:text-st-gold transition-colors mt-1">
                        {{ $item->name }}
                    </h4>
                    <p class="text-xs text-st-cream/60 font-light mt-1 line-clamp-2">
                        {{ $item->short_description ?? $item->description }}
                    </p>
                </div>

                <div class="pt-4 mt-4 border-t border-white/10 flex items-center justify-between">
                    <span class="font-cinzel text-lg font-bold text-st-gold">
                        ${{ number_format($item->effective_price, 2) }}
                    </span>
                    <button onclick="addToCartAjax({{ $item->id }})" class="btn-magnetic bg-white/10 hover:bg-st-caramel text-st-cream hover:text-white px-3.5 py-1.5 rounded-full text-xs font-bold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        <span>Order</span>
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12 gsap-reveal">
            <a href="{{ route('menu') }}" class="btn-shimmer btn-magnetic inline-flex items-center gap-2 text-st-gold hover:text-white border border-st-gold/40 hover:border-st-gold px-8 py-3 rounded-full text-xs font-bold uppercase tracking-widest transition">
                <span>View Complete Menu &rarr;</span>
            </a>
        </div>

    </div>

</section>

<!-- ========================================================================= -->
<!-- SECTION 4: THE 3D COFFEE EXPERIENCE (INTERACTIVE STEP-BY-STEP)           -->
<!-- ========================================================================= -->
<section class="py-24 bg-st-dark relative overflow-hidden border-t border-white/5">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-16 gsap-reveal">
            <span class="text-st-gold font-syne text-xs font-bold uppercase tracking-[0.25em] block mb-2">
                Craftsmanship
            </span>
            <h2 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream tracking-tight">
                The Cafe Experience
            </h2>
            <p class="text-st-cream/70 text-sm sm:text-base font-light mt-3">
                How every cup transitions from green mountain bean to an award-winning glass of art.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 gsap-stagger-parent">
            
            <!-- Step 1 -->
            <div class="card-interactive p-6 rounded-3xl bg-white/5 border border-white/10 hover:border-st-gold/40 transition group">
                <span class="font-cinzel text-4xl font-extrabold text-st-caramel/40 group-hover:text-st-gold transition">01</span>
                <h3 class="font-cinzel text-xl font-bold text-st-cream mt-3">Single-Origin Roast</h3>
                <p class="text-xs text-st-cream/70 font-light mt-2 leading-relaxed">
                    Sourced at 2,000 meters above sea level and roasted slowly in micro-batches to unlock floral chocolate nuances.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="card-interactive p-6 rounded-3xl bg-white/5 border border-white/10 hover:border-st-gold/40 transition group">
                <span class="font-cinzel text-4xl font-extrabold text-st-caramel/40 group-hover:text-st-gold transition">02</span>
                <h3 class="font-cinzel text-xl font-bold text-st-cream mt-3">20hr Cold Steep</h3>
                <p class="text-xs text-st-cream/70 font-light mt-2 leading-relaxed">
                    Slowly immersed in triple-filtered glacier water for twenty hours, eliminating all harsh acidity.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="card-interactive p-6 rounded-3xl bg-white/5 border border-white/10 hover:border-st-gold/40 transition group">
                <span class="font-cinzel text-4xl font-extrabold text-st-caramel/40 group-hover:text-st-gold transition">03</span>
                <h3 class="font-cinzel text-xl font-bold text-st-cream mt-3">Golden Caramel Drizzle</h3>
                <p class="text-xs text-st-cream/70 font-light mt-2 leading-relaxed">
                    House-cooked amber cane caramel folded into the drink body for a decadent sweet-meets-bold profile.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="card-interactive p-6 rounded-3xl bg-white/5 border border-white/10 hover:border-st-gold/40 transition group">
                <span class="font-cinzel text-4xl font-extrabold text-st-caramel/40 group-hover:text-st-gold transition">04</span>
                <h3 class="font-cinzel text-xl font-bold text-st-cream mt-3">Nitrogen Cloud Foam</h3>
                <p class="text-xs text-st-cream/70 font-light mt-2 leading-relaxed">
                    Finished with whipped organic cloud cream, crystal salt flakes, and our signature green bamboo straw.
                </p>
            </div>

        </div>

    </div>

</section>

<!-- ========================================================================= -->
<!-- SECTION 5: SPECIAL OFFERS & PROMO CODES                                  -->
<!-- ========================================================================= -->
<section class="py-20 bg-st-obsidian relative border-t border-white/5">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-st-deep via-st-choco to-st-dark rounded-3xl p-8 sm:p-12 border border-st-gold/30 shadow-2xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-8 gsap-reveal-scale anim-glow-pulse">
            
            <div class="space-y-3 max-w-xl">
                <span class="px-3 py-1 rounded-full bg-st-gold/20 text-st-gold text-xs font-bold uppercase tracking-widest">
                    Limited Batch Tasting
                </span>
                <h3 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream">
                    Claim 20% Off Your First 3D Drink
                </h3>
                <p class="text-sm text-st-cream/80 font-light leading-relaxed">
                    Use code <strong class="text-st-gold font-bold">WELCOME20</strong> at checkout on any signature cloud drink. Freshly pulled and hand-delivered to your door.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <button onclick="copyPromoCode('WELCOME20')" class="btn-shimmer btn-magnetic px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-st-gold border border-st-gold/50 text-xs font-extrabold uppercase tracking-widest transition flex items-center gap-2">
                    <i class="fa-regular fa-copy"></i>
                    <span>Copy: WELCOME20</span>
                </button>
                <a href="{{ route('menu') }}" class="btn-shimmer btn-magnetic px-8 py-3 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark text-xs font-extrabold uppercase tracking-widest shadow-glow-gold hover:scale-105 transition">
                    Order Now
                </a>
            </div>

        </div>
    </div>

</section>

<!-- ========================================================================= -->
<!-- SECTION 6: CUSTOMER REVIEWS & SENSORY PRAISE                              -->
<!-- ========================================================================= -->
<section class="py-24 bg-st-dark relative border-t border-white/5">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-16 gsap-reveal">
            <span class="text-st-gold font-syne text-xs font-bold uppercase tracking-[0.25em] block mb-2">
                Connoisseur Reviews
            </span>
            <h2 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream tracking-tight">
                What Guests Are Saying
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 gsap-stagger-parent">
            
            <!-- Review 1 -->
            <div class="card-interactive bg-st-obsidian/80 p-8 rounded-3xl border border-white/10 space-y-4">
                <div class="flex text-st-gold text-sm gap-1">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-st-cream/80 text-sm font-light italic leading-relaxed">
                    "The Caramel Cloud is on another level. The caramel ribbons don't sink to the bottom like other cafes—it stays suspended in velvety cloud cream with zero bitter bite."
                </p>
                <div class="pt-2 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-st-caramel/30 border border-st-gold/40 flex items-center justify-center font-bold text-st-gold text-xs">
                        EM
                    </div>
                    <div>
                        <h4 class="font-bold text-xs text-st-cream">Elena Miller</h4>
                        <span class="text-[10px] text-st-cream/50">Verified Food Critic</span>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="card-interactive bg-st-obsidian/80 p-8 rounded-3xl border border-white/10 space-y-4">
                <div class="flex text-st-gold text-sm gap-1">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-st-cream/80 text-sm font-light italic leading-relaxed">
                    "The Matcha Cream and Strawberry Cloud are unmatched. The aesthetic is pure art, but the taste backing it up is legitimately world-class."
                </p>
                <div class="pt-2 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-st-caramel/30 border border-st-gold/40 flex items-center justify-center font-bold text-st-gold text-xs">
                        DV
                    </div>
                    <div>
                        <h4 class="font-bold text-xs text-st-cream">David Vance</h4>
                        <span class="text-[10px] text-st-cream/50">Daily Regular</span>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="card-interactive bg-st-obsidian/80 p-8 rounded-3xl border border-white/10 space-y-4">
                <div class="flex text-st-gold text-sm gap-1">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                </div>
                <p class="text-st-cream/80 text-sm font-light italic leading-relaxed">
                    "Ordering online is fast and seamless. The drinks arrive chilled with the cloud cream still suspended perfectly. Cafe is our studio's official go-to."
                </p>
                <div class="pt-2 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-st-caramel/30 border border-st-gold/40 flex items-center justify-center font-bold text-st-gold text-xs">
                        AL
                    </div>
                    <div>
                        <h4 class="font-bold text-xs text-st-cream">Aria Lauren</h4>
                        <span class="text-[10px] text-st-cream/50">Creative Director</span>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- ========================================================================= -->
<!-- SECTION 7: LOCATION & FLAGSHIP ATELIER                                    -->
<!-- ========================================================================= -->
<section id="location" class="py-24 bg-st-obsidian relative border-t border-white/5">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <div class="lg:col-span-5 space-y-6 gsap-reveal-left">
                <span class="text-st-gold font-syne text-xs font-bold uppercase tracking-[0.25em] block">
                    Flagship Atelier
                </span>
                <h2 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream tracking-tight">
                    Visit Our Roastery
                </h2>
                <p class="text-st-cream/70 text-sm font-light leading-relaxed">
                    Experience our 3D coffee bar in person. Smell the fresh roasts, watch the nitrogen clouds being infused, and unwind in our dark velvet espresso lounge.
                </p>

                <div class="space-y-3 text-sm text-st-cream/80 pt-2">
                    <p><i class="fa-solid fa-location-dot text-st-gold mr-3"></i>{{ $globalSettings['address'] ?? '104 Roosevelt Blvd, Espresso Arts District, NY 10012' }}</p>
                    <p><i class="fa-solid fa-clock text-st-gold mr-3"></i>Mon – Sun: 7:00 AM – 11:30 PM</p>
                    <p><i class="fa-solid fa-phone text-st-gold mr-3"></i>{{ $globalSettings['contact_phone'] ?? '+1 (555) 747-8436' }}</p>
                </div>

                <div class="pt-4 flex items-center gap-4">
                    <a href="{{ route('reservation.index') }}" class="btn-shimmer btn-magnetic px-6 py-3 rounded-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs uppercase tracking-widest shadow-glow-gold hover:scale-105 transition">
                        Book a Table
                    </a>
                    <a href="{{ route('contact') }}" class="btn-magnetic px-6 py-3 rounded-full bg-white/5 hover:bg-white/10 text-st-cream text-xs font-bold uppercase tracking-widest border border-white/10 transition">
                        Contact Us
                    </a>
                </div>
            </div>

            <!-- Map View -->
            <div class="lg:col-span-7 rounded-3xl overflow-hidden border border-white/10 shadow-2xl h-[380px] bg-st-dark gsap-reveal-right card-interactive">
                <iframe src="{{ $globalSettings['google_maps_embed'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.25436351647!2d-74.1197637307044!3d40.69766374934789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY!5e0!3m2!1sen!2sus!4v1689000000000!5m2!1sen!2sus' }}" 
                        width="100%" 
                        height="100%" 
                        style="border:0; filter: invert(90%) hue-rotate(180deg) brightness(85%) contrast(90%);" 
                        allowfullscreen="" 
                        loading="lazy">
                </iframe>
            </div>

        </div>
    </div>

</section>

@endsection

@push('scripts')
<script>
    /* ========================================================================= */
    /* DRINK DATA CONFIGURATION (6 HERO DRINKS WITH 3D WEBGL COLOR PROFILES)    */
    /* ========================================================================= */
    const DRINKS = [
        {
            id: 1,
            num: "01",
            category: "01 — ICED CARAMEL COFFEE",
            title: "Caramel Cloud",
            subtitle: "SWEET MEETS BOLD.",
            description: "Rich espresso, golden caramel and silky cream in every indulgent sip.",
            price: "FROM $6.50",
            effectivePrice: 6.50,
            bgWord: "CARAMEL",
            ingredients: ["ESPRESSO", "GOLDEN CARAMEL", "SILKY CREAM"],
            // 3D WebGL Colors
            liquidColor: 0x7c3f1a,     // Rich layered iced caramel coffee
            swirlColor: 0x4a220c,      // Deep espresso syrup
            creamColor: 0xfffaee,      // Soft whipped artisan cream
            drizzleColor: 0xd67623,    // Glossy amber caramel drizzle
            glowColor: "rgba(196, 123, 67, 0.35)",
            fallbackImg: "https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=85"
        },
        {
            id: 2,
            num: "02",
            category: "02 — ARTISAN ICED COFFEE",
            title: "Iced Vanilla",
            subtitle: "SILKY MEETS SUBTLE.",
            description: "Madagascar bourbon vanilla infused with cold extracted espresso and cloud foam.",
            price: "FROM $5.50",
            effectivePrice: 5.50,
            bgWord: "VANILLA",
            ingredients: ["BOURBON VANILLA", "COLD EXTRACT", "VELVET FOAM"],
            liquidColor: 0xad7649,     // Creamy vanilla cold brew
            swirlColor: 0x6e4324,
            creamColor: 0xfffaf0,
            drizzleColor: 0xbf814f,
            glowColor: "rgba(232, 195, 158, 0.35)",
            fallbackImg: "https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=800&q=85"
        },
        {
            id: 3,
            num: "03",
            category: "03 — SPECIALTY INFUSION",
            title: "Strawberry Cloud",
            subtitle: "BERRY MEETS VELVET.",
            description: "Organic wild strawberry puree swirled into creamy whole milk topped with espresso mist.",
            price: "FROM $6.80",
            effectivePrice: 6.80,
            bgWord: "BERRY",
            ingredients: ["WILD STRAWBERRY", "ORGANIC CREAM", "ESPRESSO MIST"],
            liquidColor: 0xc24a5e,     // Ruby wild strawberry pink
            swirlColor: 0x8a2737,
            creamColor: 0xfff2f5,
            drizzleColor: 0xd42a3e,
            glowColor: "rgba(226, 125, 140, 0.35)",
            fallbackImg: "https://images.unsplash.com/photo-1553787499-6f9133860278?auto=format&fit=crop&w=800&q=85"
        },
        {
            id: 4,
            num: "04",
            category: "04 — CEREMONIAL CLOUD",
            title: "Matcha Cream",
            subtitle: "EARTH MEETS SWEET.",
            description: "Stone-ground Uji ceremonial matcha crowned with sweetened heavy cream foam.",
            price: "FROM $6.20",
            effectivePrice: 6.20,
            bgWord: "MATCHA",
            ingredients: ["UJI MATCHA", "ORGANIC OAT MILK", "CREAM FOAM"],
            liquidColor: 0x4c7539,     // Deep Japanese Uji jade matcha
            swirlColor: 0x2e4a20,
            creamColor: 0xf3fbf0,
            drizzleColor: 0x6e9657,
            glowColor: "rgba(125, 162, 104, 0.35)",
            fallbackImg: "https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=800&q=85"
        },
        {
            id: 5,
            num: "05",
            category: "05 — ICED BERRY COFFEE",
            title: "Blueberry Ice",
            subtitle: "FROST MEETS INDULGENCE.",
            description: "Slow-steeped dark roast over crushed blueberry reduction and crystal clear glacier ice.",
            price: "FROM $6.90",
            effectivePrice: 6.90,
            bgWord: "GLACIER",
            ingredients: ["GLACIER ICE", "BLUEBERRY REDUCTION", "DARK ROAST"],
            liquidColor: 0x3d3d75,     // Frosty indigo blueberry
            swirlColor: 0x25254a,
            creamColor: 0xf4f4fc,
            drizzleColor: 0x6565a0,
            glowColor: "rgba(111, 111, 168, 0.35)",
            fallbackImg: "https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=800&q=85"
        },
        {
            id: 6,
            num: "06",
            category: "06 — CHOCOLATE ESPRESSO",
            title: "Mocha Supreme",
            subtitle: "DARK MEETS DECADENT.",
            description: "Belgian 70% dark chocolate ganache, double ristretto shots and chocolate flake dust.",
            price: "FROM $6.40",
            effectivePrice: 6.40,
            bgWord: "CHOCOLAT",
            ingredients: ["BELGIAN GANACHE", "DOUBLE RISTRETTO", "CACAO DUST"],
            liquidColor: 0x2e140d,     // Decadent dark Belgian mocha
            swirlColor: 0x180905,
            creamColor: 0xfff7ee,
            drizzleColor: 0x542918,
            glowColor: "rgba(96, 51, 33, 0.35)",
            fallbackImg: "https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?auto=format&fit=crop&w=800&q=85"
        }
    ];

    let currentDrinkIndex = 0;

    /* ========================================================================= */
    /* THREE.JS REALISTIC 3D COFFEE ENGINE (ICED GLASS, BEANS, CARAMEL & ICE)   */
    /* ========================================================================= */
    let scene, camera, renderer, cupGroup, liquidMesh, creamGroup, drizzleMesh, strawMesh, glassMesh;
    let floatingBeans = [];
    let floatingCaramelCubes = [];
    let floatingIceCubes = [];
    let floatingLeaves = [];
    let particlesMesh;
    let targetRotationX = 0, targetRotationY = 0;
    let mouseX = 0, mouseY = 0;

    // Manual Interaction & Physics States
    let autoRotate = true;
    let isDragging = false;
    let previousPointerPosition = { x: 0, y: 0 };
    let velocity = { x: 0, y: 0 };
    let dragDist = 0;
    function getResponsiveCameraZ() {
        if (window.innerWidth < 640) return 17.2;
        if (window.innerWidth < 1024) return 16.0;
        return 14.8;
    }
    let defaultCameraZ = getResponsiveCameraZ();
    const minCameraZ = 7.5;
    const maxCameraZ = 22.0;
    let isCinematicPlaying = false;
    let raycaster = new THREE.Raycaster();
    let pointerVector = new THREE.Vector2();
    let hoveredMesh = null;
    let initialPinchDistance = null;

    function initThreeScene() {
        const container = document.getElementById('canvas-container');
        const canvas = document.getElementById('webgl-canvas');
        if (!container || !canvas) return;

        const width = container.clientWidth || 600;
        const height = container.clientHeight || 700;

        // 1. Scene
        scene = new THREE.Scene();

        // 2. Camera (Properly Framed - Generous Vertical Breathing Room)
        defaultCameraZ = getResponsiveCameraZ();
        camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 100);
        camera.position.set(0, 0.25, defaultCameraZ);

        // 3. Renderer with High-Performance Settings
        try {
            renderer = new THREE.WebGLRenderer({
                canvas: canvas,
                alpha: true,
                antialias: true,
                powerPreference: 'high-performance'
            });
            renderer.setSize(width, height);
            renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        } catch (e) {
            console.warn('WebGL init fallback triggered', e);
            document.getElementById('fallback-render').style.opacity = '1';
            return;
        }

        // 4. Lighting Setup (Soft Balanced Atelier Lights - No Harsh Washout)
        const ambientLight = new THREE.AmbientLight(0xfff0d8, 0.95);
        scene.add(ambientLight);

        const keyLight = new THREE.DirectionalLight(0xfff0dc, 1.25);
        keyLight.position.set(7, 10, 8);
        keyLight.castShadow = true;
        scene.add(keyLight);

        const rimLight = new THREE.DirectionalLight(0xffffff, 0.85);
        rimLight.position.set(-7, 6, -5);
        scene.add(rimLight);

        const softCaramelPoint = new THREE.PointLight(0xc47b43, 0.95, 14);
        softCaramelPoint.position.set(3.5, 0.8, 4.0);
        scene.add(softCaramelPoint);

        const bottomWarmFill = new THREE.PointLight(0x603321, 0.75, 10);
        bottomWarmFill.position.set(-2.5, -2.5, 3.0);
        scene.add(bottomWarmFill);

        // 5. Main 3D Coffee Cup Group (Scaled & Positioned for Full Viewport Fit)
        cupGroup = new THREE.Group();
        const isMobile = window.innerWidth < 640;
        cupGroup.position.set(0, isMobile ? 0.12 : -0.65, 0);
        cupGroup.scale.set(0.88, 0.88, 0.88);
        scene.add(cupGroup);

        // --- Transparent Outer Glass Material ---
        const glassMaterial = new THREE.MeshPhysicalMaterial({
            color: 0xffffff,
            transparent: true,
            opacity: 0.32,
            roughness: 0.08,
            metalness: 0.1,
            transmission: 0.88,
            ior: 1.45,
            reflectivity: 0.8,
            clearcoat: 1.0,
            clearcoatRoughness: 0.05
        });

        // Outer Glass Cylinder
        const glassGeo = new THREE.CylinderGeometry(2.3, 1.7, 6.2, 36, 1, true);
        glassMesh = new THREE.Mesh(glassGeo, glassMaterial);
        glassMesh.userData = { type: 'cup' };
        cupGroup.add(glassMesh);

        // Glass Rim Torus
        const rimGeo = new THREE.TorusGeometry(2.3, 0.06, 16, 36);
        rimGeo.rotateX(Math.PI / 2);
        rimGeo.translate(0, 3.1, 0);
        const rimMesh = new THREE.Mesh(rimGeo, glassMaterial);
        rimMesh.userData = { type: 'cup' };
        cupGroup.add(rimMesh);

        // Glass Base
        const baseGeo = new THREE.CylinderGeometry(1.7, 1.6, 0.35, 36);
        baseGeo.translate(0, -3.0, 0);
        const baseMesh = new THREE.Mesh(baseGeo, glassMaterial);
        baseMesh.userData = { type: 'cup' };
        cupGroup.add(baseMesh);

        // --- Layer 1: Dark Roasted Espresso Base Layer ---
        const espressoGeo = new THREE.CylinderGeometry(1.95, 1.62, 2.2, 36);
        espressoGeo.translate(0, -1.85, 0);
        const espressoMat = new THREE.MeshStandardMaterial({
            color: 0x240f06,
            roughness: 0.35,
            metalness: 0.08
        });
        const espressoMesh = new THREE.Mesh(espressoGeo, espressoMat);
        espressoMesh.userData = { type: 'cup' };
        cupGroup.add(espressoMesh);

        // --- Layer 2: Main Dynamic Swirling Liquid ---
        const liquidGeo = new THREE.CylinderGeometry(2.2, 1.95, 3.4, 36);
        liquidGeo.translate(0, 0.7, 0);
        const liquidMaterial = new THREE.MeshPhysicalMaterial({
            color: DRINKS[0].liquidColor,
            roughness: 0.24,
            metalness: 0.08,
            clearcoat: 0.7,
            clearcoatRoughness: 0.1
        });
        liquidMesh = new THREE.Mesh(liquidGeo, liquidMaterial);
        liquidMesh.userData = { type: 'cup' };
        cupGroup.add(liquidMesh);

        // --- Whipped Cream Cloud Mesh ---
        creamGroup = new THREE.Group();
        creamGroup.position.set(0, 2.2, 0);
        creamGroup.userData = { type: 'cream' };
        cupGroup.add(creamGroup);

        const creamMaterial = new THREE.MeshStandardMaterial({
            color: DRINKS[0].creamColor,
            roughness: 0.62,
            metalness: 0.02
        });

        // Layered sculpted cream cloud puffs
        for (let i = 0; i < 9; i++) {
            const angle = (i / 9) * Math.PI * 2;
            const r = 1.35;
            const puffGeo = new THREE.SphereGeometry(0.75, 20, 20);
            puffGeo.scale(1.0, 0.75, 1.0);
            const puff = new THREE.Mesh(puffGeo, creamMaterial);
            puff.position.set(Math.cos(angle) * r, 0.4 + Math.sin(angle * 3) * 0.1, Math.sin(angle) * r);
            puff.userData = { type: 'cream' };
            creamGroup.add(puff);
        }
        // Center Crown Puff
        const centerPuffGeo = new THREE.ConeGeometry(1.2, 1.3, 20);
        centerPuffGeo.translate(0, 0.9, 0);
        const centerPuff = new THREE.Mesh(centerPuffGeo, creamMaterial);
        centerPuff.userData = { type: 'cream' };
        creamGroup.add(centerPuff);

        // --- Flowing Caramel Drizzle Mesh ---
        const drizzleMaterial = new THREE.MeshStandardMaterial({
            color: DRINKS[0].drizzleColor,
            roughness: 0.18,
            metalness: 0.25
        });
        const drizzleGeo = new THREE.TorusKnotGeometry(1.1, 0.11, 64, 16, 2, 5);
        drizzleGeo.rotateX(Math.PI / 2);
        drizzleGeo.translate(0, 0.6, 0);
        drizzleMesh = new THREE.Mesh(drizzleGeo, drizzleMaterial);
        drizzleMesh.userData = { type: 'cream' };
        creamGroup.add(drizzleMesh);

        // --- Signature Green Bamboo Straw (Scaled & Angle Fitted Inside Viewport) ---
        const strawGeo = new THREE.CylinderGeometry(0.11, 0.11, 7.8, 16);
        strawGeo.translate(0, 3.0, 0);
        strawGeo.rotateZ(-0.18);
        strawGeo.rotateX(0.08);
        const strawMaterial = new THREE.MeshStandardMaterial({
            color: 0x1e5631,  // Deep emerald bamboo green
            roughness: 0.3,
            metalness: 0.15
        });
        strawMesh = new THREE.Mesh(strawGeo, strawMaterial);
        strawMesh.position.set(0.5, 0, -0.2);
        strawMesh.userData = { type: 'straw' };
        cupGroup.add(strawMesh);

        // --- CAFE Circular Emerald Emblem on the Glass (Exact Match to Laptop Photo) ---
        const logoCanvas = document.createElement('canvas');
        logoCanvas.width = 512;
        logoCanvas.height = 512;
        const ctx = logoCanvas.getContext('2d');
        ctx.clearRect(0, 0, 512, 512);

        // Circular Dark Forest Green Emblem Background
        ctx.beginPath();
        ctx.arc(256, 256, 230, 0, Math.PI * 2);
        ctx.fillStyle = "#123d26";
        ctx.fill();

        // Outer Golden Ring
        ctx.lineWidth = 10;
        ctx.strokeStyle = "#e9b66b";
        ctx.stroke();

        // Inner Delicate Concentric Ring
        ctx.beginPath();
        ctx.arc(256, 256, 206, 0, Math.PI * 2);
        ctx.lineWidth = 3;
        ctx.strokeStyle = "rgba(255, 240, 216, 0.45)";
        ctx.stroke();

        // Twin Leaf Icon at Top
        ctx.fillStyle = "#e9b66b";
        ctx.beginPath();
        ctx.ellipse(242, 145, 14, 26, -0.4, 0, Math.PI * 2);
        ctx.fill();
        ctx.beginPath();
        ctx.ellipse(270, 145, 14, 26, 0.4, 0, Math.PI * 2);
        ctx.fill();

        // Text: CAFÉ
        ctx.fillStyle = "#fff0d8";
        ctx.font = "bold 68px Cinzel, serif";
        ctx.textAlign = "center";
        ctx.letterSpacing = "6px";
        ctx.fillText("CAFÉ", 256, 265);

        // Accent Line & Subtitle
        ctx.strokeStyle = "#e9b66b";
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.moveTo(170, 305);
        ctx.lineTo(342, 305);
        ctx.stroke();

        ctx.font = "bold 20px 'Plus Jakarta Sans', sans-serif";
        ctx.fillStyle = "rgba(255, 240, 216, 0.85)";
        ctx.letterSpacing = "5px";
        ctx.fillText("ATELIER", 256, 350);

        const logoTex = new THREE.CanvasTexture(logoCanvas);
        const logoGeo = new THREE.CircleGeometry(1.08, 36);
        const logoMat = new THREE.MeshBasicMaterial({
            map: logoTex,
            transparent: true,
            opacity: 0.95
        });
        const logoMesh = new THREE.Mesh(logoGeo, logoMat);
        logoMesh.position.set(0, -0.15, 2.32);
        logoMesh.userData = { type: 'cup' };
        cupGroup.add(logoMesh);

        // --- Dynamic 3D Flowing Caramel Splash Wave (Exact Match to Laptop Photo) ---
        const splashCurve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(-1.8, -2.6, -0.6),
            new THREE.Vector3(-2.4, -0.8, 0.6),
            new THREE.Vector3(-1.4, 1.2, 1.6),
            new THREE.Vector3(0.4, 2.4, 1.8),
            new THREE.Vector3(2.2, 2.9, 0.8),
            new THREE.Vector3(2.6, 1.4, -0.4),
            new THREE.Vector3(1.8, -0.4, -1.0)
        ]);
        const splashGeo = new THREE.TubeGeometry(splashCurve, 64, 0.18, 12, false);
        const splashMat = new THREE.MeshPhysicalMaterial({
            color: 0xc47b43,
            roughness: 0.12,
            metalness: 0.25,
            clearcoat: 0.95,
            clearcoatRoughness: 0.08,
            transmission: 0.25,
            transparent: true,
            opacity: 0.92
        });
        const splashMesh = new THREE.Mesh(splashGeo, splashMat);
        splashMesh.userData = { type: 'caramel' };
        cupGroup.add(splashMesh);

        // 5.4 Circular Dark Wooden Roastery Pedestal (Exact Match to Atelier Reference Screen)
        const pedestalGeo = new THREE.CylinderGeometry(4.2, 4.4, 0.65, 48);
        const pedestalMat = new THREE.MeshStandardMaterial({
            color: 0x24140b,     // Deep dark roastery wood
            roughness: 0.38,
            metalness: 0.15
        });
        const pedestalMesh = new THREE.Mesh(pedestalGeo, pedestalMat);
        pedestalMesh.position.set(0, -3.42, 0);
        pedestalMesh.receiveShadow = true;
        pedestalMesh.userData = { type: 'pedestal' };
        cupGroup.add(pedestalMesh);

        // Pedestal Golden Bevel Accent Ring
        const pedestalRimGeo = new THREE.TorusGeometry(4.24, 0.05, 16, 48);
        pedestalRimGeo.rotateX(Math.PI / 2);
        pedestalRimGeo.translate(0, -3.10, 0);
        const pedestalRimMat = new THREE.MeshStandardMaterial({
            color: 0xe9b66b,
            roughness: 0.25,
            metalness: 0.6
        });
        const pedestalRimMesh = new THREE.Mesh(pedestalRimGeo, pedestalRimMat);
        cupGroup.add(pedestalRimMesh);

        // 5.5 Clustered Roasted Coffee Beans & Caramel on Wooden Pedestal Base
        createBaseBeanPile();

        // 6. Floating 3D Roasted Coffee Beans
        createFloatingBeans();

        // 7. Floating Caramel Cubes
        createFloatingCaramelCubes();

        // 8. Floating Crystal Ice Cubes
        createFloatingIceCubes();

        // 9. Floating Ambient Micro-Particles
        createParticles();

        // 10. Manual Interaction Event Listeners (Drag, Hover, Click, Zoom, Touch)
        setupManualInteractions(container, canvas);

        // 11. Start Render Loop
        animate();
    }

    // Helper: Clustered Pile of Roasted Coffee Beans & Caramel on Wooden Pedestal Base
    function createBaseBeanPile() {
        const beanMaterial = new THREE.MeshStandardMaterial({
            color: 0x2e140d,
            roughness: 0.28,
            metalness: 0.35
        });
        const caramelMat = new THREE.MeshStandardMaterial({
            color: 0xc47b43,
            roughness: 0.12,
            metalness: 0.3,
            transparent: true,
            opacity: 0.88
        });
        const pileGroup = new THREE.Group();
        pileGroup.position.set(0, -3.05, 0);

        // Clustered Whole Beans Resting on Platform
        for (let i = 0; i < 32; i++) {
            const angle = (i / 32) * Math.PI * 2 + (Math.random() - 0.5) * 0.4;
            const r = 1.45 + Math.random() * 2.2;
            const y = (Math.random() - 0.5) * 0.25;
            
            const bGeo = new THREE.SphereGeometry(0.32, 12, 12);
            bGeo.scale(1.0, 1.35, 0.6);
            const bean = new THREE.Mesh(bGeo, beanMaterial);
            bean.position.set(Math.cos(angle) * r, y, Math.sin(angle) * r);
            bean.rotation.set(Math.random() * Math.PI, Math.random() * Math.PI, Math.random() * Math.PI);
            bean.userData = { type: 'bean' };
            pileGroup.add(bean);
        }

        // Caramel Cubes Resting on Platform
        for (let j = 0; j < 4; j++) {
            const cSize = 0.38 + Math.random() * 0.15;
            const cGeo = new THREE.BoxGeometry(cSize, cSize, cSize);
            const cube = new THREE.Mesh(cGeo, caramelMat);
            const cAngle = (j / 4) * Math.PI * 2 + 0.3;
            const cR = 2.1 + Math.random() * 1.2;
            cube.position.set(Math.cos(cAngle) * cR, 0.15, Math.sin(cAngle) * cR);
            cube.rotation.set(0.1, Math.random() * Math.PI, 0.15);
            cube.userData = { type: 'caramel' };
            pileGroup.add(cube);
        }

        cupGroup.add(pileGroup);
    }

    // Helper: Create Realistic Floating 3D Coffee Beans
    function createFloatingBeans() {
        const beanMaterial = new THREE.MeshStandardMaterial({
            color: 0x3d1c12,     // Dark roast coffee
            roughness: 0.35,
            metalness: 0.25
        });

        for (let i = 0; i < 9; i++) {
            const beanGroup = new THREE.Group();
            
            // Coffee Bean Ellipsoid Body
            const beanBodyGeo = new THREE.SphereGeometry(0.38, 16, 16);
            beanBodyGeo.scale(1.0, 1.35, 0.65);
            const beanBody = new THREE.Mesh(beanBodyGeo, beanMaterial);
            beanBody.userData = { type: 'bean', parentGroup: beanGroup };
            beanGroup.add(beanBody);

            // Center Crease / Indent
            const creaseGeo = new THREE.TorusGeometry(0.36, 0.04, 8, 16, Math.PI * 0.9);
            creaseGeo.rotateZ(Math.PI / 2);
            creaseGeo.translate(0, 0, 0.24);
            const creaseMat = new THREE.MeshBasicMaterial({ color: 0x1b0a05 });
            const crease = new THREE.Mesh(creaseGeo, creaseMat);
            crease.userData = { type: 'bean', parentGroup: beanGroup };
            beanGroup.add(crease);

            // Orbit positioning around the cup
            const angle = (i / 9) * Math.PI * 2;
            const dist = 3.8 + Math.random() * 2.5;
            beanGroup.position.set(
                Math.cos(angle) * dist,
                (Math.random() - 0.5) * 6.5,
                (Math.random() - 0.5) * 4.5
            );
            beanGroup.rotation.set(Math.random() * Math.PI, Math.random() * Math.PI, Math.random() * Math.PI);

            // Dynamic float velocities
            beanGroup.userData = {
                type: 'bean',
                rotSpeedX: (Math.random() - 0.5) * 0.02,
                rotSpeedY: (Math.random() - 0.5) * 0.02,
                rotSpeedZ: (Math.random() - 0.5) * 0.02,
                floatSpeed: 0.8 + Math.random() * 0.8,
                initialY: beanGroup.position.y
            };

            scene.add(beanGroup);
            floatingBeans.push(beanGroup);
        }
    }

    // Helper: Floating Caramel Cubes
    function createFloatingCaramelCubes() {
        const caramelMat = new THREE.MeshStandardMaterial({
            color: 0xc47b43,
            roughness: 0.12,
            metalness: 0.3,
            transparent: true,
            opacity: 0.88
        });

        for (let i = 0; i < 6; i++) {
            const size = 0.35 + Math.random() * 0.2;
            const geo = new THREE.BoxGeometry(size, size, size);
            const cube = new THREE.Mesh(geo, caramelMat);
            
            const angle = (i / 6) * Math.PI * 2 + 0.4;
            const dist = 3.5 + Math.random() * 2.2;
            cube.position.set(
                Math.cos(angle) * dist,
                (Math.random() - 0.5) * 5.5,
                (Math.random() - 0.5) * 3.5
            );
            cube.rotation.set(Math.random(), Math.random(), Math.random());
            cube.userData = {
                type: 'caramel',
                rotSpeedX: 0.015,
                rotSpeedY: 0.012,
                floatSpeed: 1.2 + Math.random() * 0.5,
                initialY: cube.position.y
            };

            scene.add(cube);
            floatingCaramelCubes.push(cube);
        }
    }

    // Helper: Floating Crystal Ice Cubes
    function createFloatingIceCubes() {
        const iceMat = new THREE.MeshPhysicalMaterial({
            color: 0xf0f8ff,
            transparent: true,
            opacity: 0.6,
            roughness: 0.08,
            metalness: 0.1,
            transmission: 0.85
        });

        for (let i = 0; i < 5; i++) {
            const size = 0.5 + Math.random() * 0.25;
            const geo = new THREE.BoxGeometry(size, size, size);
            const ice = new THREE.Mesh(geo, iceMat);
            
            const angle = (i / 5) * Math.PI * 2 + 1.2;
            const dist = 3.2 + Math.random() * 2.5;
            ice.position.set(
                Math.cos(angle) * dist,
                (Math.random() - 0.5) * 5.0,
                (Math.random() - 0.5) * 3.0
            );
            ice.rotation.set(Math.random(), Math.random(), Math.random());
            ice.userData = {
                type: 'ice',
                rotSpeedX: 0.008,
                rotSpeedY: 0.01,
                floatSpeed: 0.9 + Math.random() * 0.4,
                initialY: ice.position.y
            };

            scene.add(ice);
            floatingIceCubes.push(ice);
        }
    }

    // Helper: Floating Green Coffee Leaves (Exact Match to Reference Screen)
    function createFloatingLeaves() {
        const leafGeo = new THREE.SphereGeometry(0.38, 12, 12);
        leafGeo.scale(1.35, 0.12, 0.65);
        const leafMat = new THREE.MeshStandardMaterial({
            color: 0x2e7d32,     // Fresh green coffee leaf
            roughness: 0.32,
            metalness: 0.1,
            side: THREE.DoubleSide
        });

        for (let i = 0; i < 6; i++) {
            const leaf = new THREE.Mesh(leafGeo, leafMat);
            const angle = (i / 6) * Math.PI * 2 + 0.35;
            const dist = 3.6 + Math.random() * 2.4;
            leaf.position.set(
                Math.cos(angle) * dist,
                (Math.random() - 0.5) * 5.8,
                (Math.random() - 0.5) * 4.0
            );
            leaf.rotation.set(Math.random() * Math.PI, Math.random() * Math.PI, Math.random() * Math.PI);
            leaf.userData = {
                type: 'leaf',
                rotSpeedX: 0.012 + Math.random() * 0.01,
                rotSpeedY: 0.014 + Math.random() * 0.01,
                floatSpeed: 0.8 + Math.random() * 0.5,
                initialY: leaf.position.y
            };
            scene.add(leaf);
            floatingLeaves.push(leaf);
        }
    }

    // Helper: Floating Micro-Particles
    function createParticles() {
        const particleCount = 65;
        const geo = new THREE.BufferGeometry();
        const positions = new Float32Array(particleCount * 3);

        for (let i = 0; i < particleCount * 3; i += 3) {
            positions[i] = (Math.random() - 0.5) * 16;
            positions[i + 1] = (Math.random() - 0.5) * 12;
            positions[i + 2] = (Math.random() - 0.5) * 8;
        }

        geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        const mat = new THREE.PointsMaterial({
            color: 0xe9b66b,
            size: 0.07,
            transparent: true,
            opacity: 0.6
        });

        particlesMesh = new THREE.Points(geo, mat);
        scene.add(particlesMesh);
    }

    /* ========================================================================= */
    /* USER-CONTROLLED MANUAL INTERACTIONS & PHYSICS CONTROLS                    */
    /* ========================================================================= */
    function setupManualInteractions(container, canvas) {
        container.style.cursor = 'grab';

        // Helper: Calculate Pointer Coordinates
        function getPointerPos(e) {
            if (e.touches && e.touches.length > 0) {
                return { x: e.touches[0].clientX, y: e.touches[0].clientY };
            }
            return { x: e.clientX, y: e.clientY };
        }

        // 1. Pointer Down (Mouse & Touch)
        function onPointerDown(e) {
            // Pinch-to-zoom multi-touch handling
            if (e.touches && e.touches.length === 2) {
                isDragging = false;
                const dx = e.touches[0].clientX - e.touches[1].clientX;
                const dy = e.touches[0].clientY - e.touches[1].clientY;
                initialPinchDistance = Math.hypot(dx, dy);
                return;
            }

            isDragging = true;
            dragDist = 0;
            velocity = { x: 0, y: 0 };
            const pos = getPointerPos(e);
            previousPointerPosition = { x: pos.x, y: pos.y };
            container.style.cursor = 'grabbing';
        }

        // 2. Pointer Move (Manual Rotation, Parallax & Raycast Hover)
        function onPointerMove(e) {
            // Touch pinch zoom
            if (e.touches && e.touches.length === 2 && initialPinchDistance) {
                const dx = e.touches[0].clientX - e.touches[1].clientX;
                const dy = e.touches[0].clientY - e.touches[1].clientY;
                const currentPinch = Math.hypot(dx, dy);
                const deltaPinch = (initialPinchDistance - currentPinch) * 0.04;
                initialPinchDistance = currentPinch;
                camera.position.z = THREE.MathUtils.clamp(camera.position.z + deltaPinch, minCameraZ, maxCameraZ);
                return;
            }

            const pos = getPointerPos(e);

            if (isDragging && cupGroup) {
                const deltaX = pos.x - previousPointerPosition.x;
                const deltaY = pos.y - previousPointerPosition.y;
                dragDist += Math.abs(deltaX) + Math.abs(deltaY);

                // Direct User-Controlled 3D Rotation with Silk-Smooth Sensitivity
                cupGroup.rotation.y += deltaX * 0.0075;
                cupGroup.rotation.x += deltaY * 0.0075;

                // Clamp X rotation to prevent inverted cup
                cupGroup.rotation.x = Math.max(-0.65, Math.min(0.65, cupGroup.rotation.x));

                // Record velocity for natural inertia release
                velocity = {
                    x: deltaX * 0.006,
                    y: deltaY * 0.006
                };

                previousPointerPosition = { x: pos.x, y: pos.y };
            } else if (!e.touches) {
                // Mouse Parallax Calculation
                mouseX = (e.clientX / window.innerWidth) * 2 - 1;
                mouseY = -(e.clientY / window.innerHeight) * 2 + 1;
                targetRotationY = mouseX * 0.35;
                targetRotationX = -mouseY * 0.20;

                // Interactive Raycasting Hover Detection
                handleRaycastHover(e, canvas, container);
            }
        }

        // 3. Pointer Up / Cancel (Release Inertia & Click Detection)
        function onPointerUp(e) {
            initialPinchDistance = null;
            if (isDragging) {
                isDragging = false;
                container.style.cursor = 'grab';

                // If user tapped without dragging, trigger object interaction
                if (dragDist < 6) {
                    handleRaycastClick(e, canvas);
                }
            }
        }

        // Attach Listeners with Passive Flags for Best Mobile Performance
        container.addEventListener('mousedown', onPointerDown);
        window.addEventListener('mousemove', onPointerMove);
        window.addEventListener('mouseup', onPointerUp);

        container.addEventListener('touchstart', onPointerDown, { passive: true });
        window.addEventListener('touchmove', onPointerMove, { passive: true });
        window.addEventListener('touchend', onPointerUp, { passive: true });

        // Smooth Mouse Wheel Zoom with Damping
        container.addEventListener('wheel', (e) => {
            e.preventDefault();
            const zoomDelta = e.deltaY * 0.012;
            const targetZ = THREE.MathUtils.clamp(camera.position.z + zoomDelta, minCameraZ, maxCameraZ);
            gsap.to(camera.position, {
                z: targetZ,
                duration: 0.35,
                ease: "power2.out"
            });
        }, { passive: false });

        // Resize Listener
        window.addEventListener('resize', onWindowResize);

        // Keyboard Controls: Arrow Navigation, Space to Play/Pause, 'R' to Reset View
        window.addEventListener('keydown', (e) => {
            const activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
            if (activeTag === 'input' || activeTag === 'textarea' || activeTag === 'select') return;

            if (e.key === 'ArrowLeft') {
                window.prevDrink();
            } else if (e.key === 'ArrowRight') {
                window.nextDrink();
            } else if (e.code === 'Space') {
                e.preventDefault();
                window.toggle3DAnimation();
            } else if (e.key === 'r' || e.key === 'R') {
                window.reset3DView();
            }
        });
    }

    // Raycast Coordinates Helper
    function getNormalizedCoords(e, canvas) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.clientX !== undefined ? e.clientX : (e.changedTouches && e.changedTouches[0] ? e.changedTouches[0].clientX : 0);
        const clientY = e.clientY !== undefined ? e.clientY : (e.changedTouches && e.changedTouches[0] ? e.changedTouches[0].clientY : 0);
        return {
            x: ((clientX - rect.left) / rect.width) * 2 - 1,
            y: -((clientY - rect.top) / rect.height) * 2 + 1
        };
    }

    // Interactive Hover Raycasting
    function handleRaycastHover(e, canvas, container) {
        if (!camera || !scene || isDragging) return;
        const coords = getNormalizedCoords(e, canvas);
        pointerVector.set(coords.x, coords.y);
        raycaster.setFromCamera(pointerVector, camera);

        const interactiveTargets = [];
        floatingBeans.forEach(b => interactiveTargets.push(...b.children));
        floatingCaramelCubes.forEach(c => interactiveTargets.push(c));
        floatingIceCubes.forEach(i => interactiveTargets.push(i));
        if (strawMesh) interactiveTargets.push(strawMesh);
        if (creamGroup) interactiveTargets.push(...creamGroup.children);
        if (glassMesh) interactiveTargets.push(glassMesh);

        const intersects = raycaster.intersectObjects(interactiveTargets, false);

        if (intersects.length > 0) {
            const hit = intersects[0].object;
            const hitType = hit.userData ? hit.userData.type : null;

            if (hitType === 'bean' || hitType === 'caramel' || hitType === 'ice' || hitType === 'straw' || hitType === 'cream') {
                container.style.cursor = 'pointer';

                // Subtle hover wobble on straw
                if (hitType === 'straw' && strawMesh && !gsap.isTweening(strawMesh.rotation)) {
                    gsap.to(strawMesh.rotation, {
                        z: -0.28,
                        duration: 0.25,
                        yoyo: true,
                        repeat: 1,
                        ease: "power1.inOut"
                    });
                }
            } else {
                container.style.cursor = 'grab';
            }
        } else {
            container.style.cursor = 'grab';
        }
    }

    // Raycasting Click Interaction: Beans, Caramel, Ice, Straw, Cup
    function handleRaycastClick(e, canvas) {
        if (!camera || !scene) return;
        const coords = getNormalizedCoords(e, canvas);
        pointerVector.set(coords.x, coords.y);
        raycaster.setFromCamera(pointerVector, camera);

        const interactiveTargets = [];
        floatingBeans.forEach(b => interactiveTargets.push(...b.children));
        floatingCaramelCubes.forEach(c => interactiveTargets.push(c));
        floatingIceCubes.forEach(i => interactiveTargets.push(i));
        if (strawMesh) interactiveTargets.push(strawMesh);
        if (creamGroup) interactiveTargets.push(...creamGroup.children);
        if (glassMesh) interactiveTargets.push(glassMesh);

        const intersects = raycaster.intersectObjects(interactiveTargets, false);

        if (intersects.length > 0) {
            const hit = intersects[0].object;
            const hitType = hit.userData ? hit.userData.type : 'cup';

            if (hitType === 'bean') {
                // Roasted Bean 3D Spin & Scale Pulse
                const targetBean = hit.userData.parentGroup || hit;
                gsap.to(targetBean.rotation, {
                    x: "+=" + (Math.PI * 2),
                    y: "+=" + (Math.PI * 2),
                    duration: 0.9,
                    ease: "back.out(2)"
                });
                gsap.to(targetBean.scale, {
                    x: 1.45,
                    y: 1.45,
                    z: 1.45,
                    duration: 0.2,
                    yoyo: true,
                    repeat: 1,
                    ease: "power2.out"
                });
                if (typeof showToast === 'function') {
                    showToast('✦ Fresh Roasted Arabica Bean Inspected', 'info');
                }
            } else if (hitType === 'caramel') {
                // Caramel Cube Bounce & Tumble
                gsap.to(hit.position, {
                    y: "+=1.2",
                    duration: 0.45,
                    ease: "power2.out",
                    yoyo: true,
                    repeat: 1
                });
                gsap.to(hit.rotation, {
                    x: "+=" + Math.PI,
                    z: "+=" + Math.PI,
                    duration: 0.8,
                    ease: "power2.out"
                });
                if (typeof showToast === 'function') {
                    showToast('✦ Golden Artisan Caramel Cube Bounced', 'info');
                }
            } else if (hitType === 'ice') {
                // Ice Cube Clink Wobble
                gsap.to(hit.rotation, {
                    x: "+=2.0",
                    y: "+=2.0",
                    duration: 0.55,
                    ease: "elastic.out(1, 0.4)"
                });
                if (typeof showToast === 'function') {
                    showToast('✦ Crystal Glacier Ice Clinked', 'info');
                }
            } else if (hitType === 'straw') {
                // Bamboo Straw Elastic Wobble
                gsap.to(strawMesh.rotation, {
                    z: strawMesh.rotation.z + 0.22,
                    duration: 0.18,
                    yoyo: true,
                    repeat: 3,
                    ease: "power2.inOut"
                });
                if (typeof showToast === 'function') {
                    showToast('✦ Emerald Bamboo Straw Adjusted', 'info');
                }
            } else {
                // Main Coffee Cup Sip Animation: subtle tilt and scale
                if (cupGroup) {
                    gsap.to(cupGroup.scale, {
                        x: 0.94,
                        y: 0.94,
                        z: 0.94,
                        duration: 0.24,
                        yoyo: true,
                        repeat: 1,
                        ease: "power2.out"
                    });
                    gsap.to(cupGroup.rotation, {
                        z: "+=0.08",
                        duration: 0.2,
                        yoyo: true,
                        repeat: 1,
                        ease: "power2.inOut"
                    });
                    if (typeof showToast === 'function') {
                        showToast(`✦ Savoring ${DRINKS[currentDrinkIndex].title}`, 'info');
                    }
                }
            }
        }
    }

    function onWindowResize() {
        const container = document.getElementById('canvas-container');
        if (!container || !renderer || !camera) return;
        const width = container.clientWidth;
        const height = container.clientHeight;
        camera.aspect = width / height;
        defaultCameraZ = getResponsiveCameraZ();
        const isMobile = window.innerWidth < 640;
        if (!isDragging && !isCinematicPlaying && cupGroup) {
            camera.position.z = defaultCameraZ;
            cupGroup.position.y = isMobile ? 0.12 : -0.65;
        }
        camera.updateProjectionMatrix();
        renderer.setSize(width, height);
    }

    // Render & Animation Loop with Inertia Physics Damping
    let clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const elapsedTime = clock.getElapsedTime();

        if (cupGroup) {
            if (!isDragging) {
                // Apply Silk Physics Inertia Damping when released
                cupGroup.rotation.y += velocity.x;
                cupGroup.rotation.x += velocity.y;
                velocity.x *= 0.93;
                velocity.y *= 0.93;

                // Clamp X rotation to prevent unnatural inversion
                cupGroup.rotation.x = Math.max(-0.65, Math.min(0.65, cupGroup.rotation.x));

                // Idle Rotation & Gentle Float Bobbing (when velocity has dissipated)
                if (autoRotate && !isCinematicPlaying && Math.abs(velocity.x) < 0.0004 && Math.abs(velocity.y) < 0.0004) {
                    const isMobile = window.innerWidth < 640;
                    const baseCupY = isMobile ? 0.12 : -0.65;
                    cupGroup.position.y = baseCupY + Math.sin(elapsedTime * 1.5) * 0.08;
                    cupGroup.rotation.y += 0.0028;
                    cupGroup.rotation.y += (targetRotationY - cupGroup.rotation.y) * 0.035;
                    cupGroup.rotation.x += (targetRotationX - cupGroup.rotation.x) * 0.035;
                }
            }
        }

        // Animate Floating Ambient Elements
        if (autoRotate) {
            floatingBeans.forEach(bean => {
                bean.rotation.x += bean.userData.rotSpeedX;
                bean.rotation.y += bean.userData.rotSpeedY;
                bean.rotation.z += bean.userData.rotSpeedZ;
                bean.position.y = bean.userData.initialY + Math.sin(elapsedTime * bean.userData.floatSpeed) * 0.25;
            });

            floatingCaramelCubes.forEach(cube => {
                cube.rotation.x += cube.userData.rotSpeedX;
                cube.rotation.y += cube.userData.rotSpeedY;
                cube.position.y = cube.userData.initialY + Math.sin(elapsedTime * cube.userData.floatSpeed) * 0.2;
            });

            floatingIceCubes.forEach(ice => {
                ice.rotation.x += ice.userData.rotSpeedX;
                ice.rotation.y += ice.userData.rotSpeedY;
                ice.position.y = ice.userData.initialY + Math.cos(elapsedTime * ice.userData.floatSpeed) * 0.18;
            });

            floatingLeaves.forEach(leaf => {
                leaf.rotation.x += leaf.userData.rotSpeedX;
                leaf.rotation.y += leaf.userData.rotSpeedY;
                leaf.position.y = leaf.userData.initialY + Math.sin(elapsedTime * leaf.userData.floatSpeed) * 0.22;
            });

            if (particlesMesh) {
                particlesMesh.rotation.y = elapsedTime * 0.02;
            }
        }

        if (renderer && scene && camera) {
            renderer.render(scene, camera);
        }
    }

    /* ========================================================================= */
    /* USER MANUAL CONTROLS: PLAY/PAUSE, 360 SPIN, CINEMATIC TOUR, ZOOM, RESET   */
    /* ========================================================================= */
    window.toggle3DAnimation = function() {
        autoRotate = !autoRotate;
        const icon = document.getElementById('ctrlPlayPauseIcon');
        if (icon) {
            if (autoRotate) {
                icon.classList.remove('fa-play');
                icon.classList.add('fa-pause');
            } else {
                icon.classList.remove('fa-pause');
                icon.classList.add('fa-play');
            }
        }
        if (typeof showToast === 'function') {
            showToast(autoRotate ? '✦ 3D Continuous Motion: Playing' : '✦ 3D Motion Paused', 'info');
        }
    };

    window.trigger3DSpin = function() {
        if (!cupGroup) return;
        velocity = { x: 0, y: 0 };
        gsap.to(cupGroup.rotation, {
            y: cupGroup.rotation.y + Math.PI * 2,
            duration: 1.5,
            ease: "power2.inOut"
        });
        if (typeof showToast === 'function') {
            showToast('✦ 360° Product Rotation Activated', 'info');
        }
    };

    window.triggerCinematicTour = function() {
        if (!camera || !cupGroup || isCinematicPlaying) return;
        isCinematicPlaying = true;
        const prevAuto = autoRotate;
        autoRotate = false;
        velocity = { x: 0, y: 0 };

        if (typeof showToast === 'function') {
            showToast('✦ Cinematic Coffee Presentation Playing...', 'info');
        }

        defaultCameraZ = getResponsiveCameraZ();
        const tl = gsap.timeline({
            onComplete: () => {
                isCinematicPlaying = false;
                autoRotate = prevAuto;
            }
        });

        // 1. Zoom in on Cream Cloud & Caramel Drizzle Swirl
        tl.to(camera.position, { x: 1.2, y: 2.4, z: 9.8, duration: 1.4, ease: "power2.inOut" })
          .to(cupGroup.rotation, { y: cupGroup.rotation.y + 1.2, x: 0.15, duration: 1.4, ease: "power2.inOut" }, "<")
          // 2. Sweep down to Espresso & Clustered Base Beans
          .to(camera.position, { x: -2.0, y: -1.6, z: 11.2, duration: 1.6, ease: "power2.inOut" })
          .to(cupGroup.rotation, { y: cupGroup.rotation.y + 2.8, x: -0.1, duration: 1.6, ease: "power2.inOut" }, "<")
          // 3. Return smoothly to initial framed perspective
          .to(camera.position, { x: 0, y: 0.25, z: defaultCameraZ, duration: 1.3, ease: "power2.out" })
          .to(cupGroup.position, { y: window.innerWidth < 640 ? 0.12 : -0.65, duration: 1.3, ease: "power2.out" }, "<")
          .to(cupGroup.rotation, { x: 0, duration: 1.3, ease: "power2.out" }, "<");
    };

    window.zoom3DCamera = function(delta) {
        if (!camera) return;
        const targetZ = THREE.MathUtils.clamp(camera.position.z + delta, minCameraZ, maxCameraZ);
        gsap.to(camera.position, {
            z: targetZ,
            duration: 0.5,
            ease: "power2.out"
        });
    };

    window.reset3DView = function() {
        if (!cupGroup || !camera) return;
        velocity = { x: 0, y: 0 };
        autoRotate = true;
        defaultCameraZ = getResponsiveCameraZ();
        const icon = document.getElementById('ctrlPlayPauseIcon');
        if (icon) {
            icon.classList.remove('fa-play');
            icon.classList.add('fa-pause');
        }

        const baseCupYReset = window.innerWidth < 640 ? 0.12 : -0.65;
        gsap.to(cupGroup.rotation, { x: 0, y: 0, z: 0, duration: 0.8, ease: "power2.out" });
        gsap.to(cupGroup.position, { x: 0, y: baseCupYReset, z: 0, duration: 0.8, ease: "power2.out" });
        gsap.to(cupGroup.scale, { x: 0.88, y: 0.88, z: 0.88, duration: 0.8, ease: "power2.out" });
        gsap.to(camera.position, { x: 0, y: 0.25, z: defaultCameraZ, duration: 0.8, ease: "power2.out" });

        // Reset floating elements to initial base Y
        floatingBeans.forEach(bean => {
            gsap.to(bean.position, { y: bean.userData.initialY, duration: 0.8, ease: "power2.out" });
            gsap.to(bean.scale, { x: 1, y: 1, z: 1, duration: 0.8 });
        });
        floatingCaramelCubes.forEach(cube => {
            gsap.to(cube.position, { y: cube.userData.initialY, duration: 0.8, ease: "power2.out" });
        });
        floatingIceCubes.forEach(ice => {
            gsap.to(ice.position, { y: ice.userData.initialY, duration: 0.8, ease: "power2.out" });
        });

        if (typeof showToast === 'function') {
            showToast('✦ 3D Camera & Model Reset', 'info');
        }
    };

    window.previewIn3D = function(index) {
        const heroSection = document.getElementById('hero-section');
        if (heroSection) {
            heroSection.scrollIntoView({ behavior: 'smooth' });
        }
        window.selectDrink(index);
    };

    window.cardQuantities = {};
    window.changeCardQty = function(id, delta) {
        if (!window.cardQuantities[id]) window.cardQuantities[id] = 1;
        window.cardQuantities[id] = Math.max(1, Math.min(20, window.cardQuantities[id] + delta));
        const el = document.getElementById('card-qty-' + id);
        if (el) el.textContent = window.cardQuantities[id];
    };
    window.addCardQtyToCart = function(productId, id) {
        const qty = window.cardQuantities[id] || 1;
        addToCartAjax(productId, qty);
    };

    /* ========================================================================= */
    /* DYNAMIC DRINK SWITCHING & GSAP CINEMATIC MORPHING                         */
    /* ========================================================================= */
    window.selectDrink = function(index) {
        if (index < 0 || index >= DRINKS.length) return;
        currentDrinkIndex = index;
        const drink = DRINKS[index];

        // 1. Update Carousel Thumbnails UI
        document.querySelectorAll('.drink-thumb').forEach((thumb, i) => {
            if (i === index) {
                thumb.classList.add('active');
                thumb.classList.remove('opacity-60');
                thumb.querySelector('.thumb-circle').classList.add('border-st-gold', 'shadow-glow-gold');
                thumb.querySelector('.thumb-circle').classList.remove('border-transparent');
            } else {
                thumb.classList.remove('active');
                thumb.classList.add('opacity-60');
                thumb.querySelector('.thumb-circle').classList.remove('border-st-gold', 'shadow-glow-gold');
                thumb.querySelector('.thumb-circle').classList.add('border-transparent');
            }
        });

        // 2. Update Counter & Progress Line (Matches Reference Screen)
        const counterEl = document.getElementById('carouselCounter');
        if (counterEl) counterEl.innerText = `${drink.num} / 06`;
        const progressEl = document.getElementById('sliderProgress');
        if (progressEl) progressEl.style.width = (((index + 1) / 6) * 100) + '%';

        // 3. Update Ambient Glow & Background Word
        const glowEl = document.getElementById('cupGlow');
        if (glowEl) glowEl.style.backgroundColor = drink.glowColor;

        const bgTextEl = document.getElementById('heroBgText');
        if (bgTextEl) {
            gsap.to(bgTextEl, {
                opacity: 0,
                duration: 0.25,
                onComplete: () => {
                    bgTextEl.innerText = drink.bgWord;
                    gsap.to(bgTextEl, { opacity: 0.25, duration: 0.4 });
                }
            });
        }

        // 4. Update Fallback Image
        const fallbackImg = document.getElementById('fallbackImg');
        if (fallbackImg) fallbackImg.src = drink.fallbackImg;

        // 5. GSAP Hero Text Reveal Animation
        gsap.to(['#heroCategory', '#heroTitle', '#heroSubtitle', '#heroDescription', '#heroPrice', '#heroIngredients'], {
            opacity: 0,
            y: -10,
            duration: 0.2,
            stagger: 0.03,
            onComplete: () => {
                document.getElementById('heroCategory').innerText = drink.category;
                document.getElementById('heroTitle').innerText = drink.title;
                document.getElementById('heroSubtitle').innerText = drink.subtitle;
                document.getElementById('heroDescription').innerText = drink.description;
                document.getElementById('heroPrice').innerText = drink.price;

                // Update Ingredient Pills
                const ingContainer = document.getElementById('heroIngredients');
                if (ingContainer) {
                    ingContainer.innerHTML = drink.ingredients.map((ing, idx) => `
                        <span class="px-3.5 py-1.5 rounded-full ${idx === 1 ? 'bg-st-caramel/20 border border-st-caramel/50 text-st-gold shadow-glow-caramel' : 'bg-white/5 border border-white/10 text-st-cream/90'} text-xs font-semibold tracking-wider uppercase">
                            ${ing}
                        </span>
                    `).join('');
                }

                gsap.to(['#heroCategory', '#heroTitle', '#heroSubtitle', '#heroDescription', '#heroPrice', '#heroIngredients'], {
                    opacity: 1,
                    y: 0,
                    duration: 0.35,
                    stagger: 0.04,
                    ease: "power2.out"
                });
            }
        });

        // 6. Three.js 3D WebGL Liquid & Topping Color Morphing
        if (liquidMesh && liquidMesh.material) {
            const targetColor = new THREE.Color(drink.liquidColor);
            gsap.to(liquidMesh.material.color, {
                r: targetColor.r,
                g: targetColor.g,
                b: targetColor.b,
                duration: 0.75,
                ease: "power2.inOut"
            });
        }

        if (drizzleMesh && drizzleMesh.material) {
            const targetDrizzle = new THREE.Color(drink.drizzleColor);
            gsap.to(drizzleMesh.material.color, {
                r: targetDrizzle.r,
                g: targetDrizzle.g,
                b: targetDrizzle.b,
                duration: 0.75,
                ease: "power2.inOut"
            });
        }

        // Impulsive 360-degree celebration spin & bounce scale
        if (cupGroup) {
            gsap.to(cupGroup.rotation, {
                y: cupGroup.rotation.y + Math.PI * 2,
                duration: 1.1,
                ease: "power2.inOut"
            });
            gsap.fromTo(cupGroup.scale, 
                { x: 0.83, y: 0.83, z: 0.83 },
                { x: 0.88, y: 0.88, z: 0.88, duration: 0.8, ease: "back.out(1.5)" }
            );
        }
    };

    window.prevDrink = function() {
        let prev = currentDrinkIndex - 1;
        if (prev < 0) prev = DRINKS.length - 1;
        window.selectDrink(prev);
    };

    window.nextDrink = function() {
        let next = currentDrinkIndex + 1;
        if (next >= DRINKS.length) next = 0;
        window.selectDrink(next);
    };

    // Quick Order Active Drink hook into existing Laravel Cart API
    window.orderActiveDrink = function() {
        const drink = DRINKS[currentDrinkIndex];
        // Product ID matches the seeded signature drinks (1 through 6)
        addToCartAjax(drink.id, 1, `Size: Large Cloud Cup | Custom: ${drink.title}`);
    };

    // Category Filter in Section 3
    window.filterCategory = function(slug, btn) {
        document.querySelectorAll('.cat-pill').forEach(b => {
            b.classList.remove('active', 'bg-gradient-to-r', 'from-st-caramel', 'to-st-gold', 'text-st-dark', 'shadow-glow-gold');
            b.classList.add('bg-white/5', 'text-st-cream/80');
        });
        btn.classList.add('active', 'bg-gradient-to-r', 'from-st-caramel', 'to-st-gold', 'text-st-dark', 'shadow-glow-gold');
        btn.classList.remove('bg-white/5', 'text-st-cream/80');

        const items = document.querySelectorAll('.product-item');
        items.forEach(item => {
            if (slug === 'all' || item.getAttribute('data-category') === slug) {
                gsap.to(item, { display: 'flex', opacity: 1, scale: 1, duration: 0.35 });
            } else {
                gsap.to(item, { display: 'none', opacity: 0, scale: 0.95, duration: 0.2 });
            }
        });
    };

    // Copy Promo Voucher
    window.copyPromoCode = function(code) {
        navigator.clipboard.writeText(code);
        showToast(`Promo code '${code}' copied to clipboard! Enjoy 20% off.`, 'success');
    };

    // 3D Tilt Card Effect for Signature Drinks
    document.addEventListener('DOMContentLoaded', () => {
        initThreeScene();

        // Hero GSAP Entrance Sequence Timeline
        if (typeof gsap !== 'undefined') {
            const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
            heroTl.from('#heroCategory', { opacity: 0, x: -30, duration: 0.7 })
                  .from('#heroTitle', { opacity: 0, y: 35, duration: 0.8 }, '-=0.4')
                  .from('#heroSubtitle', { opacity: 0, y: 20, duration: 0.6 }, '-=0.5')
                  .from('#heroDescription', { opacity: 0, y: 20, duration: 0.6 }, '-=0.4')
                  .from('#heroIngredients span', { opacity: 0, scale: 0.75, stagger: 0.08, duration: 0.45 }, '-=0.3')
                  .from('#heroPrice, #heroOrderBtn, #heroExploreBtn', { opacity: 0, y: 20, stagger: 0.1, duration: 0.5 }, '-=0.3')
                  .from('.best-seller-card', { opacity: 0, y: 35, stagger: 0.12, duration: 0.65 }, '-=0.2')
                  .from('#canvas-container', { opacity: 0, scale: 0.88, duration: 1.2, ease: 'power2.out' }, '-=0.8')
                  .from('.drink-thumb', { opacity: 0, scale: 0.7, stagger: 0.06, duration: 0.5 }, '-=0.5');
        }

        // 3D Card Hover Tilt
        const cards = document.querySelectorAll('.tilt-card');
        cards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width / 2;
                const y = e.clientY - rect.top - rect.height / 2;
                gsap.to(card, {
                    rotationY: x * 0.04,
                    rotationX: -y * 0.04,
                    transformPerspective: 1000,
                    duration: 0.3,
                    ease: "power1.out"
                });
            });
            card.addEventListener('mouseleave', () => {
                gsap.to(card, {
                    rotationY: 0,
                    rotationX: 0,
                    duration: 0.5,
                    ease: "power2.out"
                });
            });
        });

        // Scroll-Based Cup Choreography (Advances forward & rotates subtly on down-scroll, returns on up-scroll)
        if (typeof ScrollTrigger !== 'undefined') {
            ScrollTrigger.create({
                trigger: '#hero-section',
                start: 'top top',
                end: 'bottom top',
                scrub: 1.2,
                onUpdate: (self) => {
                    if (cupGroup && !isDragging) {
                        cupGroup.position.z = self.progress * 2.2;
                        cupGroup.rotation.y = (cupGroup.rotation.y || 0) + (self.direction * 0.012);
                    }
                }
            });
        } else {
            window.addEventListener('scroll', () => {
                const scrollY = window.scrollY;
                const heroEl = document.getElementById('hero-section');
                const heroH = heroEl ? heroEl.offsetHeight : 800;
                const progress = Math.min(Math.max(scrollY / heroH, 0), 1);
                if (cupGroup && !isDragging) {
                    cupGroup.position.z = progress * 2.2;
                }
            }, { passive: true });
        }
    });
</script>
@endpush
