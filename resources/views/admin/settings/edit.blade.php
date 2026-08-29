@extends('layouts.admin')

@section('title', 'ওয়েবসাইট সেটিংস, এসইও ও গ্লোবাল টেমপ্লেট ডিজাইন')

@section('content')
<div class="space-y-6 max-w-6xl" x-data="{
    activeTab: 'seo',
    // Live SEO Preview state
    seoTitle: '{{ addslashes(old('seo_meta_title_bn', $settings['seo_meta_title_bn'] ?? ($settings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখা'))) }}',
    seoDesc: '{{ addslashes(old('seo_meta_description_bn', $settings['seo_meta_description_bn'] ?? ($settings['meta_description_default'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখার অফিসিয়াল ওয়েবসাইট।'))) }}',
    seoUrl: '{{ config('app.url') }}',
    // Live Theme state
    primaryColor: '{{ old('theme_primary_color', $settings['theme_primary_color'] ?? '#114575') }}',
    accentColor: '{{ old('theme_accent_color', $settings['theme_accent_color'] ?? '#00B3F1') }}',
    accentSecondary: '{{ old('theme_accent_secondary', $settings['theme_accent_secondary'] ?? '#E93E3F') }}',
    surfaceColor: '{{ old('theme_surface_color', $settings['theme_surface_color'] ?? '#E0F2FE') }}',
    headerStyle: '{{ old('theme_header_style', $settings['theme_header_style'] ?? 'glassmorphism') }}',
    announcementEnabled: {{ old('theme_announcement_enabled', $settings['theme_announcement_enabled'] ?? '0') == '1' ? 'true' : 'false' }},
    announcementText: '{{ addslashes(old('theme_announcement_text_bn', $settings['theme_announcement_text_bn'] ?? 'নোয়াখালী জেলা দক্ষিণ শাখার নতুন সদস্য ফরম ও কার্যক্রম চলমান রয়েছে।')) }}',
    announcementBg: '{{ old('theme_announcement_bg', $settings['theme_announcement_bg'] ?? '#114575') }}',
    floatingWidgetEnabled: {{ old('theme_floating_widget_enabled', $settings['theme_floating_widget_enabled'] ?? '1') == '1' ? 'true' : 'false' }},
    backToTop: {{ old('theme_back_to_top', $settings['theme_back_to_top'] ?? '1') == '1' ? 'true' : 'false' }}
}">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-primary p-6 rounded-xs border border-surface shadow-none">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">ওয়েবসাইট সেটিংস, এসইও ও টেমপ্লেট ডিজাইন</h1>
            <p class="text-sm text-neutral-2 mt-0.5">ওয়েবসাইটের পরিচিতি, সম্পূর্ণ সার্চ ইঞ্জিন অপটিমাইজেশন (SEO), গ্লোবাল থিম ডিজাইন এবং ইমেইল ব্র্যান্ডিং পরিচালনা করুন।</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ url('/') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xs text-xs font-semibold bg-surface hover:bg-surface-alt text-accent transition-colors no-underline">
                <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>ওয়েবসাইট দেখুন</span>
            </a>
            <a href="{{ route('admin.settings.mail') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xs text-xs font-semibold bg-accent hover:bg-on-primary text-primary transition-colors no-underline">
                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span>SMTP মেইল কনফিগারেশন</span>
            </a>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="flex items-center gap-1.5 border-b border-surface overflow-x-auto pb-1">
        <button type="button" @click="activeTab = 'seo'" :class="activeTab === 'seo' ? 'border-accent text-accent font-bold bg-white shadow-xs' : 'border-transparent text-neutral-500 hover:text-accent font-medium'" class="px-4 py-2.5 text-xs sm:text-sm border-b-2 transition-all flex items-center gap-2 whitespace-nowrap rounded-t-xs">
            <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <span>১. সম্পূর্ণ এসইও (SEO & Webmaster)</span>
        </button>

        <button type="button" @click="activeTab = 'theme'" :class="activeTab === 'theme' ? 'border-accent text-accent font-bold bg-white shadow-xs' : 'border-transparent text-neutral-500 hover:text-accent font-medium'" class="px-4 py-2.5 text-xs sm:text-sm border-b-2 transition-all flex items-center gap-2 whitespace-nowrap rounded-t-xs">
            <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
            <span>২. গ্লোবাল টেমপ্লেট ও থিম ডিজাইন</span>
        </button>

        <button type="button" @click="activeTab = 'general'" :class="activeTab === 'general' ? 'border-accent text-accent font-bold bg-white shadow-xs' : 'border-transparent text-neutral-500 hover:text-accent font-medium'" class="px-4 py-2.5 text-xs sm:text-sm border-b-2 transition-all flex items-center gap-2 whitespace-nowrap rounded-t-xs">
            <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            <span>৩. পরিচিতি ও অফিস তথ্য</span>
        </button>

        <button type="button" @click="activeTab = 'mail-branding'" :class="activeTab === 'mail-branding' ? 'border-accent text-accent font-bold bg-white shadow-xs' : 'border-transparent text-neutral-500 hover:text-accent font-medium'" class="px-4 py-2.5 text-xs sm:text-sm border-b-2 transition-all flex items-center gap-2 whitespace-nowrap rounded-t-xs" id="mail-branding">
            <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            <span>৪. ইমেইল ব্র্যান্ডিং</span>
        </button>

        <button type="button" @click="activeTab = 'about'" :class="activeTab === 'about' ? 'border-accent text-accent font-bold bg-white shadow-xs' : 'border-transparent text-neutral-500 hover:text-accent font-medium'" class="px-4 py-2.5 text-xs sm:text-sm border-b-2 transition-all flex items-center gap-2 whitespace-nowrap rounded-t-xs">
            <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span>৫. পরিচিতি পাতা কনটেন্ট</span>
        </button>
    </div>

    <!-- Main Settings Form -->
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- TAB 1: SEO & Webmaster Suite -->
        <div x-show="activeTab === 'seo'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left: Form Fields (2 Cols) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Meta Tags Section -->
                    <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
                        <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"></path></svg>
                            <span>সার্চ ইঞ্জিন মেটা ডাটা (Meta Title, Description & Keywords)</span>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">গ্লোবাল মেটা টাইটেল (বাংলা)</label>
                                <input type="text" name="seo_meta_title_bn" x-model="seoTitle" value="{{ old('seo_meta_title_bn', $settings['seo_meta_title_bn'] ?? ($settings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখা')) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">Global Meta Title (English)</label>
                                <input type="text" name="seo_meta_title_en" value="{{ old('seo_meta_title_en', $settings['seo_meta_title_en'] ?? ($settings['org_name_en'] ?? 'Bangladesh Islami Chhatrashibir, Noakhali District South')) }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">টাইটেল সেপারেটর (Separator)</label>
                                <input type="text" name="seo_meta_title_separator" value="{{ old('seo_meta_title_separator', $settings['seo_meta_title_separator'] ?? '|') }}" placeholder="|" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">লেখক / Author</label>
                                <input type="text" name="seo_author" value="{{ old('seo_author', $settings['seo_author'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">রোবটস ইনডেক্সিং (Robots)</label>
                                <select name="seo_robots" class="w-full text-sm border-surface rounded-xs px-3 py-2 bg-primary focus:ring-accent focus:border-accent">
                                    <option value="index, follow" {{ old('seo_robots', $settings['seo_robots'] ?? 'index, follow') === 'index, follow' ? 'selected' : '' }}>Index, Follow (Recommended)</option>
                                    <option value="noindex, follow" {{ old('seo_robots', $settings['seo_robots'] ?? '') === 'noindex, follow' ? 'selected' : '' }}>Noindex, Follow</option>
                                    <option value="noindex, nofollow" {{ old('seo_robots', $settings['seo_robots'] ?? '') === 'noindex, nofollow' ? 'selected' : '' }}>Noindex, Nofollow</option>
                                </select>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">মেটা ডেসক্রিপশন (বাংলা - রিকমেন্ডেড: ১২০-১৬০ অক্ষর)</label>
                            <textarea name="seo_meta_description_bn" x-model="seoDesc" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('seo_meta_description_bn', $settings['seo_meta_description_bn'] ?? ($settings['meta_description_default'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখার অফিসিয়াল ওয়েবসাইট। সংবাদ, কর্মসূচি, নেতৃত্ব, শাখা পরিচিতি ও প্রকাশনা।')) }}</textarea>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">Meta Description (English)</label>
                            <textarea name="seo_meta_description_en" rows="2" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('seo_meta_description_en', $settings['seo_meta_description_en'] ?? 'Official website of Bangladesh Islami Chhatrashibir Noakhali District South Unit. News, events, publications, and leadership.') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">মেটা কিওয়ার্ডস (বাংলা, কমা দিয়ে আলাদা করুন)</label>
                                <input type="text" name="seo_meta_keywords_bn" value="{{ old('seo_meta_keywords_bn', $settings['seo_meta_keywords_bn'] ?? 'ছাত্রশিবির, নোয়াখালী, ইসলামী ছাত্রশিবির, ছাত্র আন্দোলন, নোয়াখালী দক্ষিণ') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">Meta Keywords (English)</label>
                                <input type="text" name="seo_meta_keywords_en" value="{{ old('seo_meta_keywords_en', $settings['seo_meta_keywords_en'] ?? 'Islami Chhatrashibir, Noakhali, Shibir Noakhali, Student Movement') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">ক্যানোনিক্যাল URL বেস (Canonical URL - ডিফল্ট ফাঁকা রাখলে সাইট URL ব্যবহৃত হবে)</label>
                            <input type="url" name="seo_canonical_url" value="{{ old('seo_canonical_url', $settings['seo_canonical_url'] ?? '') }}" placeholder="https://shibir-noakhali.org.bd" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <!-- Social Media & OpenGraph (OG) Section -->
                    <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
                        <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                            <span>ওপেন গ্রাফ ও সোশ্যাল কার্ড (Facebook / Twitter Share Settings)</span>
                        </h3>

                        <div class="space-y-2">
                            <label class="block text-xs font-semibold text-info">ডিফল্ট সোশ্যাল শেয়ার ব্যানার ইমেজ (OG Image) <span class="text-neutral-2 font-normal">(রেশিও: ১২০০×৬৩০ px, Max: 5MB)</span></label>
                            @if(!empty($settings['seo_og_image']))
                                <div class="flex items-center gap-3 p-2.5 bg-surface/50 border border-surface rounded-xs">
                                    <img src="{{ storage_file_url($settings['seo_og_image']) }}" alt="OG Banner" class="h-16 w-28 object-cover rounded bg-white border border-surface">
                                    <div class="space-y-1">
                                        <span class="text-xs text-info font-medium block">বর্তমান শেয়ার ব্যানার সক্রিয় আছে।</span>
                                        <label class="inline-flex items-center gap-1.5 text-xs text-accent-2 cursor-pointer">
                                            <input type="checkbox" name="remove_seo_og_image" value="1" class="rounded border-surface text-accent-2 focus:ring-accent-2">
                                            <span>বর্তমান ইমেজ মুছে ফেলুন</span>
                                        </label>
                                    </div>
                                </div>
                            @endif
                            <input type="file" name="seo_og_image" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent bg-white">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">Twitter Handle / Username</label>
                                <input type="text" name="seo_twitter_handle" value="{{ old('seo_twitter_handle', $settings['seo_twitter_handle'] ?? '@shibirnoakhali') }}" placeholder="@username" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">Twitter Card Type</label>
                                <select name="seo_twitter_card" class="w-full text-sm border-surface rounded-xs px-3 py-2 bg-primary focus:ring-accent focus:border-accent">
                                    <option value="summary_large_image" {{ old('seo_twitter_card', $settings['seo_twitter_card'] ?? 'summary_large_image') === 'summary_large_image' ? 'selected' : '' }}>summary_large_image (বড় ছবি - Recommended)</option>
                                    <option value="summary" {{ old('seo_twitter_card', $settings['seo_twitter_card'] ?? '') === 'summary' ? 'selected' : '' }}>summary (ছোট আইকন)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Webmaster Tools & Analytics Section -->
                    <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
                        <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            <span>গুগল সার্চ কনসোল ও অ্যানালিটিক্স (Webmaster Verification & Analytics)</span>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">Google Search Console Verification Code</label>
                                <input type="text" name="seo_google_verification" value="{{ old('seo_google_verification', $settings['seo_google_verification'] ?? '') }}" placeholder="google-site-verification token or code" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">Bing Webmaster Verification Code</label>
                                <input type="text" name="seo_bing_verification" value="{{ old('seo_bing_verification', $settings['seo_bing_verification'] ?? '') }}" placeholder="msvalidate.01 token" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">Google Analytics 4 (GA4 ID / Measurement ID)</label>
                                <input type="text" name="seo_google_analytics_id" value="{{ old('seo_google_analytics_id', $settings['seo_google_analytics_id'] ?? '') }}" placeholder="G-XXXXXXXXXX" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">Google Tag Manager (GTM ID)</label>
                                <input type="text" name="seo_gtm_id" value="{{ old('seo_gtm_id', $settings['seo_gtm_id'] ?? '') }}" placeholder="GTM-XXXXXXX" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">কাস্টম হেডার স্ক্রিপ্ট (Custom Header Scripts / Meta tags)</label>
                            <textarea name="seo_custom_head_scripts" rows="2" placeholder="<script>...</script> or <meta ...>" class="w-full font-mono text-xs border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('seo_custom_head_scripts', $settings['seo_custom_head_scripts'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Right: Live Realtime SEO & Social Card Preview (1 Col) -->
                <div class="space-y-6">
                    <!-- Google Search Preview -->
                    <div class="bg-primary border border-surface rounded-xs p-5 space-y-3">
                        <div class="flex items-center gap-2 border-b border-surface pb-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
                            <span class="text-xs font-bold text-info uppercase tracking-wider">গুগল সার্চ প্রিভিউ (Google SERP)</span>
                        </div>

                        <div class="p-3 bg-white rounded border border-neutral-200 text-left space-y-1 shadow-2xs font-sans">
                            <div class="text-[11px] text-neutral-500 flex items-center gap-1 truncate">
                                <span class="font-medium text-neutral-700">{{ parse_url(config('app.url'), PHP_URL_HOST) ?: 'shibir-noakhali.org.bd' }}</span>
                                <span>› home</span>
                            </div>
                            <h4 class="text-base text-[#1a0dab] font-medium leading-snug hover:underline cursor-pointer truncate" x-text="seoTitle || 'ওয়েবসাইট শিরোনাম'"></h4>
                            <p class="text-xs text-[#4d5156] leading-relaxed line-clamp-2" x-text="seoDesc || 'ওয়েবসাইটের মেটা ডেসক্রিপশন এখানে দেখা যাবে।'"></p>
                        </div>
                        <p class="text-[11px] text-neutral-400">গুগলে কেউ আপনার সাইট সার্চ করলে ফলাফল এরকম আকারে প্রদর্শিত হবে।</p>
                    </div>

                    <!-- Social Card Preview -->
                    <div class="bg-primary border border-surface rounded-xs p-5 space-y-3">
                        <div class="flex items-center gap-2 border-b border-surface pb-2">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            <span class="text-xs font-bold text-info uppercase tracking-wider">সোশ্যাল মিডিয়া শেয়ার প্রিভিউ (Social Card)</span>
                        </div>

                        <div class="rounded border border-neutral-300 overflow-hidden bg-white shadow-2xs font-sans">
                            <div class="h-36 bg-neutral-200 flex items-center justify-center overflow-hidden">
                                @if(!empty($settings['seo_og_image']))
                                    <img src="{{ storage_file_url($settings['seo_og_image']) }}" alt="Preview" class="w-full h-full object-cover">
                                @else
                                    <div class="text-center p-4 text-neutral-400">
                                        <svg class="w-8 h-8 mx-auto mb-1 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="text-[11px]">শেয়ার ইমেজ আপলোড করুন</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-3 bg-[#F2F4F7] space-y-1">
                                <div class="text-[10px] text-neutral-500 uppercase tracking-wider">{{ parse_url(config('app.url'), PHP_URL_HOST) ?: 'shibir-noakhali.org.bd' }}</div>
                                <div class="text-xs font-bold text-neutral-800 line-clamp-1" x-text="seoTitle"></div>
                                <div class="text-[11px] text-neutral-600 line-clamp-2" x-text="seoDesc"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Sitemap & Quick Links -->
                    <div class="bg-surface/50 border border-surface rounded-xs p-5 space-y-2.5 text-xs text-info">
                        <div class="font-bold text-accent flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <span>লাইভ এসইও এন্ডপয়েন্টস</span>
                        </div>
                        <ul class="space-y-1 text-neutral-600">
                            <li>• এক্সএমএল সাইটম্যাপ: <a href="{{ route('sitemap') }}" target="_blank" class="text-accent underline font-semibold">/sitemap.xml</a></li>
                            <li>• রোবটস ফাইল: <a href="{{ route('robots') }}" target="_blank" class="text-accent underline font-semibold">/robots.txt</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Global Theme & Template Studio -->
        <div x-show="activeTab === 'theme'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Theme Form (2 Cols) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Color Palette -->
                    <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
                        <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                            <span>ওয়েবসাইট কালার প্যালেট (Brand Color Palette)</span>
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                            <!-- Primary Color -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-info">প্রাইমারি কালার (Primary)</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" x-model="primaryColor" name="theme_primary_color" value="{{ old('theme_primary_color', $settings['theme_primary_color'] ?? '#114575') }}" class="w-9 h-9 rounded cursor-pointer border border-neutral-300">
                                    <input type="text" x-model="primaryColor" class="w-full text-xs font-mono border-surface rounded-xs px-2 py-1.5 uppercase">
                                </div>
                            </div>

                            <!-- Accent Color -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-info">অ্যাকসেন্ট কালার (Accent 1)</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" x-model="accentColor" name="theme_accent_color" value="{{ old('theme_accent_color', $settings['theme_accent_color'] ?? '#00B3F1') }}" class="w-9 h-9 rounded cursor-pointer border border-neutral-300">
                                    <input type="text" x-model="accentColor" class="w-full text-xs font-mono border-surface rounded-xs px-2 py-1.5 uppercase">
                                </div>
                            </div>

                            <!-- Secondary Accent -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-info">হাইলাইট কালার (Accent 2)</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" x-model="accentSecondary" name="theme_accent_secondary" value="{{ old('theme_accent_secondary', $settings['theme_accent_secondary'] ?? '#E93E3F') }}" class="w-9 h-9 rounded cursor-pointer border border-neutral-300">
                                    <input type="text" x-model="accentSecondary" class="w-full text-xs font-mono border-surface rounded-xs px-2 py-1.5 uppercase">
                                </div>
                            </div>

                            <!-- Surface Color -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-info">সারফেস ব্যাকগ্রাউন্ড</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" x-model="surfaceColor" name="theme_surface_color" value="{{ old('theme_surface_color', $settings['theme_surface_color'] ?? '#E0F2FE') }}" class="w-9 h-9 rounded cursor-pointer border border-neutral-300">
                                    <input type="text" x-model="surfaceColor" class="w-full text-xs font-mono border-surface rounded-xs px-2 py-1.5 uppercase">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Header & Layout Styles -->
                    <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
                        <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                            <span>হেডার ও লেআউট স্টাইল (Header & Layout Configuration)</span>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">হেডার স্টাইল (Header Style)</label>
                                <select name="theme_header_style" x-model="headerStyle" class="w-full text-sm border-surface rounded-xs px-3 py-2 bg-primary focus:ring-accent focus:border-accent">
                                    <option value="glassmorphism" {{ old('theme_header_style', $settings['theme_header_style'] ?? 'glassmorphism') === 'glassmorphism' ? 'selected' : '' }}>গ্লাস মরফিজম (Glassmorphic)</option>
                                    <option value="solid-white" {{ old('theme_header_style', $settings['theme_header_style'] ?? '') === 'solid-white' ? 'selected' : '' }}>ক্লিন সলিড হোয়াইট (Solid White)</option>
                                    <option value="deep-navy" {{ old('theme_header_style', $settings['theme_header_style'] ?? '') === 'deep-navy' ? 'selected' : '' }}>ডিপ নেভি ব্লু (Deep Navy)</option>
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">কন্টেইনার সাইজ (Container Width)</label>
                                <select name="theme_container_width" class="w-full text-sm border-surface rounded-xs px-3 py-2 bg-primary focus:ring-accent focus:border-accent">
                                    <option value="boxed" {{ old('theme_container_width', $settings['theme_container_width'] ?? 'boxed') === 'boxed' ? 'selected' : '' }}>স্ট্যান্ডার্ড (Boxed - 1280px)</option>
                                    <option value="wide" {{ old('theme_container_width', $settings['theme_container_width'] ?? '') === 'wide' ? 'selected' : '' }}>প্রশস্ত (Wide - 1440px)</option>
                                    <option value="full" {{ old('theme_container_width', $settings['theme_container_width'] ?? '') === 'full' ? 'selected' : '' }}>ফুল স্ক্রিন (Fluid)</option>
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">কার্ড কর্নার রাউন্ডিং (Card Radius)</label>
                                <select name="theme_border_radius" class="w-full text-sm border-surface rounded-xs px-3 py-2 bg-primary focus:ring-accent focus:border-accent">
                                    <option value="modern" {{ old('theme_border_radius', $settings['theme_border_radius'] ?? 'modern') === 'modern' ? 'selected' : '' }}>মডার্ন রাউন্ডেড (12px)</option>
                                    <option value="sharp" {{ old('theme_border_radius', $settings['theme_border_radius'] ?? '') === 'sharp' ? 'selected' : '' }}>শার্প / মিনিমাল (0px)</option>
                                    <option value="rounded" {{ old('theme_border_radius', $settings['theme_border_radius'] ?? '') === 'rounded' ? 'selected' : '' }}>সফট কার্ভ (20px)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Top Announcement Bar -->
                    <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-surface pb-2">
                            <h3 class="font-display text-base font-bold text-accent flex items-center gap-2">
                                <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                                <span>শীর্ষ নোটিশ ও অ্যানাউন্সমেন্ট বার (Top Announcement Bar)</span>
                            </h3>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="theme_announcement_enabled" value="0">
                                <input type="checkbox" name="theme_announcement_enabled" value="1" x-model="announcementEnabled" class="sr-only peer" {{ old('theme_announcement_enabled', $settings['theme_announcement_enabled'] ?? '0') == '1' ? 'checked' : '' }}>
                                <div class="w-9 h-5 bg-neutral-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-neutral-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div>
                                <span class="ml-2 text-xs font-semibold text-info" x-text="announcementEnabled ? 'সক্রিয়' : 'নিষ্ক্রিয়'"></span>
                            </label>
                        </div>

                        <div class="space-y-4" x-show="announcementEnabled" x-transition>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <label class="block text-xs font-semibold text-info">অ্যানাউন্সমেন্ট টেক্সট (বাংলা)</label>
                                    <input type="text" name="theme_announcement_text_bn" x-model="announcementText" value="{{ old('theme_announcement_text_bn', $settings['theme_announcement_text_bn'] ?? '') }}" placeholder="বিশেষ বিজ্ঞপ্তি বা আপডেট বার্তা..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-xs font-semibold text-info">Announcement Text (English)</label>
                                    <input type="text" name="theme_announcement_text_en" value="{{ old('theme_announcement_text_en', $settings['theme_announcement_text_en'] ?? '') }}" placeholder="Special announcement or update notice..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="space-y-1">
                                    <label class="block text-xs font-semibold text-info">অ্যাকশন বাটন টেক্সট</label>
                                    <input type="text" name="theme_announcement_btn_text" value="{{ old('theme_announcement_btn_text', $settings['theme_announcement_btn_text'] ?? 'বিস্তারিত দেখুন') }}" placeholder="বিস্তারিত দেখুন" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-xs font-semibold text-info">অ্যাকশন বাটন লিংক (URL)</label>
                                    <input type="text" name="theme_announcement_link" value="{{ old('theme_announcement_link', $settings['theme_announcement_link'] ?? '') }}" placeholder="/news or https://..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-xs font-semibold text-info">ব্যাকগ্রাউন্ড কালার</label>
                                    <div class="flex items-center gap-2">
                                        <input type="color" x-model="announcementBg" name="theme_announcement_bg" value="{{ old('theme_announcement_bg', $settings['theme_announcement_bg'] ?? '#114575') }}" class="w-9 h-9 rounded cursor-pointer border border-neutral-300">
                                        <input type="text" x-model="announcementBg" class="w-full text-xs font-mono border-surface rounded-xs px-2 py-1.5 uppercase">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Widgets & Tools -->
                    <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
                        <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                            <span>ফ্লোটিং উইজেট ও ইন্টারেক্টিভ টুলস (Floating Action Widgets)</span>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-3 bg-surface/30 rounded-xs border border-surface flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold text-info block">ব্যাক টু টপ বাটন (Back to Top)</span>
                                    <span class="text-[11px] text-neutral-500">পেজের নিচে স্ক্রল করলে উপরে ওঠার বাটন</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="theme_back_to_top" value="0">
                                    <input type="checkbox" name="theme_back_to_top" value="1" x-model="backToTop" class="sr-only peer" {{ old('theme_back_to_top', $settings['theme_back_to_top'] ?? '1') == '1' ? 'checked' : '' }}>
                                    <div class="w-8 h-4 bg-neutral-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[1px] after:left-[1px] after:bg-white after:border-neutral-300 after:border after:rounded-full after:h-3.5 after:w-3.5 after:transition-all peer-checked:bg-accent"></div>
                                </label>
                            </div>

                            <div class="p-3 bg-surface/30 rounded-xs border border-surface flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold text-info block">কুইক মেসেঞ্জার উইজেট</span>
                                    <span class="text-[11px] text-neutral-500">স্ক্রিনের পাশে ফ্লোটিং যোগাযোগ শর্টকাট</span>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="theme_floating_widget_enabled" value="0">
                                    <input type="checkbox" name="theme_floating_widget_enabled" value="1" x-model="floatingWidgetEnabled" class="sr-only peer" {{ old('theme_floating_widget_enabled', $settings['theme_floating_widget_enabled'] ?? '1') == '1' ? 'checked' : '' }}>
                                    <div class="w-8 h-4 bg-neutral-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[1px] after:left-[1px] after:bg-white after:border-neutral-300 after:border after:rounded-full after:h-3.5 after:w-3.5 after:transition-all peer-checked:bg-accent"></div>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" x-show="floatingWidgetEnabled" x-transition>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">হোয়াটসঅ্যাপ নম্বর (WhatsApp Number with Country Code)</label>
                                <input type="text" name="theme_floating_whatsapp" value="{{ old('theme_floating_whatsapp', $settings['theme_floating_whatsapp'] ?? '') }}" placeholder="88018XXXXXXXX" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-xs font-semibold text-info">টেলিগ্রাম ইউজারনেম / লিঙ্ক (Telegram Username)</label>
                                <input type="text" name="theme_floating_telegram" value="{{ old('theme_floating_telegram', $settings['theme_floating_telegram'] ?? '') }}" placeholder="shibirnoakhali" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                            </div>
                        </div>
                    </div>

                    <!-- Custom Global CSS & JS -->
                    <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
                        <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                            <span>কাস্টম গ্লোবাল CSS ও JavaScript (Custom Code Injection)</span>
                        </h3>

                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">কাস্টম সিএসএস (Custom CSS - কোনো &lt;style&gt; ট্যাগ ছাড়া সরাসরি CSS কোড লিখুন)</label>
                            <textarea name="custom_css_global" rows="4" placeholder="/* Custom CSS rules */&#10;.custom-class { ... }" class="w-full font-mono text-xs border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent bg-neutral-900 text-emerald-400">{{ old('custom_css_global', $settings['custom_css_global'] ?? '') }}</textarea>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">কাস্টম ফুটার জাভাস্ক্রিপ্ট (Custom JS - বডির শেষে রান হবে)</label>
                            <textarea name="custom_js_global" rows="3" placeholder="// Custom JavaScript logic" class="w-full font-mono text-xs border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent bg-neutral-900 text-yellow-300">{{ old('custom_js_global', $settings['custom_js_global'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Theme Live Preview (1 Col) -->
                <div class="space-y-6">
                    <div class="bg-primary border border-surface rounded-xs p-5 space-y-3 sticky top-24">
                        <div class="flex items-center gap-2 border-b border-surface pb-2">
                            <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <span class="text-xs font-bold text-info uppercase tracking-wider">রিয়েলটাইম থিম প্রিভিউ</span>
                        </div>

                        <!-- Mini Mockup Box -->
                        <div class="rounded border border-neutral-300 overflow-hidden bg-white shadow-sm font-sans text-xs">
                            <!-- Announcement Bar Mock -->
                            <div x-show="announcementEnabled" :style="'background-color: ' + announcementBg" class="px-2 py-1 text-[10px] text-white flex items-center justify-between">
                                <span class="truncate" x-text="announcementText || 'ঘোষণা বার্তা'"></span>
                                <span class="bg-white/20 px-1 rounded text-[9px]">দেখুন</span>
                            </div>

                            <!-- Header Mock -->
                            <div :style="headerStyle === 'deep-navy' ? 'background-color: ' + primaryColor + '; color: white;' : 'background-color: #FFFFFF; color: #114575; border-bottom: 2px solid ' + accentColor" class="px-3 py-2 flex items-center justify-between transition-colors">
                                <div class="flex items-center gap-1.5">
                                    <div :style="'background-color: ' + accentColor" class="w-4 h-4 rounded-xs"></div>
                                    <span class="font-bold text-[11px]">ছাত্রশিবির নোয়াখালী</span>
                                </div>
                                <div class="flex items-center gap-1 text-[10px] opacity-75">
                                    <span>মূলপাতা</span>
                                    <span>সংবাদ</span>
                                    <span>যোগাযোগ</span>
                                </div>
                            </div>

                            <!-- Content Mock -->
                            <div :style="'background-color: ' + surfaceColor" class="p-3 space-y-2">
                                <div class="bg-white p-2.5 rounded shadow-2xs space-y-1.5 border border-neutral-200">
                                    <div :style="'background-color: ' + primaryColor" class="h-2 w-20 rounded"></div>
                                    <div class="h-1.5 w-full bg-neutral-200 rounded"></div>
                                    <div class="h-1.5 w-3/4 bg-neutral-200 rounded"></div>
                                    <div class="flex gap-1 pt-1">
                                        <button type="button" :style="'background-color: ' + primaryColor + '; color: white; border-bottom: 2px solid ' + accentColor" class="px-2 py-0.5 rounded text-[9px] font-bold">বাটন ১</button>
                                        <button type="button" :style="'background-color: ' + accentSecondary + '; color: white;'" class="px-2 py-0.5 rounded text-[9px] font-bold">বাটন ২</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="text-[11px] text-neutral-500">কালার পিকার বা স্টাইল পরিবর্তন করলে ওয়েবসাইটের সম্পূর্ণ লুক অ্যান্ড ফিল স্বয়ংক্রিয়ভাবে আপডেট হবে।</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: General Identity & Office Info -->
        <div x-show="activeTab === 'general'" class="space-y-6">
            <div class="bg-primary border border-surface rounded-xs p-6 space-y-6">
                <!-- Basic Identity -->
                <div class="space-y-4">
                    <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2">প্রাথমিক পরিচিতি ও ব্র্যান্ডিং</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">সংগঠনের পূর্ণ নাম (বাংলা)</label>
                            <input type="text" name="org_name_bn" value="{{ old('org_name_bn', $settings['org_name_bn'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">Organization Full Name (English)</label>
                            <input type="text" name="org_name_en" value="{{ old('org_name_en', $settings['org_name_en'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">সংক্ষিপ্ত নাম (Short Name)</label>
                            <input type="text" name="org_short_name" value="{{ old('org_short_name', $settings['org_short_name'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">স্লোগান / ট্যাগলাইন (বাংলা)</label>
                            <input type="text" name="tagline_bn" value="{{ old('tagline_bn', $settings['tagline_bn'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <!-- Logo & Favicon Upload Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                        <!-- Site Logo -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-info">ওয়েবসাইট লোগো (Site Logo) <span class="text-xs text-neutral-2 font-normal">(PNG/SVG/WebP, Max: 4MB)</span></label>
                            @if(!empty($settings['site_logo']))
                                <div class="flex items-center gap-3 p-2.5 bg-surface/50 border border-surface rounded-xs">
                                    <img src="{{ storage_file_url($settings['site_logo']) }}" alt="Site Logo" class="h-12 w-auto max-w-[120px] object-contain rounded bg-white p-1 border border-surface shadow-xs">
                                    <div class="space-y-1">
                                        <span class="text-xs text-info font-medium block">বর্তমান লোগো সক্রিয় আছে।</span>
                                        <label class="inline-flex items-center gap-1.5 text-xs text-accent-2 cursor-pointer">
                                            <input type="checkbox" name="remove_logo" value="1" class="rounded border-surface text-accent-2 focus:ring-accent-2">
                                            <span>বর্তমান লোগো মুছে ফেলুন</span>
                                        </label>
                                    </div>
                                </div>
                            @endif
                            <input type="file" name="site_logo" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent bg-white">
                        </div>

                        <!-- Site Favicon -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-info">ওয়েবসাইট ফেভিকন (Site Favicon) <span class="text-xs text-neutral-2 font-normal">(ICO/PNG/SVG, 32×32 বা 64×64 px, Max: 2MB)</span></label>
                            @if(!empty($settings['site_favicon']))
                                <div class="flex items-center gap-3 p-2.5 bg-surface/50 border border-surface rounded-xs">
                                    <img src="{{ storage_file_url($settings['site_favicon']) }}" alt="Site Favicon" class="h-10 w-10 object-contain rounded bg-white p-1 border border-surface shadow-xs">
                                    <div class="space-y-1">
                                        <span class="text-xs text-info font-medium block">বর্তমান ফেভিকন সক্রিয় আছে।</span>
                                        <label class="inline-flex items-center gap-1.5 text-xs text-accent-2 cursor-pointer">
                                            <input type="checkbox" name="remove_favicon" value="1" class="rounded border-surface text-accent-2 focus:ring-accent-2">
                                            <span>বর্তমান ফেভিকন মুছে ফেলুন</span>
                                        </label>
                                    </div>
                                </div>
                            @endif
                            <input type="file" name="site_favicon" accept="image/x-icon,image/png,image/svg+xml,image/webp,image/jpeg,.ico" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent bg-white">
                        </div>
                    </div>

                    <!-- Timezone Selection -->
                    @php
                        $currentTimezone = old('timezone', $settings['timezone'] ?? config('app.timezone', 'Asia/Dhaka'));
                        $timezones = [
                            'Asia/Dhaka' => 'Asia/Dhaka — বাংলাদেশ সময় (GMT+6:00)',
                            'Asia/Riyadh' => 'Asia/Riyadh — সৌদি আরব (GMT+3:00)',
                            'Asia/Dubai' => 'Asia/Dubai — সংযুক্ত আরব আমিরাত (GMT+4:00)',
                            'Asia/Qatar' => 'Asia/Qatar — কাতার (GMT+3:00)',
                            'Asia/Kolkata' => 'Asia/Kolkata — ভারত (GMT+5:30)',
                            'Asia/Karachi' => 'Asia/Karachi — পাকিস্তান (GMT+5:00)',
                            'Asia/Kuala_Lumpur' => 'Asia/Kuala_Lumpur — মালয়েশিয়া (GMT+8:00)',
                            'Asia/Singapore' => 'Asia/Singapore — সিঙ্গাপুর (GMT+8:00)',
                            'Europe/London' => 'Europe/London — যুক্তরাজ্য (GMT/BST)',
                            'America/New_York' => 'America/New_York — যুক্তরাষ্ট্র ইস্টার্ন (GMT-5:00)',
                            'America/Chicago' => 'America/Chicago — যুক্তরাষ্ট্র সেন্ট্রাল (GMT-6:00)',
                            'America/Los_Angeles' => 'America/Los_Angeles — যুক্তরাষ্ট্র প্যাসিফিক (GMT-8:00)',
                            'UTC' => 'UTC — সর্বজনীন সমন্বিত সময় (Coordinated Universal Time)',
                        ];
                    @endphp
                    <div class="space-y-1 pt-2">
                        <label for="timezone" class="block text-sm font-semibold text-info flex items-center justify-between">
                            <span>সিস্টেম সময় অঞ্চল (Timezone)</span>
                            <span class="text-xs text-neutral-2 font-normal">বর্তমান সময়: {{ now()->timezone($currentTimezone)->format('d M Y, h:i A') }}</span>
                        </label>
                        <select name="timezone" id="timezone" class="w-full text-sm border-surface rounded-xs px-3 py-2 bg-primary focus:ring-accent focus:border-accent">
                            @foreach($timezones as $tzValue => $tzLabel)
                                <option value="{{ $tzValue }}" {{ $currentTimezone === $tzValue ? 'selected' : '' }}>
                                    {{ $tzLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Office Contact Info -->
                <div class="space-y-4 pt-4 border-t border-surface">
                    <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2">অফিস ও যোগাযোগের তথ্য</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">অফিস ঠিকানা (বাংলা)</label>
                            <textarea name="office_address_bn" rows="2" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('office_address_bn', $settings['office_address_bn'] ?? '') }}</textarea>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">Office Address (English)</label>
                            <textarea name="office_address_en" rows="2" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('office_address_en', $settings['office_address_en'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">অফিস ফোন / হটলাইন</label>
                            <input type="text" name="office_phone" value="{{ old('office_phone', $settings['office_phone'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">অফিসিয়াল ইমেইল</label>
                            <input type="email" name="office_email" value="{{ old('office_email', $settings['office_email'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="space-y-4 pt-4 border-t border-surface">
                    <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2">সামাজিক যোগাযোগ মাধ্যম ও গুগল ম্যাপস</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">Facebook Page URL</label>
                            <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">YouTube Channel URL</label>
                            <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">Twitter / X URL</label>
                            <input type="url" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">Telegram Channel URL</label>
                            <input type="url" name="telegram_url" value="{{ old('telegram_url', $settings['telegram_url'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-info">Google Maps Embed Iframe Code (কন্টাক্ট পেজের জন্য)</label>
                        <textarea name="map_embed_code" rows="2" placeholder="<iframe src='https://www.google.com/maps/embed?...' ...></iframe>" class="w-full font-mono text-xs border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('map_embed_code', $settings['map_embed_code'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: Email Branding Suite -->
        <div x-show="activeTab === 'mail-branding'" class="space-y-6">
            <div class="bg-primary border border-surface rounded-xs p-6 space-y-6">
                <div class="flex items-center justify-between border-b border-surface pb-3">
                    <div>
                        <h3 class="font-display text-base font-bold text-accent flex items-center gap-2">
                            <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>ইমেইল ব্র্যান্ডিং ও লেআউট ডিজাইন (HTML Email Branding)</span>
                        </h3>
                        <p class="text-xs text-neutral-2 mt-0.5">পাসওয়ার্ড রিসেট, নোটিশ এবং স্বয়ংক্রিয় উত্তর ইমেইলগুলোর ভিজ্যুয়াল ব্র্যান্ডিং নির্ধারণ করুন।</p>
                    </div>
                    <a href="{{ route('admin.settings.mail') }}" class="text-xs font-semibold text-accent underline flex items-center gap-1">
                        <span>টেম্পলেট লাইভ প্রিভিউ দেখতে যান</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

                <!-- Mail Logo -->
                <div class="space-y-2">
                    <label class="block text-xs font-semibold text-info">ইমেইল হেডার লোগো (Mail Header Logo) <span class="text-neutral-2 font-normal">(ফাঁকা রাখলে ওয়েবসাইটের প্রধান লোগো ব্যবহৃত হবে)</span></label>
                    @if(!empty($settings['mail_branding_logo']))
                        <div class="flex items-center gap-3 p-2.5 bg-surface/50 border border-surface rounded-xs">
                            <img src="{{ storage_file_url($settings['mail_branding_logo']) }}" alt="Mail Logo" class="h-12 w-auto max-w-[120px] object-contain rounded bg-white p-1 border border-surface">
                            <div class="space-y-1">
                                <span class="text-xs text-info font-medium block">বর্তমান ইমেইল লোগো সক্রিয় আছে।</span>
                                <label class="inline-flex items-center gap-1.5 text-xs text-accent-2 cursor-pointer">
                                    <input type="checkbox" name="remove_mail_branding_logo" value="1" class="rounded border-surface text-accent-2 focus:ring-accent-2">
                                    <span>লোগো মুছে ফেলুন</span>
                                </label>
                            </div>
                        </div>
                    @endif
                    <input type="file" name="mail_branding_logo" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent bg-white">
                </div>

                <!-- Mail Colors -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-info">ইমেইল হেডার ব্যাকগ্রাউন্ড কালার (Primary)</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="mail_branding_primary_color" value="{{ old('mail_branding_primary_color', $settings['mail_branding_primary_color'] ?? '#114575') }}" class="w-9 h-9 rounded cursor-pointer border border-neutral-300">
                            <input type="text" value="{{ old('mail_branding_primary_color', $settings['mail_branding_primary_color'] ?? '#114575') }}" class="w-full text-xs font-mono border-surface rounded-xs px-2 py-1.5 uppercase">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold text-info">ইমেইল অ্যাকসেন্ট ও বাটন কালার (Accent)</label>
                        <div class="flex items-center gap-2">
                            <input type="color" name="mail_branding_accent_color" value="{{ old('mail_branding_accent_color', $settings['mail_branding_accent_color'] ?? '#00B3F1') }}" class="w-9 h-9 rounded cursor-pointer border border-neutral-300">
                            <input type="text" value="{{ old('mail_branding_accent_color', $settings['mail_branding_accent_color'] ?? '#00B3F1') }}" class="w-full text-xs font-mono border-surface rounded-xs px-2 py-1.5 uppercase">
                        </div>
                    </div>
                </div>

                <!-- Mail Header Texts -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-info">ইমেইল হেডার টাইটেল</label>
                        <input type="text" name="mail_branding_header_title" value="{{ old('mail_branding_header_title', $settings['mail_branding_header_title'] ?? '') }}" placeholder="বাংলাদেশ ইসলামী ছাত্রশিবির" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-info">ইমেইল হেডার সাব-টাইটেল</label>
                        <input type="text" name="mail_branding_header_subtitle" value="{{ old('mail_branding_header_subtitle', $settings['mail_branding_header_subtitle'] ?? '') }}" placeholder="নোয়াখালী জেলা দক্ষিণ শাখা" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    </div>
                </div>

                <!-- Mail Footer Notices -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-info">ইমেইল ফুটার নোটিশ টেক্সট</label>
                        <input type="text" name="mail_branding_footer_text" value="{{ old('mail_branding_footer_text', $settings['mail_branding_footer_text'] ?? '') }}" placeholder="এটি একটি সিস্টেম দ্বারা প্রেরিত অফিসিয়াল ইমেইল বার্তা।" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-info">কপিরাইট টেক্সট</label>
                        <input type="text" name="mail_branding_copyright" value="{{ old('mail_branding_copyright', $settings['mail_branding_copyright'] ?? '') }}" placeholder="© ২০২৬ বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী জেলা দক্ষিণ শাখা। সর্বস্বত্ব সংরক্ষিত।" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    </div>
                </div>

                <!-- Mail Contact & Social Support -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-info">ইমেইল সাপোর্ট ফোন</label>
                        <input type="text" name="mail_branding_help_phone" value="{{ old('mail_branding_help_phone', $settings['mail_branding_help_phone'] ?? '') }}" placeholder="018XXXXXXXX" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    </div>
                    <div class="space-y-1">
                        <label class="block text-xs font-semibold text-info">ইমেইল সাপোর্ট অ্যাড্রেস</label>
                        <input type="email" name="mail_branding_support_email" value="{{ old('mail_branding_support_email', $settings['mail_branding_support_email'] ?? '') }}" placeholder="support@shibir-noakhali.org.bd" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 5: About Page Dynamic Content -->
        <div x-show="activeTab === 'about'" class="space-y-6">
            <div class="bg-primary border border-surface rounded-xs p-6 space-y-6">
                <!-- 1. Header Banner -->
                <div class="bg-[#F8FAFC] p-4 rounded-xs border border-surface space-y-4">
                    <h4 class="text-xs font-bold text-accent uppercase tracking-wider">১. পেজ হেডার ব্যানার</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">ট্যাগলাইন (বাংলা)</label>
                            <input type="text" name="about_header_tagline_bn" value="{{ old('about_header_tagline_bn', $settings['about_header_tagline_bn'] ?? '') }}" placeholder="পরিচিতি ও উদ্দেশ্য" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">Header Tagline (English)</label>
                            <input type="text" name="about_header_tagline_en" value="{{ old('about_header_tagline_en', $settings['about_header_tagline_en'] ?? '') }}" placeholder="Identity & Objectives" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">প্রধান শিরোনাম (বাংলা)</label>
                            <input type="text" name="about_title_bn" value="{{ old('about_title_bn', $settings['about_title_bn'] ?? '') }}" placeholder="আমাদের সম্পর্কে" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">Main Title (English)</label>
                            <input type="text" name="about_title_en" value="{{ old('about_title_en', $settings['about_title_en'] ?? '') }}" placeholder="About Us" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-info">সাব-হেডিং / বর্ণনা (বাংলা)</label>
                            <input type="text" name="about_subtitle_bn" value="{{ old('about_subtitle_bn', $settings['about_subtitle_bn'] ?? '') }}" placeholder="বাংলাদেশ ইসলামী ছাত্রশিবির নোয়াখালী জেলা শাখার ইতিহাস, লক্ষ্য, উদ্দেশ্য ও মূলনীতি" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>
                </div>

                <!-- 2. Intro Section -->
                <div class="bg-[#F8FAFC] p-4 rounded-xs border border-surface space-y-4">
                    <h4 class="text-xs font-bold text-accent uppercase tracking-wider">২. মূল পরিচিতি কার্ড (Introduction)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">পরিচিতি বক্স শিরোনাম (বাংলা)</label>
                            <input type="text" name="about_intro_title_bn" value="{{ old('about_intro_title_bn', $settings['about_intro_title_bn'] ?? '') }}" placeholder="সংগঠনের মূল পরিচয়" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">Intro Box Title (English)</label>
                            <input type="text" name="about_intro_title_en" value="{{ old('about_intro_title_en', $settings['about_intro_title_en'] ?? '') }}" placeholder="Organizational Identity" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-info">পরিচিতি মূল বক্তব্য (বাংলা)</label>
                            <textarea name="about_intro_body_bn" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('about_intro_body_bn', $settings['about_intro_body_bn'] ?? '') }}</textarea>
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-info">Intro Main Statement (English)</label>
                            <textarea name="about_intro_body_en" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('about_intro_body_en', $settings['about_intro_body_en'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- 3. Mission & Vision -->
                <div class="bg-[#F8FAFC] p-4 rounded-xs border border-surface space-y-4">
                    <h4 class="text-xs font-bold text-accent uppercase tracking-wider">৩. লক্ষ্য ও দৃষ্টিভঙ্গি (Mission & Vision)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Mission -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                আমাদের লক্ষ্য (Our Mission)
                            </span>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">শিরোনাম (বাংলা)</label>
                                <input type="text" name="about_mission_title_bn" value="{{ old('about_mission_title_bn', $settings['about_mission_title_bn'] ?? '') }}" placeholder="আমাদের লক্ষ্য" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">Title (English)</label>
                                <input type="text" name="about_mission_title_en" value="{{ old('about_mission_title_en', $settings['about_mission_title_en'] ?? '') }}" placeholder="Our Mission" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">লক্ষ্যের বিস্তারিত বক্তব্য (বাংলা)</label>
                                <textarea name="about_mission_desc_bn" rows="3" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">{{ old('about_mission_desc_bn', $settings['about_mission_desc_bn'] ?? '') }}</textarea>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">Mission Statement (English)</label>
                                <textarea name="about_mission_desc_en" rows="3" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">{{ old('about_mission_desc_en', $settings['about_mission_desc_en'] ?? '') }}</textarea>
                            </div>
                        </div>

                        <!-- Vision -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                আমাদের দৃষ্টিভঙ্গি (Our Vision)
                            </span>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">শিরোনাম (বাংলা)</label>
                                <input type="text" name="about_vision_title_bn" value="{{ old('about_vision_title_bn', $settings['about_vision_title_bn'] ?? '') }}" placeholder="আমাদের দৃষ্টিভঙ্গি" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">Title (English)</label>
                                <input type="text" name="about_vision_title_en" value="{{ old('about_vision_title_en', $settings['about_vision_title_en'] ?? '') }}" placeholder="Our Vision" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">দৃষ্টিভঙ্গির বিস্তারিত বক্তব্য (বাংলা)</label>
                                <textarea name="about_vision_desc_bn" rows="3" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">{{ old('about_vision_desc_bn', $settings['about_vision_desc_bn'] ?? '') }}</textarea>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">Vision Statement (English)</label>
                                <textarea name="about_vision_desc_en" rows="3" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">{{ old('about_vision_desc_en', $settings['about_vision_desc_en'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. 5-Point Program -->
                <div class="bg-[#F8FAFC] p-4 rounded-xs border border-surface space-y-4">
                    <h4 class="text-xs font-bold text-accent uppercase tracking-wider">৪. ৫ দফা কর্মসূচি (5-Point Program)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">কর্মসূচি সেকশন শিরোনাম (বাংলা)</label>
                            <input type="text" name="about_program_title_bn" value="{{ old('about_program_title_bn', $settings['about_program_title_bn'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">Program Section Title (English)</label>
                            <input type="text" name="about_program_title_en" value="{{ old('about_program_title_en', $settings['about_program_title_en'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <!-- Points 1 to 5 -->
                    <div class="space-y-3 pt-2 border-t border-surface">
                        <!-- Point 1 -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent">১ম দফা: দাওয়াত</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <input type="text" name="about_p1_title_bn" value="{{ old('about_p1_title_bn', $settings['about_p1_title_bn'] ?? '') }}" placeholder="দাওয়াত" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                                <input type="text" name="about_p1_title_en" value="{{ old('about_p1_title_en', $settings['about_p1_title_en'] ?? '') }}" placeholder="Dawah (Invitation)" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <textarea name="about_p1_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">{{ old('about_p1_desc_bn', $settings['about_p1_desc_bn'] ?? '') }}</textarea>
                        </div>

                        <!-- Point 2 -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent">২য় দফা: সংগঠন</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <input type="text" name="about_p2_title_bn" value="{{ old('about_p2_title_bn', $settings['about_p2_title_bn'] ?? '') }}" placeholder="সংগঠন" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                                <input type="text" name="about_p2_title_en" value="{{ old('about_p2_title_en', $settings['about_p2_title_en'] ?? '') }}" placeholder="Organization" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <textarea name="about_p2_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">{{ old('about_p2_desc_bn', $settings['about_p2_desc_bn'] ?? '') }}</textarea>
                        </div>

                        <!-- Point 3 -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent">৩য় দফা: প্রশিক্ষণ</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <input type="text" name="about_p3_title_bn" value="{{ old('about_p3_title_bn', $settings['about_p3_title_bn'] ?? '') }}" placeholder="প্রশিক্ষণ" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                                <input type="text" name="about_p3_title_en" value="{{ old('about_p3_title_en', $settings['about_p3_title_en'] ?? '') }}" placeholder="Training & Development" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <textarea name="about_p3_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">{{ old('about_p3_desc_bn', $settings['about_p3_desc_bn'] ?? '') }}</textarea>
                        </div>

                        <!-- Point 4 -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent">৪র্থ দফা: ইসলামী শিক্ষা আন্দোলন ও ছাত্র সমস্যা</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <input type="text" name="about_p4_title_bn" value="{{ old('about_p4_title_bn', $settings['about_p4_title_bn'] ?? '') }}" placeholder="ইসলামী শিক্ষা আন্দোলন ও ছাত্র সমস্যা" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                                <input type="text" name="about_p4_title_en" value="{{ old('about_p4_title_en', $settings['about_p4_title_en'] ?? '') }}" placeholder="Islamic Education Movement" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <textarea name="about_p4_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">{{ old('about_p4_desc_bn', $settings['about_p4_desc_bn'] ?? '') }}</textarea>
                        </div>

                        <!-- Point 5 -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent">৫ম দফা: ইসলামী সমাজ বিনির্মাণ</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <input type="text" name="about_p5_title_bn" value="{{ old('about_p5_title_bn', $settings['about_p5_title_bn'] ?? '') }}" placeholder="ইসলামী সমাজ বিনির্মাণ" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                                <input type="text" name="about_p5_title_en" value="{{ old('about_p5_title_en', $settings['about_p5_title_en'] ?? '') }}" placeholder="Building an Ideal Society" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <textarea name="about_p5_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">{{ old('about_p5_desc_bn', $settings['about_p5_desc_bn'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- 5. District Activities -->
                <div class="bg-[#F8FAFC] p-4 rounded-xs border border-surface space-y-4">
                    <h4 class="text-xs font-bold text-accent uppercase tracking-wider">৫. নোয়াখালী জেলা শাখার ঐতিহ্য ও ভূমিকা</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">সেকশন শিরোনাম (বাংলা)</label>
                            <input type="text" name="about_district_title_bn" value="{{ old('about_district_title_bn', $settings['about_district_title_bn'] ?? '') }}" placeholder="নোয়াখালী জেলা শাখার ঐতিহ্য ও কার্যক্রম" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">Section Title (English)</label>
                            <input type="text" name="about_district_title_en" value="{{ old('about_district_title_en', $settings['about_district_title_en'] ?? '') }}" placeholder="Traditions and Activities" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-info">বর্ণনা / বক্তব্য (বাংলা)</label>
                            <textarea name="about_district_body_bn" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('about_district_body_bn', $settings['about_district_body_bn'] ?? '') }}</textarea>
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-info">Description / Statement (English)</label>
                            <textarea name="about_district_body_en" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('about_district_body_en', $settings['about_district_body_en'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Floating Save Bar -->
        <div class="sticky bottom-4 z-40 bg-white/95 backdrop-blur-md p-4 rounded-xs border border-surface shadow-lg flex items-center justify-between gap-4">
            <div class="text-xs text-neutral-500 hidden sm:block">
                পরিবর্তনগুলো ওয়েবসাইটে কার্যকর করতে নিচে সংরক্ষণ করুন বাটনে ক্লিক করুন।
            </div>
            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-accent hover:bg-on-primary text-primary font-bold text-sm rounded-xs transition-colors shadow-md">
                    <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>সকল সেটিংস সংরক্ষণ করুন (Save All Settings)</span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
