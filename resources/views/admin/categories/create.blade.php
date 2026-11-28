@extends('layouts.admin')

@section('title', 'Add Category | Coffee Haven Admin')
@section('page_title', 'Create New Category')

@section('content')

<div class="max-w-2xl mx-auto py-6">
    <div class="bg-white rounded-3xl p-8 border border-gray-200/80 shadow-sm space-y-6">
        
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Category Details</h3>
            <p class="text-xs text-gray-500">Provide details for the new menu department</p>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Category Name *</label>
                <input type="text" name="name" required placeholder="e.g. Cold Brews & Refreshers" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">FontAwesome Icon Class (Optional)</label>
                <input type="text" name="icon" placeholder="fa-mug-hot, fa-bread-slice, fa-burger, fa-leaf" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Cover Image URL (Optional)</label>
                <input type="url" name="image" placeholder="https://images.unsplash.com/..." class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Sort Order Position</label>
                <input type="number" name="sort_order" value="1" min="0" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Description (Optional)</label>
                <textarea name="description" rows="3" placeholder="Brief summary of items in this category" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500"></textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="isActive" value="1" checked class="rounded border-gray-300 text-coffee-900 focus:ring-amberGold-500">
                <label for="isActive" class="text-xs font-semibold text-gray-700">Display this category on public menu</label>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-full border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs px-6 py-2.5 rounded-full transition shadow">
                    Create Category
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
