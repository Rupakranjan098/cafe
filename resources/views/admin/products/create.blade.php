@extends('layouts.admin')

@section('title', 'Add Product | Coffee Haven Admin')
@section('page_title', 'Create New Product / Drink')

@section('content')

<div class="max-w-3xl mx-auto py-6">
    <div class="bg-white rounded-3xl p-8 border border-gray-200/80 shadow-sm space-y-6">
        
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Product Profile</h3>
            <p class="text-xs text-gray-500">Configure ingredient descriptions, pricing and culinary categories</p>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Product Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Hazelnut Praline Flat White" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Menu Category *</label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Regular Price ({{ $globalSettings['currency_symbol'] ?? '₹' }}) *</label>
                    <input type="number" step="0.01" name="price" required placeholder="299.00" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Offer / Discount Price (Optional)</label>
                    <input type="number" step="0.01" name="discount_price" placeholder="249.00" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Dietary Classification *</label>
                    <select name="type" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                        <option value="veg">● Pure Vegetarian</option>
                        <option value="non-veg">▲ Non-Vegetarian</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Calories (kcal)</label>
                    <input type="number" name="calories" placeholder="180" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Preparation Time</label>
                    <input type="text" name="prep_time" placeholder="5-7 mins" value="5-7 mins" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Product Image URL *</label>
                    <input type="url" name="image" required placeholder="https://images.unsplash.com/..." class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Short Description (Card Summary)</label>
                <input type="text" name="short_description" placeholder="A brief one-line enticing summary of the flavor profile" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Detailed Description & Ingredients</label>
                <textarea name="description" rows="4" placeholder="Full tasting notes, roast origin, allergen specifications..." class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-gray-100">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" checked class="rounded border-gray-300 text-coffee-900 focus:ring-amberGold-500">
                    <span class="text-xs font-semibold text-gray-700">Currently in Stock</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_bestseller" value="1" class="rounded border-gray-300 text-coffee-900 focus:ring-amberGold-500">
                    <span class="text-xs font-semibold text-gray-700">Mark as Bestseller</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" checked class="rounded border-gray-300 text-coffee-900 focus:ring-amberGold-500">
                    <span class="text-xs font-semibold text-gray-700">Feature on Homepage</span>
                </label>
            </div>

            <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-full border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs px-8 py-2.5 rounded-full transition shadow">
                    Save Product
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
