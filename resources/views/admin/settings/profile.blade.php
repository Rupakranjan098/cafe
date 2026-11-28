@extends('layouts.admin')

@section('title', 'Admin Profile | Coffee Haven Admin')
@section('page_title', 'Administrator Account Settings')

@section('content')

<div class="max-w-2xl mx-auto py-6">
    <div class="bg-white rounded-3xl p-8 border border-gray-200/80 shadow-sm space-y-6">
        
        <div>
            <h3 class="font-serif font-bold text-xl text-gray-900">Profile & Security Credentials</h3>
            <p class="text-xs text-gray-500">Update your administrator profile details and manage password security</p>
        </div>

        <form action="{{ route('admin.settings.profile.update') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Admin Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Email Address</label>
                    <input type="email" disabled value="{{ $user->email }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-500 bg-gray-50 cursor-not-allowed">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 space-y-3">
                <h4 class="text-xs font-bold text-gray-900 uppercase">Change Password (Leave blank to keep unchanged)</h4>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Current Password</label>
                    <input type="password" name="current_password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">New Password</label>
                        <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-900">
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-coffee-900 hover:bg-amberGold-600 text-white font-bold text-xs px-8 py-2.5 rounded-full transition shadow">
                    Save Profile Settings
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
