@extends('layouts.admin')

@section('title', 'Categories | Coffee Haven Admin')
@section('page_title', 'Menu Category Management')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="flex items-center justify-between">
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">All Food & Beverage Categories</h3>
            <p class="text-xs text-gray-500">Organize and sort product categories on your digital storefront</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="bg-coffee-900 hover:bg-amberGold-600 text-cream-100 font-bold text-xs px-5 py-2.5 rounded-full transition shadow flex items-center gap-1.5">
            <i class="fa-solid fa-plus text-xs"></i> Add New Category
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs text-gray-700">
            <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                <tr>
                    <th class="py-3.5 px-4">Order</th>
                    <th class="py-3.5 px-4">Icon & Name</th>
                    <th class="py-3.5 px-4">Slug</th>
                    <th class="py-3.5 px-4">Description</th>
                    <th class="py-3.5 px-4">Products</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($categories as $category)
                <tr class="hover:bg-cream-50/50 transition">
                    <td class="py-3.5 px-4 font-mono font-bold text-gray-500">{{ $category->sort_order }}</td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-cream-100 text-coffee-800 flex items-center justify-center text-sm shadow-inner">
                                <i class="fa-solid {{ $category->icon ?? 'fa-mug-saucer' }}"></i>
                            </div>
                            <span class="font-bold text-gray-900">{{ $category->name }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-4 font-mono text-gray-500">{{ $category->slug }}</td>
                    <td class="py-3.5 px-4 text-gray-600 max-w-xs truncate">{{ $category->description ?? '—' }}</td>
                    <td class="py-3.5 px-4">
                        <span class="bg-cream-200 text-coffee-900 font-bold text-[10px] px-2.5 py-0.5 rounded-full">
                            {{ $category->products_count }} items
                        </span>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $category->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-amberGold-500 hover:text-white transition" title="Edit">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete this category? Associated products may be affected.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg bg-gray-100 hover:bg-rose-600 hover:text-white transition text-gray-500" title="Delete">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection
