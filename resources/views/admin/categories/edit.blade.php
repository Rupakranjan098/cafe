@extends('layouts.admin')

@section('title', 'Edit Category | Coffee Haven Admin')
@section('page_title', 'Edit Category: ' . $category->name)

@section('content')

<div class="max-w-2xl mx-auto py-6">
    <div class="bg-white rounded-3xl p-8 border border-gray-200/80 shadow-sm space-y-6">
        
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Update Category</h3>
            <p class="text-xs text-gray-500">Modify properties for {{ $category->name }}</p>
        </div>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Category Name *</label>
                <input type="text" name="name" required value="{{ old('name', $category->name) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">FontAwesome Icon Class</label>
                <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Cover Image URL</label>
                <input type="url" name="image" value="{{ old('image', $category->image) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Sort Order Position</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="isActive" value="1" {{ $category->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-coffee-900 focus:ring-amberGold-500">
                <label for="isActive" class="text-xs font-semibold text-gray-700">Display this category on public menu</label>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-full border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                <button type="submit" class="bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs px-6 py-2.5 rounded-full transition shadow">
                    Save Changes
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
