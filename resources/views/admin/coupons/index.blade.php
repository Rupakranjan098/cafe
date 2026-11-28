@extends('layouts.admin')

@section('title', 'Coupon Management | Coffee Haven Admin')
@section('page_title', 'Discount Coupons & Promotional Codes')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Create Coupon Form (Left 4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-lg text-gray-900 pb-2 border-b border-gray-100">Create New Coupon</h3>

            <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Coupon Code *</label>
                    <input type="text" name="code" required placeholder="e.g. AUTUMN25" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs font-mono uppercase text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Coupon Title *</label>
                    <input type="text" name="title" required placeholder="e.g. 25% Off Specialty Lattes" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Type *</label>
                        <select name="discount_type" class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none">
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Flat ({{ $globalSettings['currency_symbol'] ?? '₹' }})</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Discount Val *</label>
                        <input type="number" step="0.01" name="discount_amount" required placeholder="20" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Min Spend ({{ $globalSettings['currency_symbol'] ?? '₹' }})</label>
                        <input type="number" step="0.01" name="min_spend" placeholder="300" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Max Cap ({{ $globalSettings['currency_symbol'] ?? '₹' }})</label>
                        <input type="number" step="0.01" name="max_discount" placeholder="100" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="isActive" value="1" checked class="rounded border-gray-300 text-coffee-900 focus:ring-amberGold-500">
                    <label for="isActive" class="text-xs font-semibold text-gray-700">Coupon is active for use</label>
                </div>

                <button type="submit" class="w-full bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs py-3 rounded-xl transition shadow">
                    Create Voucher
                </button>
            </form>
        </div>

        <!-- Coupons List (Right 8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h4 class="font-serif font-bold text-base text-gray-900">Active Coupons</h4>
                <span class="text-xs text-gray-500">{{ $coupons->total() }} coupons created</span>
            </div>

            <table class="w-full text-left text-xs text-gray-700">
                <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="py-3 px-4">Code</th>
                        <th class="py-3 px-4">Discount</th>
                        <th class="py-3 px-4">Min Spend</th>
                        <th class="py-3 px-4">Used Count</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Delete</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($coupons as $c)
                    <tr class="hover:bg-cream-50/50 transition">
                        <td class="py-3 px-4">
                            <span class="font-mono font-bold text-gray-900 block">{{ $c->code }}</span>
                            <span class="text-[10px] text-gray-500">{{ $c->title }}</span>
                        </td>
                        <td class="py-3 px-4 font-bold text-emerald-700 font-mono">
                            {{ $c->discount_type === 'percentage' ? $c->discount_amount . '%' : ($globalSettings['currency_symbol'] ?? '₹') . $c->discount_amount }}
                        </td>
                        <td class="py-3 px-4 text-gray-600">
                            {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ $c->min_spend ?? '0' }}
                        </td>
                        <td class="py-3 px-4 font-bold text-gray-900 font-mono">
                            {{ $c->used_count }} times
                        </td>
                        <td class="py-3 px-4">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                {{ $c->is_active ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <form action="{{ route('admin.coupons.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Delete coupon {{ $c->code }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg bg-gray-100 hover:bg-rose-600 hover:text-white transition text-gray-500">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4 border-t border-gray-100">
                {{ $coupons->links() }}
            </div>
        </div>

    </div>

</div>

@endsection
