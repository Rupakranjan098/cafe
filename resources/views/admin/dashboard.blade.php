@extends('layouts.admin')

@section('title', 'Admin Dashboard | ' . ($globalSettings['cafe_name'] ?? 'Coffee Haven'))
@section('page_title', 'Executive Operations Dashboard')

@section('content')

<div class="space-y-8 pt-4">
    
    <!-- Top KPI Stats (6 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        
        <!-- Total Revenue -->
        <div class="bg-white rounded-3xl p-5 border border-gray-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Total Revenue</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="font-serif font-bold text-2xl text-gray-900 block">
                    {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($totalRevenue, 2) }}
                </span>
                <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1 mt-0.5">
                    <i class="fa-solid fa-arrow-trend-up"></i> Lifetime Net Paid
                </span>
            </div>
        </div>

        <!-- Today Sales -->
        <div class="bg-white rounded-3xl p-5 border border-gray-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Today's Sales</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amberGold-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-cash-register"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="font-serif font-bold text-2xl text-gray-900 block">
                    {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($todaySales, 2) }}
                </span>
                <span class="text-[10px] text-gray-500 font-medium block mt-0.5">Today's settled orders</span>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white rounded-3xl p-5 border border-gray-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Total Orders</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="font-serif font-bold text-2xl text-gray-900 block">{{ $totalOrders }}</span>
                <span class="text-[10px] text-gray-500 font-medium block mt-0.5">All customer orders</span>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white rounded-3xl p-5 border border-gray-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Pending Orders</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-clock"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="font-serif font-bold text-2xl {{ $pendingOrders > 0 ? 'text-rose-600' : 'text-gray-900' }} block">
                    {{ $pendingOrders }}
                </span>
                <span class="text-[10px] text-rose-600 font-bold block mt-0.5">Awaiting Kitchen Prep</span>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="bg-white rounded-3xl p-5 border border-gray-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Customers</span>
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="font-serif font-bold text-2xl text-gray-900 block">{{ $totalCustomers }}</span>
                <span class="text-[10px] text-gray-500 font-medium block mt-0.5">Registered accounts</span>
            </div>
        </div>

        <!-- Reservations -->
        <div class="bg-white rounded-3xl p-5 border border-gray-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Reservations</span>
                <div class="w-8 h-8 rounded-xl bg-cream-200 text-coffee-800 flex items-center justify-center text-sm">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="font-serif font-bold text-2xl text-gray-900 block">{{ $totalReservations }}</span>
                <span class="text-[10px] text-gray-500 font-medium block mt-0.5">Tables booked</span>
            </div>
        </div>

    </div>

    <!-- Chart & Bestsellers Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Monthly Revenue Chart (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-serif font-bold text-lg text-gray-900">Revenue Performance</h3>
                    <p class="text-xs text-gray-500">Monthly cafe gross sales across past months</p>
                </div>
                <span class="text-xs font-bold text-amberGold-600 bg-cream-100 px-3 py-1 rounded-full">
                    Currency: {{ $globalSettings['currency_code'] ?? 'INR' }}
                </span>
            </div>

            <div class="h-64 sm:h-72">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Best Selling Dishes (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-serif font-bold text-lg text-gray-900 mb-1">Top Best Sellers</h3>
                <p class="text-xs text-gray-500 mb-4">Most popular orders among cafe patrons</p>

                <div class="space-y-3">
                    @foreach($bestsellers as $best)
                    <div class="flex items-center justify-between text-xs p-2.5 rounded-2xl bg-cream-50 hover:bg-cream-100 transition border border-coffee-100/50">
                        <div class="flex items-center gap-3">
                            <img src="{{ $best->image }}" alt="" class="w-10 h-10 rounded-xl object-cover">
                            <div>
                                <h4 class="font-bold text-gray-900 truncate max-w-[140px]">{{ $best->name }}</h4>
                                <span class="text-[10px] text-gray-500">{{ $best->category->name }}</span>
                            </div>
                        </div>
                        <span class="font-bold text-gray-900 font-mono">
                            {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($best->effective_price, 0) }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100 text-center">
                <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-coffee-800 hover:text-amberGold-600 transition">
                    View Full Product Inventory &rarr;
                </a>
            </div>
        </div>

    </div>

    <!-- Recent Orders & Recent Reservations Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Recent Orders (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-serif font-bold text-lg text-gray-900">Recent Customer Orders</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-amberGold-600 hover:underline">View All</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-700">
                    <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                        <tr>
                            <th class="py-3 px-3">Order #</th>
                            <th class="py-3 px-3">Customer</th>
                            <th class="py-3 px-3">Amount</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentOrders as $ro)
                        <tr class="hover:bg-cream-50/50 transition">
                            <td class="py-3 px-3 font-mono font-bold text-coffee-900">{{ $ro->order_number }}</td>
                            <td class="py-3 px-3">
                                <p class="font-bold text-gray-900">{{ $ro->customer_name }}</p>
                                <span class="text-[10px] text-gray-500">{{ $ro->order_type }}</span>
                            </td>
                            <td class="py-3 px-3 font-bold text-gray-900">
                                {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($ro->total_amount, 2) }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="text-[9px] font-bold uppercase px-2 py-0.5 rounded-full {{ in_array($ro->order_status, ['delivered', 'ready']) ? 'bg-emerald-100 text-emerald-800' : ($ro->order_status === 'pending' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ str_replace('_', ' ', $ro->order_status) }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <a href="{{ route('admin.orders.show', $ro->id) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-amberGold-500 hover:text-white transition" title="View details">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Reservations (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-serif font-bold text-lg text-gray-900">Upcoming Reservations</h3>
                <a href="{{ route('admin.reservations.index') }}" class="text-xs font-bold text-amberGold-600 hover:underline">View All</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-700">
                    <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                        <tr>
                            <th class="py-3 px-3">Code</th>
                            <th class="py-3 px-3">Guest & Time</th>
                            <th class="py-3 px-3">Table</th>
                            <th class="py-3 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentReservations as $rr)
                        <tr class="hover:bg-cream-50/50 transition">
                            <td class="py-3 px-3 font-mono font-bold text-coffee-900">{{ $rr->reservation_code }}</td>
                            <td class="py-3 px-3">
                                <p class="font-bold text-gray-900">{{ $rr->customer_name }} ({{ $rr->guest_count }}p)</p>
                                <span class="text-[10px] text-gray-500">{{ $rr->reservation_date->format('M d') }} - {{ date('h:i A', strtotime($rr->reservation_time)) }}</span>
                            </td>
                            <td class="py-3 px-3 font-semibold text-amberGold-600">
                                {{ $rr->table->table_number ?? 'Auto' }}
                            </td>
                            <td class="py-3 px-3">
                                <span class="text-[9px] font-bold uppercase px-2 py-0.5 rounded-full {{ $rr->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $rr->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        // Sample fallback labels if fresh database
        const months = ['Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const values = [24500, 31200, 28900, 42100, 56300, 68400];

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Revenue (₹)',
                    data: values,
                    borderColor: '#C48B47',
                    backgroundColor: 'rgba(196, 139, 71, 0.12)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#2C1810',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
