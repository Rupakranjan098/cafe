@extends('layouts.admin')

@section('title', 'Reviews & Feedback | Coffee Haven Admin')
@section('page_title', 'Customer Reviews & Moderation')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="flex items-center justify-between">
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Guest Ratings & Reviews</h3>
            <p class="text-xs text-gray-500">Moderate customer reviews before or after publishing to the storefront</p>
        </div>
        <span class="text-xs text-gray-500">{{ $reviews->total() }} total reviews</span>
    </div>

    <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs text-gray-700">
            <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                <tr>
                    <th class="py-3 px-4">Customer</th>
                    <th class="py-3 px-4">Product / Item</th>
                    <th class="py-3 px-4">Rating</th>
                    <th class="py-3 px-4">Review Content</th>
                    <th class="py-3 px-4">Date</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($reviews as $r)
                <tr class="hover:bg-cream-50/50 transition">
                    <td class="py-3 px-4 font-bold text-gray-900">{{ $r->user->name ?? 'Guest' }}</td>
                    <td class="py-3 px-4 text-coffee-800 font-semibold">{{ $r->product->name ?? 'Cafe Experience' }}</td>
                    <td class="py-3 px-4">
                        <div class="flex text-amberGold-500 text-[11px]">
                            @for($i = 0; $i < $r->rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </div>
                    </td>
                    <td class="py-3 px-4 max-w-sm">
                        @if($r->title)
                        <p class="font-bold text-gray-900">{{ $r->title }}</p>
                        @endif
                        <p class="text-gray-600 line-clamp-2">{{ $r->comment }}</p>
                    </td>
                    <td class="py-3 px-4 text-gray-500">{{ $r->created_at->format('M d, Y') }}</td>
                    <td class="py-3 px-4">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $r->is_approved ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $r->is_approved ? 'Approved' : 'Pending Review' }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <form action="{{ route('admin.reviews.toggle', $r->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $r->is_approved ? 'bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }}">
                                    {{ $r->is_approved ? 'Unpublish' : 'Approve' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.reviews.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Delete review?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg bg-gray-100 hover:bg-rose-600 hover:text-white transition text-gray-500">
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
        {{ $reviews->links() }}
    </div>

</div>

@endsection
