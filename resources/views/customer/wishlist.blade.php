@extends('layouts.app')

@section('title', 'My Wishlist | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 gsap-reveal">
            <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Saved Items</span>
            <h1 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-1">My Wishlist</h1>
        </div>

        @if($wishlists->isEmpty())
        <div class="bg-st-obsidian rounded-3xl p-12 text-center border border-white/10 max-w-lg mx-auto shadow-2xl gsap-reveal-scale card-interactive">
            <div class="w-16 h-16 rounded-full bg-white/5 text-st-gold flex items-center justify-center text-3xl mx-auto mb-3 border border-white/10 anim-float">
                <i class="fa-regular fa-heart"></i>
            </div>
            <h3 class="font-cinzel text-2xl font-bold text-st-cream">Your wishlist is empty</h3>
            <p class="text-xs text-st-cream/60 mt-2 mb-6">Heart any dish or specialty coffee drink across our menu to save it here for later.</p>
            <a href="{{ route('menu') }}" class="inline-flex bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-8 py-3 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                Browse Menu &rarr;
            </a>
        </div>
        @else

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 gsap-stagger-parent">
            @foreach($wishlists as $wish)
            @php $product = $wish->product; @endphp
            <div class="bg-st-obsidian rounded-3xl overflow-hidden border border-white/10 shadow-2xl card-interactive group flex flex-col justify-between">
                <div>
                    <div class="h-48 overflow-hidden bg-st-dark relative">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-rose-400 hover:text-rose-300 flex items-center justify-center shadow transition hover:scale-110 active:scale-90" title="Remove from wishlist">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </div>

                    <div class="p-5">
                        <span class="text-[10px] text-st-caramel uppercase font-bold tracking-wider">{{ $product->category->name }}</span>
                        <a href="{{ route('product.details', $product->slug) }}">
                            <h3 class="font-cinzel font-bold text-base text-st-cream group-hover:text-st-gold transition-colors mt-1">{{ $product->name }}</h3>
                        </a>
                        <p class="text-xs text-st-cream/60 mt-1 line-clamp-2">{{ $product->short_description }}</p>
                    </div>
                </div>

                <div class="p-5 pt-0 flex items-center justify-between border-t border-white/10 mt-3 pt-3">
                    <span class="font-cinzel font-bold text-lg text-st-gold">
                        ${{ number_format($product->effective_price, 2) }}
                    </span>
                    <button onclick="addToCartAjax({{ $product->id }})" class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-4 py-2 rounded-full transition shadow-glow-gold hover:scale-105 flex items-center gap-1 btn-shimmer">
                        <i class="fa-solid fa-plus text-[10px]"></i> Add
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $wishlists->links() }}
        </div>

        @endif

    </div>
</section>

@endsection
