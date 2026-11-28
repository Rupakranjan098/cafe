@extends('layouts.admin')

@section('title', 'Special Offers | Coffee Haven Admin')
@section('page_title', 'Promotional Offers & Homepage Banners')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Create Offer (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-lg text-gray-900 pb-2 border-b border-gray-100">Publish New Offer</h3>

            <form action="{{ route('admin.offers.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Offer Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Afternoon Sweet Escape" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Subtitle / Deal Summary</label>
                    <input type="text" name="subtitle" placeholder="e.g. 2 Specialty Lattes + Cheesecake half price" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Badge Tag</label>
                        <input type="text" name="badge_text" placeholder="Bestseller Deal" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Discount Tag</label>
                        <input type="text" name="discount_text" placeholder="50% OFF" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-900">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Promo Code (Optional)</label>
                    <input type="text" name="code" placeholder="SWEET50" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs font-mono uppercase text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Banner Image URL</label>
                    <input type="url" name="image_path" placeholder="https://images.unsplash.com/..." class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="isActive" value="1" checked class="rounded border-gray-300 text-coffee-900">
                    <label for="isActive" class="text-xs font-semibold text-gray-700">Display offer on website</label>
                </div>

                <button type="submit" class="w-full bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs py-3 rounded-xl transition shadow">
                    Create Offer
                </button>
            </form>
        </div>

        <!-- Offers List (8 cols) -->
        <div class="lg:col-span-8 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($offers as $o)
                <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="bg-amber-100 text-amber-800 text-[10px] font-bold uppercase px-2 py-0.5 rounded-full">
                                {{ $o->badge_text ?? 'Offer' }}
                            </span>
                            <span class="font-mono text-xs font-bold text-amberGold-600">{{ $o->code }}</span>
                        </div>
                        <h4 class="font-serif font-bold text-base text-gray-900">{{ $o->title }}</h4>
                        <p class="text-xs text-gray-600 mt-1">{{ $o->subtitle }}</p>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $o->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $o->is_active ? 'Active' : 'Draft' }}
                        </span>
                        <form action="{{ route('admin.offers.destroy', $o->id) }}" method="POST" onsubmit="return confirm('Remove offer?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-bold">Delete</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $offers->links() }}
            </div>
        </div>

    </div>

</div>

@endsection
