<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSiteSettingController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::all()->pluck('value', 'key');
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $fields = [
            'org_name_bn',
            'org_name_en',
            'org_short_name',
            'tagline_bn',
            'tagline_en',
            'office_address_bn',
            'office_address_en',
            'office_phone',
            'office_email',
            'facebook_url',
            'youtube_url',
            'twitter_url',
            'telegram_url',
            'meta_description_default',
            'map_embed_code',
            'timezone',

            // About Page Dynamic Fields
            'about_header_tagline_bn',
            'about_header_tagline_en',
            'about_title_bn',
            'about_title_en',
            'about_subtitle_bn',
            'about_subtitle_en',
            'about_intro_title_bn',
            'about_intro_title_en',
            'about_intro_body_bn',
            'about_intro_body_en',
            'about_mission_title_bn',
            'about_mission_title_en',
            'about_mission_desc_bn',
            'about_mission_desc_en',
            'about_vision_title_bn',
            'about_vision_title_en',
            'about_vision_desc_bn',
            'about_vision_desc_en',
            'about_program_tagline_bn',
            'about_program_tagline_en',
            'about_program_title_bn',
            'about_program_title_en',
            'about_p1_title_bn',
            'about_p1_title_en',
            'about_p1_desc_bn',
            'about_p1_desc_en',
            'about_p2_title_bn',
            'about_p2_title_en',
            'about_p2_desc_bn',
            'about_p2_desc_en',
            'about_p3_title_bn',
            'about_p3_title_en',
            'about_p3_desc_bn',
            'about_p3_desc_en',
            'about_p4_title_bn',
            'about_p4_title_en',
            'about_p4_desc_bn',
            'about_p4_desc_en',
            'about_p5_title_bn',
            'about_p5_title_en',
            'about_p5_desc_bn',
            'about_p5_desc_en',
            'about_district_title_bn',
            'about_district_title_en',
            'about_district_body_bn',
            'about_district_body_en',
        ];

        foreach ($fields as $field) {
            SiteSetting::set($field, $request->input($field));
        }

        if ($request->hasFile('site_logo')) {
            $request->validate([
                'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp,ico|max:4096',
            ]);

            // Delete previous logo if exists
            $oldLogo = SiteSetting::get('site_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $path = $request->file('site_logo')->store('settings', 'public');
            SiteSetting::set('site_logo', $path);
        } elseif ($request->boolean('remove_logo')) {
            $oldLogo = SiteSetting::get('site_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            SiteSetting::set('site_logo', null);
        }

        // Favicon handling
        if ($request->hasFile('site_favicon')) {
            $request->validate([
                'site_favicon' => 'nullable|mimes:ico,png,svg,jpg,jpeg,webp|max:2048',
            ]);

            $oldFavicon = SiteSetting::get('site_favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }

            $path = $request->file('site_favicon')->store('settings', 'public');
            SiteSetting::set('site_favicon', $path);
        } elseif ($request->boolean('remove_favicon')) {
            $oldFavicon = SiteSetting::get('site_favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }
            SiteSetting::set('site_favicon', null);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'ওয়েবসাইটের সেটিংস সফলভাবে সংরক্ষিত হয়েছে (Site settings saved successfully).');
    }
}
