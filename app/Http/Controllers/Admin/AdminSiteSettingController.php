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

            // SEO & Webmaster Suite
            'seo_meta_title_bn',
            'seo_meta_title_en',
            'seo_meta_title_separator',
            'seo_meta_description_bn',
            'seo_meta_description_en',
            'seo_meta_keywords_bn',
            'seo_meta_keywords_en',
            'seo_canonical_url',
            'seo_author',
            'seo_publisher',
            'seo_robots',
            'seo_og_title',
            'seo_og_description',
            'seo_og_type',
            'seo_twitter_card',
            'seo_twitter_handle',
            'seo_twitter_title',
            'seo_twitter_description',
            'seo_google_verification',
            'seo_bing_verification',
            'seo_pinterest_verification',
            'seo_yandex_verification',
            'seo_google_analytics_id',
            'seo_gtm_id',
            'seo_custom_head_scripts',
            'seo_custom_footer_scripts',

            // Global Theme & Template Customization
            'theme_primary_color',
            'theme_accent_color',
            'theme_accent_secondary',
            'theme_surface_color',
            'theme_header_style',
            'theme_container_width',
            'theme_border_radius',
            'theme_announcement_enabled',
            'theme_announcement_text_bn',
            'theme_announcement_text_en',
            'theme_announcement_link',
            'theme_announcement_btn_text',
            'theme_announcement_bg',
            'theme_floating_widget_enabled',
            'theme_floating_whatsapp',
            'theme_floating_telegram',
            'theme_back_to_top',
            'custom_css_global',
            'custom_js_global',

            // Email Branding Customization
            'mail_branding_primary_color',
            'mail_branding_accent_color',
            'mail_branding_header_title',
            'mail_branding_header_subtitle',
            'mail_branding_footer_text',
            'mail_branding_copyright',
            'mail_branding_help_phone',
            'mail_branding_support_email',
            'mail_branding_social_facebook',
            'mail_branding_social_youtube',
            'mail_branding_social_telegram',
            'mail_branding_social_twitter',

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

        // SEO OpenGraph default share image handling
        if ($request->hasFile('seo_og_image')) {
            $request->validate([
                'seo_og_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            ]);

            $oldOgImage = SiteSetting::get('seo_og_image');
            if ($oldOgImage && Storage::disk('public')->exists($oldOgImage)) {
                Storage::disk('public')->delete($oldOgImage);
            }

            $path = $request->file('seo_og_image')->store('settings', 'public');
            SiteSetting::set('seo_og_image', $path);
        } elseif ($request->boolean('remove_seo_og_image')) {
            $oldOgImage = SiteSetting::get('seo_og_image');
            if ($oldOgImage && Storage::disk('public')->exists($oldOgImage)) {
                Storage::disk('public')->delete($oldOgImage);
            }
            SiteSetting::set('seo_og_image', null);
        }

        // Email Branding Header Logo
        if ($request->hasFile('mail_branding_logo')) {
            $request->validate([
                'mail_branding_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:4096',
            ]);

            $oldMailLogo = SiteSetting::get('mail_branding_logo');
            if ($oldMailLogo && Storage::disk('public')->exists($oldMailLogo)) {
                Storage::disk('public')->delete($oldMailLogo);
            }

            $path = $request->file('mail_branding_logo')->store('settings', 'public');
            SiteSetting::set('mail_branding_logo', $path);
        } elseif ($request->boolean('remove_mail_branding_logo')) {
            $oldMailLogo = SiteSetting::get('mail_branding_logo');
            if ($oldMailLogo && Storage::disk('public')->exists($oldMailLogo)) {
                Storage::disk('public')->delete($oldMailLogo);
            }
            SiteSetting::set('mail_branding_logo', null);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'ওয়েবসাইটের সেটিংস, এসইও ও গ্লোবাল টেমপ্লেট ডিজাইন সফলভাবে সংরক্ষিত হয়েছে (All settings saved successfully).');
    }
}
