@extends('layouts.admin')

@section('title', 'Website CMS | Coffee Haven Admin')
@section('page_title', 'Announcement Banner & Content CMS')

@section('content')

<div class="max-w-3xl mx-auto py-6">
    <div class="bg-white rounded-3xl p-8 border border-gray-200/80 shadow-sm space-y-6">
        
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Website Announcement Bar</h3>
            <p class="text-xs text-gray-500">Configure the top notification banner visible across all pages</p>
        </div>

        <form action="{{ route('admin.settings.cms.update') }}" method="POST" class="space-y-6">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Banner Announcement Text</label>
                    <input type="text" name="announcement_bar_text" value="{{ $settings['announcement_bar_text'] ?? '✨ Welcome to our Cafe! Enjoy 20% off with coupon WELCOME20' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="announcement_bar_active" id="barActive" value="1" {{ ($settings['announcement_bar_active'] ?? '1') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-coffee-900">
                    <label for="barActive" class="text-xs font-semibold text-gray-700">Display announcement bar on public storefront</label>
                </div>
            </div>

            <!-- Google Search Console & Webmaster Tools -->
            <div class="pt-6 border-t border-gray-100 space-y-4">
                <div>
                    <h3 class="font-serif font-bold text-lg text-gray-900 flex items-center gap-2">
                        <i class="fa-brands fa-google text-amberGold-600"></i> Google Webmaster & Analytics Setup
                    </h3>
                    <p class="text-xs text-gray-500">Connect Google Search Console, submit your sitemap, and track visitors with Google Analytics GA4</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Google Search Console Verification Code</label>
                    <input type="text" name="google_search_console_code" value="{{ $settings['google_search_console_code'] ?? '' }}" placeholder="e.g. google-site-verification token or code" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 font-mono">
                    <p class="text-[11px] text-gray-400 mt-1">Found in your Google Search Console under Settings &gt; Ownership Verification &gt; HTML tag.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Google Analytics 4 Measurement ID</label>
                    <input type="text" name="google_analytics_id" value="{{ $settings['google_analytics_id'] ?? '' }}" placeholder="e.g. G-XXXXXXXXXX" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900 font-mono">
                    <p class="text-[11px] text-gray-400 mt-1">Tracking ID from Google Analytics 4 (GA4).</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Customer Search Keywords & SEO Meta Keywords</label>
                    <input type="text" name="meta_keywords" value="{{ $settings['meta_keywords'] ?? 'coffee shop, cafe near me, artisan coffee, fresh brew, espresso, cappuccino, table reservation, breakfast' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                    <p class="text-[11px] text-gray-400 mt-1">Comma-separated keywords customers use when searching for your cafe.</p>
                </div>

                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200 text-xs space-y-2">
                    <div class="font-bold text-gray-800">Webmaster Quick Links:</div>
                    <div class="flex flex-wrap gap-4 text-amberGold-600 font-medium">
                        <a href="{{ url('/sitemap.xml') }}" target="_blank" class="hover:underline flex items-center gap-1">
                            <i class="fa-solid fa-sitemap"></i> View XML Sitemap: <code>/sitemap.xml</code>
                        </a>
                        <a href="{{ url('/robots.txt') }}" target="_blank" class="hover:underline flex items-center gap-1">
                            <i class="fa-solid fa-robot"></i> View Robots.txt: <code>/robots.txt</code>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs px-8 py-2.5 rounded-full transition shadow">
                    Save CMS & SEO Settings
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
