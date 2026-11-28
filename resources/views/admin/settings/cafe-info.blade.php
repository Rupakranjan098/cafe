@extends('layouts.admin')

@section('title', 'Cafe Information & Hours | Coffee Haven Admin')
@section('page_title', 'Cafe Profile, Tax & Operating Hours')

@section('content')

<div class="max-w-4xl mx-auto py-6">
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-200/80 shadow-sm space-y-8">
        
        <div>
            <h3 class="font-serif font-bold text-2xl text-gray-900">Brand Identity & Operations</h3>
            <p class="text-xs text-gray-500">Update cafe address, customer contact lines, delivery fees and weekly hours</p>
        </div>

        <form action="{{ route('admin.settings.cafeInfo.update') }}" method="POST" class="space-y-6">
            @csrf

            <!-- General settings -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Cafe Name *</label>
                    <input type="text" name="cafe_name" value="{{ $settings['cafe_name'] ?? 'Coffee Haven' }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Brand Tagline</label>
                    <input type="text" name="cafe_tagline" value="{{ $settings['cafe_tagline'] ?? 'Your Daily Dose of Comfort' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Customer Care Email</label>
                    <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'hello@coffeehaven.com' }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Direct Phone Number</label>
                    <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '+1 (555) 765-4321' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">WhatsApp Order Desk (Format: CountryCodeNumber)</label>
                    <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '15557654321' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Currency Symbol</label>
                    <input type="text" name="currency_symbol" value="{{ $settings['currency_symbol'] ?? '₹' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Applicable Tax (% GST/VAT)</label>
                    <input type="number" step="0.1" name="tax_percentage" value="{{ $settings['tax_percentage'] ?? '5' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Standard Delivery Fee ({{ $settings['currency_symbol'] ?? '₹' }})</label>
                    <input type="number" step="0.1" name="delivery_fee" value="{{ $settings['delivery_fee'] ?? '40' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Free Delivery Threshold (Order amount above which delivery is free)</label>
                    <input type="number" step="1" name="free_delivery_threshold" value="{{ $settings['free_delivery_threshold'] ?? '500' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Street Address</label>
                    <input type="text" name="address" value="{{ $settings['address'] ?? '742 Evergreen Terrace, Downtown District, New York, NY 10001' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Google Maps Embed URL</label>
                    <input type="text" name="google_maps_embed" value="{{ $settings['google_maps_embed'] ?? '' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>
            </div>

            <!-- Operating Hours Table -->
            <div class="pt-6 border-t border-gray-100">
                <h4 class="font-serif font-bold text-lg text-gray-900 mb-3">Weekly Operating Hours</h4>

                <div class="space-y-3">
                    @foreach($openingHours as $hour)
                    <div class="flex items-center justify-between gap-4 p-3 rounded-2xl bg-gray-50 border border-gray-200 text-xs">
                        <span class="w-28 font-bold text-gray-900">{{ $hour->day_of_week }}</span>
                        
                        <div class="flex items-center gap-2">
                            <label class="text-[10px] text-gray-500 uppercase font-bold">Open:</label>
                            <input type="time" name="hours[{{ $hour->id }}][open_time]" value="{{ $hour->open_time }}" class="px-2 py-1 rounded border border-gray-300">
                        </div>

                        <div class="flex items-center gap-2">
                            <label class="text-[10px] text-gray-500 uppercase font-bold">Close:</label>
                            <input type="time" name="hours[{{ $hour->id }}][close_time]" value="{{ $hour->close_time }}" class="px-2 py-1 rounded border border-gray-300">
                        </div>

                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="checkbox" name="hours[{{ $hour->id }}][is_closed]" value="1" {{ $hour->is_closed ? 'checked' : '' }} class="rounded border-gray-300 text-rose-600">
                            <span class="text-xs font-semibold text-rose-600">Closed</span>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs px-8 py-3 rounded-full transition shadow">
                    Save Cafe Settings
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
