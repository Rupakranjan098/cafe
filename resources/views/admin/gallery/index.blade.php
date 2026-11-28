@extends('layouts.admin')

@section('title', 'Photo Gallery | Coffee Haven Admin')
@section('page_title', 'Visual Cafe Gallery Management')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Add Image Form (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-lg text-gray-900 pb-2 border-b border-gray-100">Upload New Photo</h3>

            <form action="{{ route('admin.gallery.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Image Caption / Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Sunlight In Botanical Lounge" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Category *</label>
                    <select name="category" required class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none">
                        <option value="coffee">Coffee & Brewing</option>
                        <option value="ambience">Ambience & Seating</option>
                        <option value="food">Bakery & Food</option>
                        <option value="events">Live Events & Music</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Image URL *</label>
                    <input type="url" name="image_path" required placeholder="https://images.unsplash.com/..." class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_featured" id="isFeatured" value="1" checked class="rounded border-gray-300 text-coffee-900 focus:ring-amberGold-500">
                    <label for="isFeatured" class="text-xs font-semibold text-gray-700">Feature on homepage gallery preview</label>
                </div>

                <button type="submit" class="w-full bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs py-3 rounded-xl transition shadow">
                    Add Photo
                </button>
            </form>
        </div>

        <!-- Gallery Grid (8 cols) -->
        <div class="lg:col-span-8 space-y-4">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach($galleries as $g)
                <div class="relative rounded-2xl overflow-hidden border border-gray-200 bg-cream-100 group shadow-sm h-48">
                    <img src="{{ $g->image_path }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    
                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex flex-col justify-between p-3 text-white">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amberGold-400">{{ $g->category }}</span>
                        
                        <div class="flex items-end justify-between">
                            <span class="text-xs font-bold truncate pr-2">{{ $g->title }}</span>
                            <form action="{{ route('admin.gallery.destroy', $g->id) }}" method="POST" onsubmit="return confirm('Remove photo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-7 h-7 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center transition">
                                    <i class="fa-solid fa-trash text-[10px]"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $galleries->links() }}
            </div>
        </div>

    </div>

</div>

@endsection
