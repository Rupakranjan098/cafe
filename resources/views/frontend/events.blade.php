@extends('layouts.app')

@section('title', 'Upcoming Events & Workshops | ' . ($globalSettings['cafe_name'] ?? 'CAFE'))

@section('content')

<section class="bg-st-obsidian text-white pt-24 sm:pt-28 pb-16 border-b border-white/10 text-center relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 gsap-reveal">
        <span class="text-xs font-bold uppercase tracking-[0.25em] text-st-gold font-syne">Community & Culture</span>
        <h1 class="font-cinzel text-4xl sm:text-5xl font-extrabold text-st-cream mt-1">Live Events & Workshops</h1>
        <p class="text-sm text-st-cream/70 max-w-xl mx-auto mt-2 font-light">
            Join our barista masterclasses, sensory cupping flights, and weekend acoustic evening sets.
        </p>
    </div>
</section>

<section class="py-16 bg-st-dark min-h-[75vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 gsap-stagger-parent">
            @foreach($events as $event)
            <div class="bg-st-obsidian rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex flex-col justify-between card-interactive">
                <div>
                    @if($event->image_path)
                    <div class="h-52 overflow-hidden bg-st-dark relative">
                        <img src="{{ $event->image_path }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-4 left-4 bg-st-obsidian/90 backdrop-blur-md border border-white/20 rounded-2xl p-2.5 shadow-md text-center min-w-[55px]">
                            <span class="block text-[10px] font-bold uppercase text-st-gold">{{ $event->event_date->format('M') }}</span>
                            <span class="block font-cinzel font-bold text-xl text-st-cream leading-none">{{ $event->event_date->format('d') }}</span>
                        </div>
                    </div>
                    @endif

                    <div class="p-6">
                        <div class="flex items-center gap-3 text-xs text-st-cream/60 mb-2">
                            <span><i class="fa-regular fa-clock text-st-gold mr-1"></i> {{ date('h:i A', strtotime($event->start_time)) }}</span>
                            <span>&bull;</span>
                            <span><i class="fa-solid fa-location-dot text-st-gold mr-1"></i> {{ $event->location }}</span>
                        </div>

                        <h3 class="font-cinzel font-bold text-xl text-st-cream group-hover:text-st-gold transition-colors">{{ $event->title }}</h3>
                        <p class="text-xs text-st-cream/70 mt-2 leading-relaxed">{{ $event->description }}</p>
                    </div>
                </div>

                <div class="p-6 pt-0 border-t border-white/10 mt-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-st-cream/50 uppercase block font-bold tracking-wider">Entry Fee</span>
                        <span class="font-cinzel font-bold text-sm text-st-gold">
                            {{ $event->entry_fee == 0 ? 'FREE ENTRY' : '$' . number_format($event->entry_fee, 2) }}
                        </span>
                    </div>

                    <a href="{{ route('reservation.index') }}" class="bg-gradient-to-r from-st-caramel to-st-gold text-st-dark font-extrabold text-xs px-5 py-2.5 rounded-full transition shadow-glow-gold hover:scale-105 btn-shimmer btn-magnetic">
                        Reserve Spot &rarr;
                    </a>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

@endsection
