@extends('layouts.app')

@section('title', 'Atelier Tasting Menu | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<!-- Header Banner -->
<section class="bg-st-obsidian text-st-cream pt-24 sm:pt-28 pb-16 border-b border-white/10 relative overflow-hidden gsap-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Curated 3D Atelier Collection</span>
        <h1 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream mt-2">The Cafe Menu</h1>
        <p class="text-sm text-st-cream/70 max-w-xl mx-auto mt-2 font-light">
            Explore our signature cloud drinks, single-origin extractions, Japanese ceremonial matcha, and oven-fresh artisan bakery.
        </p>
    </div>
</section>

<!-- Filter & Search Bar -->
<section class="sticky top-20 z-30 bg-st-dark/95 backdrop-blur-xl border-b border-white/10 py-4 shadow-xl gsap-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('menu') }}" method="GET" id="menuFilterForm" class="flex flex-col lg:flex-row items-center justify-between gap-4">
            
            <!-- Category Pills (Horizontal scrollable) -->
            <div class="flex items-center gap-2 overflow-x-auto w-full lg:w-auto pb-2 lg:pb-0 scrollbar-none">
                <a href="{{ route('menu', array_merge(request()->except(['category', 'page']))) }}" 
                   class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider whitespace-nowrap transition {{ !request('category') ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold' : 'bg-white/5 text-st-cream/80 hover:text-st-gold border border-white/10' }}">
                    All Items
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('menu', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" 
                   class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider whitespace-nowrap transition {{ request('category') === $cat->slug ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold' : 'bg-white/5 text-st-cream/80 hover:text-st-gold border border-white/10' }}">
                    <i class="fa-solid {{ $cat->icon ?? 'fa-mug-saucer' }} mr-1.5 text-[11px]"></i> {{ $cat->name }}
                </a>
                @endforeach
            </div>

            <!-- Search, Veg/Non-Veg & Sort controls -->
            <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-end">
                
                <!-- Search input -->
                <div class="relative flex-1 sm:w-56">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search drinks..." class="w-full pl-9 pr-3 py-2 rounded-full bg-white/5 border border-white/15 text-xs text-st-cream placeholder-white/30 focus:outline-none focus:ring-1 focus:ring-st-gold">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-st-gold text-xs"></i>
                </div>

                <!-- Veg filter -->
                <select name="type" onchange="document.getElementById('menuFilterForm').submit()" class="px-3 py-2 rounded-full bg-st-obsidian border border-white/15 text-xs font-medium text-st-cream focus:outline-none">
                    <option value="">All Diet</option>
                    <option value="veg" {{ request('type') === 'veg' ? 'selected' : '' }}>● Veg Only</option>
                    <option value="non-veg" {{ request('type') === 'non-veg' ? 'selected' : '' }}>▲ Non-Veg</option>
                </select>

                <!-- Sorting -->
                <select name="sort" onchange="document.getElementById('menuFilterForm').submit()" class="px-3 py-2 rounded-full bg-st-obsidian border border-white/15 text-xs font-medium text-st-cream focus:outline-none">
                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Customer Rating</option>
                </select>

                @if(request()->hasAny(['search', 'category', 'type', 'sort']))
                <a href="{{ route('menu') }}" class="p-2 text-rose-400 hover:text-rose-300 text-xs font-semibold" title="Reset Filters">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
                @endif

            </div>

        </form>
    </div>
</section>

<!-- Menu Grid Section -->
<section class="py-16 bg-st-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($products->isEmpty())
        <div class="text-center py-20 bg-st-obsidian rounded-3xl border border-white/10 max-w-xl mx-auto p-8 shadow-2xl">
            <div class="w-16 h-16 rounded-full bg-white/5 text-st-gold flex items-center justify-center text-2xl mx-auto mb-4 border border-white/10">
                <i class="fa-solid fa-mug-hot"></i>
            </div>
            <h3 class="font-cinzel text-2xl font-bold text-st-cream">No drinks match your filter</h3>
            <p class="text-xs text-st-cream/60 mt-2 mb-6">Try searching with broader terms or resetting your active filter.</p>
            <a href="{{ route('menu') }}" class="inline-flex bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-6 py-2.5 rounded-full shadow-glow-gold transition">
                Reset All Filters
            </a>
        </div>
        @else

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 gsap-stagger-parent">
            @foreach($products as $product)
            <div class="card-interactive bg-st-obsidian rounded-3xl overflow-hidden border border-white/10 hover:border-st-gold/40 shadow-xl transition-all duration-300 flex flex-col justify-between group">
                
                <!-- Image Header with badges -->
                <div class="relative h-64 overflow-hidden bg-st-dark flex items-center justify-center">
                    <a href="{{ route('product.details', $product->slug) }}" class="w-full h-full">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>

                    <!-- Status Badges -->
                    <div class="absolute top-4 left-4 flex flex-col gap-1.5">
                        @if($product->is_bestseller)
                        <span class="bg-st-caramel text-white font-bold text-[10px] tracking-wider uppercase px-2.5 py-0.5 rounded-full shadow-md">
                            Signature
                        </span>
                        @endif
                        <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ $product->type === 'veg' ? 'bg-emerald-950/80 text-emerald-300 border border-emerald-500/30' : 'bg-rose-950/80 text-rose-300 border border-rose-500/30' }}">
                            {{ $product->type === 'veg' ? '● Veg' : '▲ Non-Veg' }}
                        </span>
                    </div>

                    <!-- Prep Time Pill -->
                    @if($product->prep_time)
                    <div class="absolute bottom-4 left-4 bg-black/60 backdrop-blur-sm text-st-cream text-[10px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1 border border-white/10">
                        <i class="fa-regular fa-clock text-[9px] text-st-gold"></i> {{ $product->prep_time }}
                    </div>
                    @endif

                    <!-- Wishlist button -->
                    <button onclick="toggleWishlistAjax({{ $product->id }}, this)" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-st-dark/80 backdrop-blur text-st-cream hover:text-rose-400 flex items-center justify-center shadow-md transition border border-white/10">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                </div>

                <!-- Details & Purchase -->
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-xs text-st-cream/50 mb-1.5">
                            <span class="uppercase tracking-wider text-[10px] font-bold text-st-caramel">{{ $product->category->name }}</span>
                            <span class="flex items-center text-st-gold font-bold">
                                <i class="fa-solid fa-star text-xs mr-1"></i> {{ number_format($product->rating, 1) }}
                            </span>
                        </div>
                        <a href="{{ route('product.details', $product->slug) }}">
                            <h3 class="font-cinzel font-bold text-xl text-st-cream group-hover:text-st-gold transition-colors">{{ $product->name }}</h3>
                        </a>
                        <p class="text-xs text-st-cream/70 line-clamp-2 mt-2 leading-relaxed font-light">
                            {{ $product->short_description ?? $product->description }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between">
                        <div>
                            @if($product->discount_price && $product->discount_price < $product->price)
                            <span class="text-xs text-st-cream/40 line-through mr-1 font-mono">
                                ${{ number_format($product->price, 2) }}
                            </span>
                            @endif
                            <span class="font-cinzel font-bold text-2xl text-st-gold">
                                ${{ number_format($product->effective_price, 2) }}
                            </span>
                        </div>

                        <button onclick="addToCartAjax({{ $product->id }})" class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-4 py-2.5 rounded-full shadow-glow-gold hover:scale-105 active:scale-95 transition-all duration-200 flex items-center gap-1.5">
                            <i class="fa-solid fa-plus text-xs"></i> Add
                        </button>
                    </div>

                </div>

            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12 text-st-gold">
            {{ $products->links() }}
        </div>

        @endif

    </div>
</section>

@endsection

@push('scripts')
<script>
    function toggleWishlistAjax(productId, btn) {
        fetch(`/wishlist/toggle/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                const icon = btn.querySelector('i');
                if (data.action === 'added') {
                    icon.classList.remove('fa-regular');
                    icon.classList.add('fa-solid', 'text-rose-500');
                    showToast(data.message);
                } else {
                    icon.classList.remove('fa-solid', 'text-rose-500');
                    icon.classList.add('fa-regular');
                    showToast(data.message, 'info');
                }
            }
        })
        .catch(e => console.error(e));
    }
</script>
@endpush
