@extends('layouts.app')

@section('title', $product->name . ' | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<!-- Breadcrumb -->
<div class="bg-st-obsidian border-b border-white/10 pt-24 sm:pt-28 pb-3.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-st-cream/60 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-st-gold transition">Home</a>
        <span>&bull;</span>
        <a href="{{ route('menu') }}" class="hover:text-st-gold transition">Menu</a>
        <span>&bull;</span>
        <a href="{{ route('menu', ['category' => $product->category->slug]) }}" class="hover:text-st-gold transition">{{ $product->category->name }}</a>
        <span>&bull;</span>
        <span class="text-st-cream font-bold truncate">{{ $product->name }}</span>
    </div>
</div>

<!-- Product Overview Section -->
<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Product Images Gallery -->
            <div class="lg:col-span-6 space-y-4 gsap-reveal-left">
                <div class="h-96 sm:h-[450px] rounded-3xl overflow-hidden bg-st-obsidian border border-white/10 shadow-2xl relative card-interactive">
                    <img id="mainProductImage" src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        @if($product->is_bestseller)
                        <span class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs uppercase px-3 py-1 rounded-full shadow-glow-gold">
                            Bestseller
                        </span>
                        @endif
                        <span class="text-xs font-bold uppercase px-3 py-1 rounded-full {{ $product->type === 'veg' ? 'bg-emerald-950/80 text-emerald-400 border border-emerald-500/30' : 'bg-rose-950/80 text-rose-400 border border-rose-500/30' }}">
                            {{ $product->type === 'veg' ? '● Pure Veg' : '▲ Non-Veg' }}
                        </span>
                    </div>

                    <button onclick="toggleWishlistAjax({{ $product->id }}, this)" class="absolute top-4 right-4 w-11 h-11 rounded-full bg-black/60 backdrop-blur-md border border-white/20 text-st-cream hover:text-rose-400 flex items-center justify-center shadow-lg transition hover:scale-110 active:scale-90">
                        <i class="fa-regular fa-heart text-lg"></i>
                    </button>
                </div>

                @if($product->images->count() > 1)
                <div class="flex items-center gap-3 overflow-x-auto pb-2">
                    @foreach($product->images as $img)
                    <button onclick="document.getElementById('mainProductImage').src = '{{ $img->image_path }}'" class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-white/10 hover:border-st-gold focus:border-st-gold transition shadow-md flex-shrink-0 card-interactive">
                        <img src="{{ $img->image_path }}" alt="" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Purchase & Info -->
            <div class="lg:col-span-6 space-y-6 gsap-reveal-right">
                
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">{{ $product->category->name }}</span>
                    <h1 class="font-cinzel text-3xl sm:text-4xl font-extrabold text-st-cream mt-1">{{ $product->name }}</h1>
                    
                    <div class="flex items-center gap-4 mt-3 text-xs">
                        <div class="flex items-center text-st-gold font-bold">
                            <i class="fa-solid fa-star text-sm mr-1"></i> {{ number_format($product->rating, 2) }}
                        </div>
                        <span class="text-white/20">&bull;</span>
                        <a href="#reviewsSection" class="text-st-cream/70 hover:text-st-gold transition hover:underline">{{ $product->rating_count }} customer reviews</a>
                        <span class="text-white/20">&bull;</span>
                        <span class="{{ $product->is_available ? 'text-emerald-400 font-semibold' : 'text-rose-400 font-semibold' }}">
                            {{ $product->is_available ? 'In Stock (Ready to brew)' : 'Currently Unavailable' }}
                        </span>
                    </div>
                </div>

                <!-- Price Box -->
                <div class="p-6 rounded-3xl bg-st-obsidian border border-white/10 shadow-2xl flex items-center justify-between card-interactive">
                    <div>
                        <span class="text-xs text-st-cream/50 block font-syne uppercase tracking-wider">Unit Price</span>
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-cinzel font-extrabold text-st-gold">
                                ${{ number_format($product->effective_price, 2) }}
                            </span>
                            @if($product->discount_price && $product->discount_price < $product->price)
                            <span class="text-sm text-st-cream/40 line-through">
                                ${{ number_format($product->price, 2) }}
                            </span>
                            <span class="text-xs font-bold text-emerald-400 bg-emerald-950/80 border border-emerald-500/30 px-2 py-0.5 rounded">
                                Save {{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="text-right text-xs text-st-cream/70 space-y-1">
                        @if($product->calories)
                        <p><i class="fa-solid fa-fire text-st-gold mr-1"></i> {{ $product->calories }} kcal</p>
                        @endif
                        @if($product->prep_time)
                        <p><i class="fa-regular fa-clock text-st-gold mr-1"></i> {{ $product->prep_time }}</p>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-widest text-st-gold mb-1 font-syne">Description</h3>
                    <p class="text-sm text-st-cream/80 leading-relaxed">{{ $product->description ?? $product->short_description }}</p>
                </div>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.add') }}" method="POST" class="space-y-4 pt-2">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <!-- Special Barista Note -->
                    <div>
                        <label class="block text-xs font-bold text-st-cream/70 mb-1">Special Barista Instructions (Optional):</label>
                        <input type="text" name="notes" placeholder="e.g., Extra hot, oat milk substitute, less sweet" class="w-full px-4 py-2.5 rounded-2xl bg-white/5 border border-white/15 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                    </div>

                    <div class="flex items-center gap-4 pt-2">
                        <!-- Quantity selector -->
                        <div class="flex items-center bg-white/5 border border-white/15 rounded-full p-1 shadow-inner">
                            <button type="button" onclick="adjustQty(-1)" class="w-9 h-9 rounded-full hover:bg-white/10 text-st-cream font-bold transition flex items-center justify-center active:scale-90">-</button>
                            <input type="number" id="detailQty" name="quantity" value="1" min="1" max="20" class="w-12 text-center text-sm font-bold bg-transparent text-st-cream focus:outline-none">
                            <button type="button" onclick="adjustQty(1)" class="w-9 h-9 rounded-full hover:bg-white/10 text-st-cream font-bold transition flex items-center justify-center active:scale-90">+</button>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" {{ !$product->is_available ? 'disabled' : '' }} class="flex-1 bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-sm py-3.5 px-6 rounded-full shadow-glow-gold hover:scale-[1.02] active:scale-95 transition flex items-center justify-center gap-2 btn-shimmer btn-magnetic {{ !$product->is_available ? 'opacity-50 cursor-not-allowed' : '' }}">
                            <i class="fa-solid fa-bag-shopping"></i>
                            <span>Add to Order Basket &rarr;</span>
                        </button>
                    </div>
                </form>

                <!-- WhatsApp Quick Order Inquiry -->
                <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs text-st-cream/60">
                    <span>Questions about allergens or dietary substitutes?</span>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $globalSettings['whatsapp_number'] ?? '15557654321') }}?text={{ urlencode('Hi CAFE! I have a question regarding: ' . $product->name) }}" target="_blank" class="text-emerald-400 font-bold hover:underline flex items-center gap-1">
                        <i class="fa-brands fa-whatsapp text-sm"></i> WhatsApp Barista
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- Customer Reviews Section -->
<section id="reviewsSection" class="py-16 bg-st-obsidian border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Left: Reviews List -->
            <div class="lg:col-span-7 space-y-6 gsap-reveal-left">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Patron Feedback</span>
                    <h3 class="font-cinzel text-2xl font-extrabold text-st-cream mt-1">Customer Reviews ({{ $product->reviews->count() }})</h3>
                </div>

                @forelse($product->reviews as $review)
                <div class="bg-white/5 rounded-3xl p-6 border border-white/10 shadow-2xl space-y-3 card-interactive">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-st-caramel to-st-gold text-st-dark font-bold flex items-center justify-center text-xs shadow-glow-gold">
                                {{ substr($review->user->name ?? 'G', 0, 1) }}
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-st-cream">{{ $review->user->name ?? 'Cafe Patron' }}</h4>
                                <span class="text-[10px] text-st-cream/50">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="flex text-st-gold text-xs">
                            @for($i = 0; $i < $review->rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    @if($review->title)
                    <p class="font-cinzel font-bold text-sm text-st-cream">{{ $review->title }}</p>
                    @endif
                    <p class="text-xs text-st-cream/80 leading-relaxed">{{ $review->comment }}</p>
                </div>
                @empty
                <div class="bg-white/5 rounded-3xl p-8 border border-white/10 text-center">
                    <p class="text-xs text-st-cream/60">No reviews yet for this product. Be the first to share your experience!</p>
                </div>
                @endforelse
            </div>

            <!-- Right: Write Review Form -->
            <div class="lg:col-span-5 bg-white/5 rounded-3xl p-8 border border-white/10 shadow-2xl gsap-reveal-right card-interactive">
                <span class="text-xs font-bold uppercase tracking-widest text-st-gold font-syne">Share Your Experience</span>
                <h3 class="font-cinzel text-xl font-bold text-st-cream mt-1 mb-4">Write a Review</h3>

                @auth
                <form action="{{ route('review.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div>
                        <label class="block text-xs font-bold text-st-cream/70 mb-1">Your Rating:</label>
                        <select name="rating" required class="w-full px-3 py-2 rounded-xl border border-white/15 bg-st-dark text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                            <option value="5">★★★★★ (5 Stars - Exceptional)</option>
                            <option value="4">★★★★☆ (4 Stars - Very Good)</option>
                            <option value="3">★★★☆☆ (3 Stars - Average)</option>
                            <option value="2">★★☆☆☆ (2 Stars - Disappointed)</option>
                            <option value="1">★☆☆☆☆ (1 Star - Poor)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-st-cream/70 mb-1">Review Headline:</label>
                        <input type="text" name="title" placeholder="e.g., Best espresso in the city!" class="w-full px-3.5 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-st-cream/70 mb-1">Detailed Feedback:</label>
                        <textarea name="comment" rows="4" required placeholder="Describe the flavors, texture, aroma, or presentation..." class="w-full px-3.5 py-2.5 rounded-xl border border-white/15 bg-white/5 text-xs text-st-cream focus:outline-none focus:ring-1 focus:ring-st-gold"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs py-3 rounded-full transition shadow-glow-gold hover:scale-[1.02] active:scale-95 btn-shimmer btn-magnetic">
                        Submit Review &rarr;
                    </button>
                </form>
                @else
                <div class="text-center py-6">
                    <p class="text-xs text-st-cream/70 mb-4">Please log in to leave a verified review.</p>
                    <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-6 py-2.5 rounded-full hover:scale-105 shadow-glow-gold transition btn-shimmer">
                        Sign In to Review &rarr;
                    </a>
                </div>
                @endauth
            </div>

        </div>

    </div>
</section>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<section class="py-16 bg-st-dark border-t border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 gsap-reveal">
        <h3 class="font-cinzel text-2xl font-bold text-st-cream mb-8">You Might Also Savor</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 gsap-stagger-parent">
            @foreach($relatedProducts as $rel)
            <div class="bg-st-obsidian rounded-3xl overflow-hidden border border-white/10 shadow-2xl card-interactive group flex flex-col justify-between">
                <div>
                    <div class="h-44 overflow-hidden bg-st-dark">
                        <img src="{{ $rel->image }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="p-5">
                        <span class="text-[10px] text-st-caramel uppercase font-bold tracking-wider">{{ $rel->category->name }}</span>
                        <a href="{{ route('product.details', $rel->slug) }}">
                            <h4 class="font-cinzel font-bold text-sm text-st-cream group-hover:text-st-gold transition-colors mt-1">{{ $rel->name }}</h4>
                        </a>
                    </div>
                </div>
                <div class="px-5 pb-5 pt-2 flex items-center justify-between border-t border-white/10">
                    <span class="font-cinzel font-bold text-base text-st-gold">${{ number_format($rel->effective_price, 2) }}</span>
                    <button onclick="addToCartAjax({{ $rel->id }})" class="p-2.5 rounded-full bg-white/10 hover:bg-st-caramel hover:text-white text-st-cream transition shadow active:scale-90">
                        <i class="fa-solid fa-plus text-xs"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@push('scripts')
<script>
    function adjustQty(delta) {
        const input = document.getElementById('detailQty');
        let val = parseInt(input.value) || 1;
        val += delta;
        if(val < 1) val = 1;
        if(val > 20) val = 20;
        input.value = val;
    }

    function toggleWishlistAjax(productId, btn) {
        fetch(`/wishlist/toggle/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(res => {
            if(res.status === 401) {
                window.location.href = "{{ route('login') }}";
                return;
            }
            return res.json();
        })
        .then(data => {
            if(data && data.status === 'success') {
                const icon = btn.querySelector('i');
                if(data.action === 'added') {
                    icon.classList.remove('fa-regular');
                    icon.classList.add('fa-solid', 'text-rose-500');
                } else {
                    icon.classList.remove('fa-solid', 'text-rose-500');
                    icon.classList.add('fa-regular');
                }
                showToast(data.message);
            }
        });
    }
</script>
@endpush
