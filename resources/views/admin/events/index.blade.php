@extends('layouts.admin')

@section('title', 'Events Management | Coffee Haven Admin')
@section('page_title', 'Live Events & Workshop Calendar')

@section('content')

<div class="space-y-6 pt-4">
    
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Create Event (4 cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-200/80 shadow-sm space-y-4">
            <h3 class="font-serif font-bold text-lg text-gray-900 pb-2 border-b border-gray-100">Schedule New Event</h3>

            <form action="{{ route('admin.events.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Event Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Master Latte Art Workshop" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-amberGold-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Date *</label>
                        <input type="date" name="event_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Start Time *</label>
                        <input type="time" name="start_time" required value="18:00" class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-900">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Location *</label>
                        <input type="text" name="location" value="Main Cafe Garden Lounge" class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Entry Fee ({{ $globalSettings['currency_symbol'] ?? '₹' }})</label>
                        <input type="number" step="0.01" name="entry_fee" value="0.00" class="w-full px-3 py-2 rounded-xl border border-gray-200 text-xs text-gray-900">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Poster Image URL</label>
                    <input type="url" name="image_path" placeholder="https://images.unsplash.com/..." class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Event Description *</label>
                    <textarea name="description" rows="3" required placeholder="Event agenda, guest performer, included treats..." class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900"></textarea>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="isActive" value="1" checked class="rounded border-gray-300 text-coffee-900">
                    <label for="isActive" class="text-xs font-semibold text-gray-700">Publish event immediately</label>
                </div>

                <button type="submit" class="w-full bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs py-3 rounded-xl transition shadow">
                    Schedule Event
                </button>
            </form>
        </div>

        <!-- Events List (8 cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-gray-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <h4 class="font-serif font-bold text-base text-gray-900">Upcoming Events</h4>
                <span class="text-xs text-gray-500">{{ $events->total() }} events</span>
            </div>

            <table class="w-full text-left text-xs text-gray-700">
                <thead class="bg-gray-50 text-[10px] uppercase font-bold text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="py-3 px-4">Event Details</th>
                        <th class="py-3 px-4">Date & Time</th>
                        <th class="py-3 px-4">Location</th>
                        <th class="py-3 px-4">Entry Fee</th>
                        <th class="py-3 px-4 text-right">Delete</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($events as $ev)
                    <tr class="hover:bg-cream-50/50 transition">
                        <td class="py-3 px-4">
                            <span class="font-bold text-gray-900 block">{{ $ev->title }}</span>
                            <span class="text-[10px] text-gray-500 line-clamp-1">{{ $ev->description }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="font-bold text-gray-900 block">{{ $ev->event_date->format('M d, Y') }}</span>
                            <span class="text-[10px] text-gray-500">{{ date('h:i A', strtotime($ev->start_time)) }}</span>
                        </td>
                        <td class="py-3 px-4 text-gray-600">{{ $ev->location }}</td>
                        <td class="py-3 px-4 font-mono font-bold text-gray-900">
                            {{ $ev->entry_fee == 0 ? 'FREE' : ($globalSettings['currency_symbol'] ?? '₹') . number_format($ev->entry_fee, 0) }}
                        </td>
                        <td class="py-3 px-4 text-right">
                            <form action="{{ route('admin.events.destroy', $ev->id) }}" method="POST" onsubmit="return confirm('Remove event?')">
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
                {{ $events->links() }}
            </div>
        </div>

    </div>

</div>

@endsection
