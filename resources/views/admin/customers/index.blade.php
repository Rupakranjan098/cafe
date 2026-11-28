@extends('layouts.admin')

@section('title', 'Customers | Coffee Haven Admin')
@section('page_title', 'Customer Directory')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Registered Cafe Patrons</h3>
            <p class="text-xs text-gray-500">Manage customer accounts, purchase history and loyalty memberships</p>
        </div>

        <form action="{{ route('admin.customers.index') }}" method="GET" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email..." class="px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500 w-56">
            <button type="submit" class="bg-coffee-900 text-white font-bold text-xs px-4 py-2 rounded-xl">Search</button>
            @if(request('search'))
            <a href="{{ route('admin.customers.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>
    </div>

    <!-- Customer Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs text-gray-700">
            <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                <tr>
                    <th class="py-3.5 px-4">Customer</th>
                    <th class="py-3.5 px-4">Contact</th>
                    <th class="py-3.5 px-4">Total Orders</th>
                    <th class="py-3.5 px-4">Reservations</th>
                    <th class="py-3.5 px-4">Joined Date</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($customers as $c)
                <tr class="hover:bg-cream-50/50 transition">
                    <td class="py-3.5 px-4">
                        <div class="flex items-center gap-3">
                            @if($c->avatar)
                                <img src="{{ $c->avatar }}" alt="" class="w-9 h-9 rounded-full object-cover">
                            @else
                                <div class="w-9 h-9 rounded-full bg-coffee-800 text-white font-bold flex items-center justify-center text-xs">
                                    {{ substr($c->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <span class="font-bold text-gray-900 block">{{ $c->name }}</span>
                                <span class="text-[10px] text-gray-500">{{ $c->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-gray-700">
                        {{ $c->phone ?? '—' }}
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="font-bold text-gray-900">{{ $c->orders_count }} orders</span>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="font-bold text-gray-900">{{ $c->reservations_count }} bookings</span>
                    </td>
                    <td class="py-3.5 px-4 text-gray-500">
                        {{ $c->created_at->format('M d, Y') }}
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            {{ $c->is_active ? 'Active' : 'Suspended' }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.customers.show', $c->id) }}" class="p-1.5 rounded-lg bg-gray-100 hover:bg-amberGold-500 hover:text-white transition" title="View Details">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </a>
                            <form action="{{ route('admin.customers.toggle', $c->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="p-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 transition text-gray-600" title="Toggle active status">
                                    <i class="fa-solid fa-power-off text-xs {{ $c->is_active ? 'text-emerald-600' : 'text-rose-600' }}"></i>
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
        {{ $customers->links() }}
    </div>

</div>

@endsection
