@extends('layouts.admin')

@section('title', 'Customer Profile: ' . $customer->name . ' | Coffee Haven Admin')
@section('page_title', 'Customer: ' . $customer->name)

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 rounded-full bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-800 transition">
            &larr; Back to Directory
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left 4 cols: Customer Info Card -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm text-center space-y-4">
            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-4 border-cream-200 shadow-md">
                @if($customer->avatar)
                    <img src="{{ $customer->avatar }}" alt="" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-coffee-900 text-white font-serif font-bold text-3xl flex items-center justify-center">
                        {{ substr($customer->name, 0, 1) }}
                    </div>
                @endif
            </div>

            <div>
                <h3 class="font-serif font-bold text-xl text-gray-900">{{ $customer->name }}</h3>
                <p class="text-xs text-gray-500">{{ $customer->email }}</p>
                <p class="text-xs text-gray-700 mt-1">{{ $customer->phone ?? 'No phone specified' }}</p>
            </div>

            <div class="pt-4 border-t border-gray-100 text-left text-xs space-y-2">
                <p><strong>Primary Address:</strong> {{ $customer->address ?? 'Not recorded' }}</p>
                <p><strong>Member Since:</strong> {{ $customer->created_at->format('F d, Y') }}</p>
                <p><strong>Total Orders:</strong> {{ $customer->orders->count() }}</p>
                <p><strong>Total Reservations:</strong> {{ $customer->reservations->count() }}</p>
            </div>

            <form action="{{ route('admin.customers.toggle', $customer->id) }}" method="POST" class="pt-2">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-xl font-bold text-xs {{ $customer->is_active ? 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' }}">
                    {{ $customer->is_active ? 'Suspend Account' : 'Activate Account' }}
                </button>
            </form>
        </div>

        <!-- Right 8 cols: Order History & Reservations -->
        <div class="lg:col-span-8 space-y-6">
            
            <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm">
                <h4 class="font-serif font-bold text-lg text-gray-900 mb-4">Order History ({{ $customer->orders->count() }})</h4>
                
                @if($customer->orders->isEmpty())
                <p class="text-xs text-gray-500">No orders placed by this customer yet.</p>
                @else
                <div class="divide-y divide-gray-100 text-xs">
                    @foreach($customer->orders as $ord)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <span class="font-mono font-bold text-gray-900">{{ $ord->order_number }}</span>
                            <span class="text-gray-500 ml-2">{{ $ord->created_at->format('M d, Y') }}</span>
                            <span class="text-[10px] font-bold uppercase ml-2 px-2 py-0.5 rounded bg-gray-100">{{ $ord->order_status }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-bold text-gray-900">{{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($ord->total_amount, 2) }}</span>
                            <a href="{{ route('admin.orders.show', $ord->id) }}" class="text-amberGold-600 font-bold hover:underline">View</a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm">
                <h4 class="font-serif font-bold text-lg text-gray-900 mb-4">Table Reservations ({{ $customer->reservations->count() }})</h4>
                
                @if($customer->reservations->isEmpty())
                <p class="text-xs text-gray-500">No reservations placed by this customer yet.</p>
                @else
                <div class="divide-y divide-gray-100 text-xs">
                    @foreach($customer->reservations as $res)
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <span class="font-mono font-bold text-gray-900">{{ $res->reservation_code }}</span>
                            <span class="text-gray-600 ml-2">{{ $res->reservation_date->format('M d, Y') }} at {{ date('h:i A', strtotime($res->reservation_time)) }}</span>
                            <span class="text-gray-500 ml-2">({{ $res->guest_count }} guests)</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-cream-100 text-coffee-800">{{ $res->status }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>

    </div>

</div>

@endsection
