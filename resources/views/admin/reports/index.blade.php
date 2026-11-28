@extends('layouts.admin')

@section('title', 'Analytics & Reports | Coffee Haven Admin')
@section('page_title', 'Business Intelligence & Sales Reports')

@section('content')

<div class="space-y-6 pt-4">
    
    <!-- KPI Summary Row -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        
        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm">
            <span class="text-xs uppercase font-bold text-gray-500 block">Total Lifetime Sales</span>
            <span class="font-serif font-bold text-3xl text-coffee-950 mt-1 block">
                {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($salesSummary->total_revenue ?? 0, 2) }}
            </span>
            <span class="text-[11px] text-emerald-600 font-bold block mt-1">Across {{ $salesSummary->total_orders ?? 0 }} paid orders</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm">
            <span class="text-xs uppercase font-bold text-gray-500 block">Average Order Value (AOV)</span>
            <span class="font-serif font-bold text-3xl text-coffee-950 mt-1 block">
                {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($salesSummary->average_order_value ?? 0, 2) }}
            </span>
            <span class="text-[11px] text-gray-500 block mt-1">Per transaction average</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm">
            <span class="text-xs uppercase font-bold text-gray-500 block">Table Reservation Bookings</span>
            <div class="flex items-center gap-2 mt-2">
                @foreach($reservationsStats as $rs)
                <span class="text-xs font-bold px-2.5 py-1 rounded-xl bg-cream-100 text-coffee-900">
                    {{ ucfirst($rs->status) }}: {{ $rs->count }}
                </span>
                @endforeach
            </div>
        </div>

    </div>

    <!-- Top Selling Dishes Analysis -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/80 shadow-sm">
        <h3 class="font-serif font-bold text-xl text-gray-900 mb-6">Top 10 High Volume Products</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-700">
                <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="py-3 px-4">Rank</th>
                        <th class="py-3 px-4">Product Name</th>
                        <th class="py-3 px-4">Units Sold</th>
                        <th class="py-3 px-4">Gross Revenue Generated</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topSellingProducts as $index => $item)
                    <tr class="hover:bg-cream-50/50 transition">
                        <td class="py-3.5 px-4 font-bold text-coffee-900 font-mono">#{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4 font-bold text-gray-900">{{ $item->product_name }}</td>
                        <td class="py-3.5 px-4 font-mono font-bold text-gray-800">{{ $item->units_sold }} units</td>
                        <td class="py-3.5 px-4 font-mono font-bold text-emerald-700 text-sm">
                            {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($item->total_sales, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-400">No sales transactions logged yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
