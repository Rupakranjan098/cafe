@extends('layouts.admin')

@section('title', 'Social Media Settings | Coffee Haven Admin')
@section('page_title', 'Social Media Integrations')

@section('content')

<div class="max-w-2xl mx-auto py-6">
    <div class="bg-white rounded-3xl p-8 border border-gray-200/80 shadow-sm space-y-6">
        
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Social Channels</h3>
            <p class="text-xs text-gray-500">Provide direct links to your official brand social channels</p>
        </div>

        <form action="{{ route('admin.settings.socials.update') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1"><i class="fa-brands fa-facebook-f text-blue-600 mr-1.5"></i> Facebook URL</label>
                <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? 'https://facebook.com' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1"><i class="fa-brands fa-instagram text-pink-600 mr-1.5"></i> Instagram Profile URL</label>
                <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? 'https://instagram.com' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1"><i class="fa-brands fa-x-twitter text-black mr-1.5"></i> X / Twitter URL</label>
                <input type="url" name="twitter_url" value="{{ $settings['twitter_url'] ?? 'https://twitter.com' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1"><i class="fa-brands fa-youtube text-red-600 mr-1.5"></i> YouTube Channel</label>
                <input type="url" name="youtube_url" value="{{ $settings['youtube_url'] ?? 'https://youtube.com' }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs px-8 py-2.5 rounded-full transition shadow">
                    Save Social Links
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
