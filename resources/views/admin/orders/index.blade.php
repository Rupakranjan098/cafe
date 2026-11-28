@extends('layouts.admin')

@section('title', 'Order Management | Coffee Haven Admin')
@section('page_title', 'Customer Orders & Kitchen Queue')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Online & Dine-in Orders</h3>
            <p class="text-xs text-gray-500">Real-time order statuses, kitchen preparation tracking and payment audits</p>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Order #, Name..." class="px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500 w-52">
            
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 focus:outline-none">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Prep</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="preparing" {{ request('status') === 'preparing' ? 'selected' : '' }}>Preparing</option>
                <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Ready</option>
                <option value="out_for_delivery" {{ request('status') === 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            <select name="order_type" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 focus:outline-none">
                <option value="">All Fulfillment Types</option>
                <option value="delivery" {{ request('order_type') === 'delivery' ? 'selected' : '' }}>Delivery</option>
                <option value="takeaway" {{ request('order_type') === 'takeaway' ? 'selected' : '' }}>Takeaway</option>
                <option value="dine_in" {{ request('order_type') === 'dine_in' ? 'selected' : '' }}>Dine-In</option>
            </select>

            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold px-3 py-2 rounded-xl transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'order_type']))
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <span class="text-xs text-gray-500">Showing {{ $orders->count() }} of {{ $orders->total() }} total</span>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs text-gray-700">
            <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                <tr>
                    <th class="py-3.5 px-4">Order #</th>
                    <th class="py-3.5 px-4">Customer</th>
                    <th class="py-3.5 px-4">Date / Time</th>
                    <th class="py-3.5 px-4">Type</th>
                    <th class="py-3.5 px-4">Total</th>
                    <th class="py-3.5 px-4">Payment</th>
                    <th class="py-3.5 px-4">Order Status</th>
                    <th class="py-3.5 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($orders as $ord)
                <tr class="hover:bg-cream-50/50 transition">
                    <td class="py-3 px-4 font-mono font-bold text-coffee-950">
                        {{ $ord->order_number }}
                    </td>
                    <td class="py-3 px-4">
                        <p class="font-bold text-gray-900">{{ $ord->customer_name }}</p>
                        <span class="text-[10px] text-gray-500">{{ $ord->customer_phone }}</span>
                    </td>
                    <td class="py-3 px-4 text-gray-600">
                        {{ $ord->created_at->format('M d, Y - h:i A') }}
                    </td>
                    <td class="py-3 px-4">
                        <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full bg-cream-100 text-coffee-800">
                            {{ $ord->order_type }}
                        </span>
                    </td>
                    <td class="py-3 px-4 font-bold text-gray-900 font-mono">
                        {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($ord->total_amount, 2) }}
                    </td>
                    <td class="py-3 px-4">
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full {{ $ord->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $ord->payment_method }} &bull; {{ $ord->payment_status }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ in_array($ord->order_status, ['delivered', 'ready']) ? 'bg-emerald-100 text-emerald-800' : ($ord->order_status === 'pending' ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ str_replace('_', ' ', $ord->order_status) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <a href="{{ route('admin.orders.show', $ord->id) }}" class="inline-flex items-center gap-1.5 bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-[10px] px-3.5 py-1.5 rounded-xl transition shadow-sm">
                            <i class="fa-solid fa-eye text-[10px]"></i> View & Manage
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>

</div>

@endsection
