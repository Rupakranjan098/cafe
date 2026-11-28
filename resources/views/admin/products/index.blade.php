@extends('layouts.admin')

@section('title', 'Product Inventory | Coffee Haven Admin')
@section('page_title', 'Product & Beverage Management')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">All Menu Dishes & Brews</h3>
            <p class="text-xs text-gray-500">Manage item pricing, discount campaigns, availability and dietary classifications</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="bg-coffee-900 hover:bg-amberGold-600 text-cream-100 font-bold text-xs px-5 py-2.5 rounded-full transition shadow flex items-center gap-1.5 self-start">
            <i class="fa-solid fa-plus text-xs"></i> Add New Product
        </a>
    </div>

    <!-- Filter & Search Controls -->
    <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." class="px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500 w-48">
            
            <select name="category_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 focus:outline-none">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold px-3 py-2 rounded-xl transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'category_id']))
            <a href="{{ route('admin.products.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <span class="text-xs text-gray-500">Showing {{ $products->count() }} of {{ $products->total() }} items</span>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs text-gray-700">
            <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                <tr>
                    <th class="py-3.5 px-4">Item</th>
                    <th class="py-3.5 px-4">Category</th>
                    <th class="py-3.5 px-4">Diet</th>
                    <th class="py-3.5 px-4">Regular Price</th>
                    <th class="py-3.5 px-4">Offer Price</th>
                    <th class="py-3.5 px-4">Badges</th>
                    <th class="py-3.5 px-4">In Stock</th>
                    <th class="py-3.5 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($products as $prod)
                <tr class="hover:bg-cream-50/50 transition">
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $prod->image }}" alt="" class="w-11 h-11 rounded-xl object-cover bg-cream-100 border border-gray-100 flex-shrink-0">
                            <div>
                                <span class="font-bold text-gray-900 block truncate max-w-[170px]">{{ $prod->name }}</span>
                                <span class="text-[10px] text-gray-500 font-mono">{{ $prod->calories ? $prod->calories . ' kcal' : 'N/A' }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4">
                        <span class="bg-cream-100 text-coffee-800 font-bold text-[10px] px-2.5 py-0.5 rounded-full">
                            {{ $prod->category->name }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $prod->type === 'veg' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                            {{ ucfirst($prod->type) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 font-mono font-medium text-gray-900">
                        {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($prod->price, 2) }}
                    </td>
                    <td class="py-3 px-4 font-mono font-bold text-emerald-700">
                        {{ $prod->discount_price ? ($globalSettings['currency_symbol'] ?? '₹') . number_format($prod->discount_price, 2) : '—' }}
                    </td>
                    <td class="py-3 px-4 space-x-1">
                        @if($prod->is_bestseller)
                        <span class="bg-amber-100 text-amber-800 font-bold text-[9px] px-2 py-0.5 rounded">Bestseller</span>
                        @endif
                        @if($prod->is_featured)
                        <span class="bg-purple-100 text-purple-800 font-bold text-[9px] px-2 py-0.5 rounded">Featured</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $prod->is_available ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $prod->is_available ? 'Available' : 'Out of Stock' }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.products.edit', $prod->id) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-amberGold-500 hover:text-white transition" title="Edit Product">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Remove product {{ $prod->name }}?')">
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

    <div class="mt-4">
        {{ $products->links() }}
    </div>

</div>

@endsection
