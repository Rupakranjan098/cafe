<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeSetting;
use App\Models\OpeningHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingController extends Controller
{
    public function cafeInfo()
    {
        $settings = CafeSetting::all()->pluck('value', 'key');
        $openingHours = OpeningHour::all();
        return view('admin.settings.cafe-info', compact('settings', 'openingHours'));
    }

    public function updateCafeInfo(Request $request)
    {
        $fields = [
            'cafe_name', 'cafe_tagline', 'cafe_description', 'contact_email',
            'contact_phone', 'whatsapp_number', 'address', 'currency_symbol',
            'tax_percentage', 'delivery_fee', 'free_delivery_threshold', 'google_maps_embed'
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                CafeSetting::set($field, $request->input($field), 'general');
            }
        }

        // Handle opening hours updates
        if ($request->has('hours')) {
            foreach ($request->hours as $id => $hourData) {
                $hour = OpeningHour::find($id);
                if ($hour) {
                    $hour->open_time = $hourData['open_time'] ?? null;
                    $hour->close_time = $hourData['close_time'] ?? null;
                    $hour->is_closed = isset($hourData['is_closed']);
                    $hour->notes = $hourData['notes'] ?? null;
                    $hour->save();
                }
            }
        }

        return back()->with('success', 'Cafe information and hours updated successfully!');
    }

    public function cms()
    {
        $settings = CafeSetting::all()->pluck('value', 'key');
        return view('admin.settings.cms', compact('settings'));
    }

    public function updateCms(Request $request)
    {
        $fields = [
            'announcement_bar_text',
            'announcement_bar_active',
            'google_search_console_code',
            'google_analytics_id',
            'meta_keywords',
        ];
        foreach ($fields as $field) {
            CafeSetting::set($field, $request->input($field, ''), 'cms');
        }

        return back()->with('success', 'Website CMS and SEO webmaster settings updated successfully!');
    }

    public function socials()
    {
        $settings = CafeSetting::all()->pluck('value', 'key');
        return view('admin.settings.socials', compact('settings'));
    }

    public function updateSocials(Request $request)
    {
        $fields = ['facebook_url', 'instagram_url', 'twitter_url', 'youtube_url'];
        foreach ($fields as $field) {
            CafeSetting::set($field, $request->input($field, ''), 'socials');
        }

        return back()->with('success', 'Social media URLs updated!');
    }

    public function profile()
    {
        $user = auth()->user();
        return view('admin.settings.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'current_password' => 'required|current_password',
                'password' => ['confirmed', Password::defaults()],
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return back()->with('success', 'Admin profile updated successfully!');
    }
}
