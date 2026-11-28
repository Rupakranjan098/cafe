@extends('layouts.admin')

@section('title', 'Table Reservations | Coffee Haven Admin')
@section('page_title', 'Table Bookings & Seating Allocation')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Table Bookings Schedule</h3>
            <p class="text-xs text-gray-500">Manage seating capacity, confirm reservation requests and assign tables</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
        <form action="{{ route('admin.reservations.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <input type="date" name="date" value="{{ request('date') }}" class="px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
            
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-700 focus:outline-none">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold px-3 py-2 rounded-xl transition">
                Filter
            </button>
            @if(request()->hasAny(['date', 'status']))
            <a href="{{ route('admin.reservations.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <span class="text-xs text-gray-500">Showing {{ $reservations->count() }} of {{ $reservations->total() }} total</span>
    </div>

    <!-- Reservations Table -->
    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs text-gray-700">
            <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                <tr>
                    <th class="py-3.5 px-4">Code</th>
                    <th class="py-3.5 px-4">Customer Details</th>
                    <th class="py-3.5 px-4">Date & Time</th>
                    <th class="py-3.5 px-4">Guests</th>
                    <th class="py-3.5 px-4">Table Assigned</th>
                    <th class="py-3.5 px-4">Status & Notes</th>
                    <th class="py-3.5 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($reservations as $res)
                <tr class="hover:bg-cream-50/50 transition">
                    <td class="py-3.5 px-4 font-mono font-bold text-coffee-950">
                        {{ $res->reservation_code }}
                    </td>
                    <td class="py-3.5 px-4">
                        <p class="font-bold text-gray-900">{{ $res->customer_name }}</p>
                        <span class="text-[10px] text-gray-500">{{ $res->customer_phone }} &bull; {{ $res->customer_email }}</span>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="font-bold text-gray-900 block">{{ $res->reservation_date->format('M d, Y') }}</span>
                        <span class="text-[10px] text-gray-500">{{ date('h:i A', strtotime($res->reservation_time)) }}</span>
                    </td>
                    <td class="py-3.5 px-4 font-bold text-gray-900">
                        {{ $res->guest_count }} Guests
                    </td>
                    <td class="py-3.5 px-4">
                        <form action="{{ route('admin.reservations.update', $res->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <select name="table_id" onchange="this.form.submit()" class="px-2 py-1 rounded-lg border border-gray-200 text-xs font-bold text-coffee-950 bg-cream-50">
                                <option value="">Assign Table</option>
                                @foreach($tables as $tbl)
                                <option value="{{ $tbl->id }}" {{ $res->table_id == $tbl->id ? 'selected' : '' }}>
                                    {{ $tbl->table_number }} ({{ $tbl->capacity }}p - {{ $tbl->location }})
                                </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="status" value="{{ $res->status }}">
                        </form>
                    </td>
                    <td class="py-3.5 px-4">
                        <form action="{{ route('admin.reservations.update', $res->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PUT')
                            <select name="status" onchange="this.form.submit()" class="px-2 py-1 rounded-lg border border-gray-200 text-xs font-bold {{ $res->status === 'confirmed' ? 'text-emerald-700 bg-emerald-50' : ($res->status === 'cancelled' ? 'text-rose-700 bg-rose-50' : 'text-amber-700 bg-amber-50') }}">
                                <option value="pending" {{ $res->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $res->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="completed" {{ $res->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="rejected" {{ $res->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="cancelled" {{ $res->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>
                        @if($res->special_requests)
                        <p class="text-[10px] text-gray-500 italic mt-1 truncate max-w-xs" title="{{ $res->special_requests }}">
                            Req: {{ $res->special_requests }}
                        </p>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <form action="{{ route('admin.reservations.destroy', $res->id) }}" method="POST" onsubmit="return confirm('Remove reservation {{ $res->reservation_code }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 rounded-lg bg-gray-100 hover:bg-rose-600 hover:text-white transition text-gray-500" title="Delete">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $reservations->links() }}
    </div>

</div>

@endsection
