@extends('layouts.admin')

@section('title', 'Payment Logs | Coffee Haven Admin')
@section('page_title', 'Transaction Logs & Payment Gateway Audits')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Payment Audit Trail</h3>
            <p class="text-xs text-gray-500">Track all gateway settlements, online payments and cash reconciliations</p>
        </div>

        <form action="{{ route('admin.payments.index') }}" method="GET" class="flex items-center gap-2">
            <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-gray-200 text-xs text-gray-700">
                <option value="">All Payment Statuses</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
            </select>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs text-gray-700">
            <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                <tr>
                    <th class="py-3.5 px-4">Transaction ID</th>
                    <th class="py-3.5 px-4">Associated Order</th>
                    <th class="py-3.5 px-4">Method</th>
                    <th class="py-3.5 px-4">Amount</th>
                    <th class="py-3.5 px-4">Timestamp</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Update Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($payments as $p)
                <tr class="hover:bg-cream-50/50 transition">
                    <td class="py-3.5 px-4 font-mono font-bold text-coffee-900">
                        {{ $p->transaction_id ?? 'TXN-CASH' }}
                    </td>
                    <td class="py-3.5 px-4">
                        @if($p->order)
                        <a href="{{ route('admin.orders.show', $p->order->id) }}" class="font-mono font-bold text-amberGold-600 hover:underline">
                            {{ $p->order->order_number }}
                        </a>
                        <span class="block text-[10px] text-gray-500">{{ $p->order->customer_name }}</span>
                        @else
                        <span class="text-gray-400">Order deleted</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 font-bold uppercase text-gray-800">
                        {{ $p->payment_method }}
                    </td>
                    <td class="py-3.5 px-4 font-bold text-gray-900 font-mono text-sm">
                        {{ $globalSettings['currency_symbol'] ?? '₹' }}{{ number_format($p->amount, 2) }}
                    </td>
                    <td class="py-3.5 px-4 text-gray-500">
                        {{ $p->created_at->format('M d, Y - h:i A') }}
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="text-[10px] font-bold uppercase px-2.5 py-0.5 rounded-full {{ $p->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : ($p->status === 'failed' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                            {{ $p->status }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <form action="{{ route('admin.payments.updateStatus', $p->id) }}" method="POST" class="inline">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg border border-gray-200 text-xs font-bold text-gray-800">
                                <option value="pending" {{ $p->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ $p->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="failed" {{ $p->status === 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ $p->status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $payments->links() }}
    </div>

</div>

@endsection
