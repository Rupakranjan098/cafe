@extends('layouts.app')

@section('title', 'Photo Gallery | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="bg-st-obsidian text-white pt-24 sm:pt-28 pb-16 border-b border-white/10 text-center relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 gsap-reveal">
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Atmosphere & Aesthetics</span>
        <h1 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream mt-1">Visual Cafe Gallery</h1>
        <p class="text-sm text-st-cream/70 max-w-xl mx-auto mt-2 font-light">
            A glimpse into our sun-kissed reading corners, sensory cupping ceremonies, and oven-fresh Viennoiserie.
        </p>
    </div>
</section>

<!-- Filter Pills -->
<section class="py-6 bg-st-dark/95 border-b border-white/10 sticky top-20 z-20 backdrop-blur-md gsap-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-center gap-2 overflow-x-auto">
        <a href="{{ route('gallery') }}" class="px-5 py-2 rounded-full text-xs font-bold transition {{ !request('category') || request('category') === 'all' ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold' : 'bg-white/5 text-st-cream/80 border border-white/15 hover:border-st-gold' }}">
            All Photos
        </a>
        <a href="{{ route('gallery', ['category' => 'coffee']) }}" class="px-5 py-2 rounded-full text-xs font-bold transition {{ request('category') === 'coffee' ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold' : 'bg-white/5 text-st-cream/80 border border-white/15 hover:border-st-gold' }}">
            Coffee & Rituals
        </a>
        <a href="{{ route('gallery', ['category' => 'ambience']) }}" class="px-5 py-2 rounded-full text-xs font-bold transition {{ request('category') === 'ambience' ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold' : 'bg-white/5 text-st-cream/80 border border-white/15 hover:border-st-gold' }}">
            Ambience & Lounge
        </a>
        <a href="{{ route('gallery', ['category' => 'food']) }}" class="px-5 py-2 rounded-full text-xs font-bold transition {{ request('category') === 'food' ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold' : 'bg-white/5 text-st-cream/80 border border-white/15 hover:border-st-gold' }}">
            Pastries & Cuisine
        </a>
        <a href="{{ route('gallery', ['category' => 'events']) }}" class="px-5 py-2 rounded-full text-xs font-bold transition {{ request('category') === 'events' ? 'bg-gradient-to-r from-st-caramel to-st-gold text-st-dark shadow-glow-gold' : 'bg-white/5 text-st-cream/80 border border-white/15 hover:border-st-gold' }}">
            Live Acoustic & Jazz
        </a>
    </div>
</section>

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 gsap-stagger-parent">
            @foreach($galleries as $photo)
            <div class="relative h-72 rounded-3xl overflow-hidden group shadow-2xl border border-white/10 bg-st-obsidian card-interactive">
                <img src="{{ $photo->image_path }}" alt="{{ $photo->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0e0a08]/90 via-[#0e0a08]/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-5">
                    <span class="text-[10px] uppercase font-bold text-st-gold tracking-widest">{{ $photo->category }}</span>
                    <h3 class="font-cinzel font-bold text-sm text-st-cream mt-1">{{ $photo->title }}</h3>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $galleries->links() }}
        </div>

    </div>
</section>

@endsection
