<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Portal | CAFE')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Chart.js for analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind CSS with Cafe Palette Configuration -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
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
                            950: '#1D0F0A',
                        },
                        cream: {
                            50: '#FCFBF9',
                            100: '#FAF5EC',
                            200: '#F3EBD8',
                        },
                        amberGold: {
                            400: '#E0AA57',
                            500: '#C48B47',
                            600: '#B07534',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F9FA;
        }
        /* Custom scrollbar for sidebar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(44, 24, 16, 0.2);
            border-radius: 3px;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex h-screen overflow-hidden">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-black/40 z-40 hidden md:hidden"></div>

    <!-- Sidebar Navigation -->
    <aside id="adminSidebar" class="w-64 bg-coffee-950 text-cream-200 flex flex-col z-50 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-200 ease-in-out border-r border-coffee-900">
        
        <!-- Logo Section -->
        <div class="h-20 flex items-center px-6 border-b border-coffee-900 gap-3">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amberGold-500 to-coffee-700 flex items-center justify-center text-white shadow-md">
                <i class="fa-solid fa-mug-saucer text-lg"></i>
            </div>
            <div>
                <h1 class="font-cinzel text-lg font-bold text-white tracking-tight">CAFE</h1>
                <span class="text-[10px] text-amberGold-400 font-bold uppercase tracking-wider">Admin Management</span>
            </div>
        </div>

        <!-- Scrollable Navigation Links -->
        <div class="flex-1 overflow-y-auto px-4 py-5 space-y-1 text-sm font-medium">
            
            <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-coffee-400 mb-2">Core Overview</p>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                <span>Dashboard</span>
            </a>

            <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-coffee-400 mb-2">Menu & Inventory</p>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-layer-group w-5 text-center"></i>
                <span>Categories</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-mug-hot w-5 text-center"></i>
                <span>Products & Drinks</span>
            </a>

            <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-coffee-400 mb-2">Operations</p>
            <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.orders.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-receipt w-5 text-center"></i>
                    <span>Orders</span>
                </div>
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reservations.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <i class="fa-regular fa-calendar-check w-5 text-center"></i>
                    <span>Reservations</span>
                </div>
            </a>
            <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.customers.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-users w-5 text-center"></i>
                <span>Customers</span>
            </a>
            <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.payments.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-credit-card w-5 text-center"></i>
                <span>Payments</span>
            </a>

            <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-coffee-400 mb-2">Marketing & Content</p>
            <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.coupons.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-tag w-5 text-center"></i>
                <span>Coupons & Promo</span>
            </a>
            <a href="{{ route('admin.offers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.offers.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-percent w-5 text-center"></i>
                <span>Special Offers</span>
            </a>
            <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.events.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-calendar-days w-5 text-center"></i>
                <span>Events</span>
            </a>
            <a href="{{ route('admin.gallery.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.gallery.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-images w-5 text-center"></i>
                <span>Gallery</span>
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reviews.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-star w-5 text-center"></i>
                <span>Reviews</span>
            </a>

            <p class="px-3 pt-4 text-[11px] font-bold uppercase tracking-wider text-coffee-400 mb-2">Reports & System</p>
            <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-chart-line w-5 text-center"></i>
                <span>Reports & Analytics</span>
            </a>
            <a href="{{ route('admin.staff.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.staff.*') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-user-shield w-5 text-center"></i>
                <span>Staff Management</span>
            </a>
            <a href="{{ route('admin.settings.cafeInfo') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.cafeInfo') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-store w-5 text-center"></i>
                <span>Cafe Info & Hours</span>
            </a>
            <a href="{{ route('admin.settings.cms') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.cms') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-pen-to-square w-5 text-center"></i>
                <span>Website CMS</span>
            </a>
            <a href="{{ route('admin.settings.socials') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.socials') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-share-nodes w-5 text-center"></i>
                <span>Social Media</span>
            </a>
            <a href="{{ route('admin.settings.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.profile') ? 'bg-amberGold-500 text-white font-bold' : 'text-cream-300 hover:bg-coffee-900 hover:text-white' }}">
                <i class="fa-solid fa-gear w-5 text-center"></i>
                <span>Profile Settings</span>
            </a>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-coffee-900 bg-coffee-950/60">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-xl bg-coffee-900 hover:bg-coffee-800 text-cream-200 text-xs font-semibold transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                <span>View Live Site</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <!-- Admin Top Navigation Bar -->
        <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-4 sm:px-8 z-30">
            <div class="flex items-center gap-4">
                <button onclick="toggleAdminSidebar()" class="md:hidden p-2 text-gray-600 hover:text-gray-900">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h2 class="text-xl font-bold text-gray-800 font-serif">@yield('page_title', 'Dashboard')</h2>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-2 text-xs font-semibold text-coffee-800 hover:text-amberGold-600 border border-gray-200 px-3.5 py-2 rounded-xl transition">
                    <i class="fa-solid fa-globe"></i> Visit Store
                </a>

                <!-- User Dropdown Profile -->
                <div class="flex items-center gap-3 border-l border-gray-200 pl-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-gray-900">{{ auth()->user()->name }}</p>
                        <span class="text-[10px] text-amberGold-600 font-bold uppercase tracking-wider">{{ auth()->user()->role }}</span>
                    </div>
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover border border-coffee-200">
                    @else
                        <div class="w-10 h-10 rounded-full bg-coffee-900 text-white flex items-center justify-center font-bold text-sm">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    @endif

                    <!-- Logout Form -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 text-gray-500 hover:text-rose-600 transition" title="Log Out">
                            <i class="fa-solid fa-arrow-right-from-bracket text-base"></i>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Flash messages inside admin -->
        <div class="px-6 sm:px-8 pt-4">
            @if(session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded-xl shadow-sm flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-900">&times;</button>
            </div>
            @endif

            @if(session('error'))
            <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-xl shadow-sm flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-circle-xmark text-rose-600 text-lg"></i>
                    <p class="text-sm font-semibold">{{ session('error') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-900">&times;</button>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-amber-50 border-l-4 border-amber-500 text-amber-900 p-4 rounded-xl shadow-sm mb-4">
                <p class="text-sm font-bold mb-1">Please correct the following errors:</p>
                <ul class="list-disc pl-5 text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        <!-- Main Scrollable Content Area -->
        <main class="flex-1 overflow-y-auto px-4 sm:px-8 pb-12">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
