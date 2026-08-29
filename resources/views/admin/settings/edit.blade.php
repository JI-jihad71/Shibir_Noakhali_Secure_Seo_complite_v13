@extends('layouts.admin')

@section('title', 'ওয়েবসাইট ও ব্র্যান্ডিং সেটিংস')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div>
        <h1 class="font-display text-2xl font-bold text-accent">ওয়েবসাইট ও ব্র্যান্ডিং সেটিংস</h1>
        <p class="text-sm text-neutral-2">সংগঠনের নাম, স্লোগান, অফিস ঠিকানা ও সোশ্যাল মিডিয়া লিঙ্ক পরিচালনা (সুপার অ্যাডমিন)</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf
        @method('PUT')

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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">স্লোগান / ট্যাগলাইন (বাংলা)</label>
                    <input type="text" name="tagline_bn" value="{{ old('tagline_bn', $settings['tagline_bn'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">Tagline (English)</label>
                    <input type="text" name="tagline_en" value="{{ old('tagline_en', $settings['tagline_en'] ?? '') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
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
                <p class="text-xs text-neutral-2">ওয়েবসাইটের নোটিশ, সংবাদ প্রকাশনা, ও ইভেন্টের সময়সূচি এই টাইমজোন অনুযায়ী প্রদর্শিত হবে।</p>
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
            <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2">সামাজিক যোগাযোগ মাধ্যম (Social Links)</h3>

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
        </div>

        <!-- About Page Dynamic Content Management -->
        <div class="space-y-5 pt-4 border-t border-surface" x-data="{ aboutOpen: true }">
            <div class="flex items-center justify-between border-b border-surface pb-2 cursor-pointer" @click="aboutOpen = !aboutOpen">
                <h3 class="font-display text-base font-bold text-accent flex items-center gap-2">
                    <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    <span>আমাদের পরিচিতি পাতা কনটেন্ট (About Page Content)</span>
                </h3>
                <span class="text-xs text-neutral-2 flex items-center gap-1 font-semibold">
                    <span x-text="aboutOpen ? 'লুকান' : 'প্রদর্শন করুন'"></span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="aboutOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </span>
            </div>

            <div x-show="aboutOpen" x-transition class="space-y-6">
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
                            <textarea name="about_intro_body_bn" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent" placeholder="বাংলাদেশ ইসলামী ছাত্রশিবির একটি আদর্শিক ছাত্র সংগঠন...">{{ old('about_intro_body_bn', $settings['about_intro_body_bn'] ?? '') }}</textarea>
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-info">Intro Main Statement (English)</label>
                            <textarea name="about_intro_body_en" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent" placeholder="Bangladesh Islami Chhatrashibir is an ideological student organization...">{{ old('about_intro_body_en', $settings['about_intro_body_en'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- 3. Mission & Vision -->
                <div class="bg-[#F8FAFC] p-4 rounded-xs border border-surface space-y-4">
                    <h4 class="text-xs font-bold text-accent uppercase tracking-wider">৩. লক্ষ্য ও দৃষ্টিভঙ্গি (Mission & Vision)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Mission (লক্ষ্য) -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                আমাদের লক্ষ্য (Our Mission)
                            </span>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">শিরোনাম (বাংলা)</label>
                                <input type="text" name="about_mission_title_bn" value="{{ old('about_mission_title_bn', $settings['about_mission_title_bn'] ?? '') }}" placeholder="আমাদের লক্ষ্য (Mission)" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">Title (English)</label>
                                <input type="text" name="about_mission_title_en" value="{{ old('about_mission_title_en', $settings['about_mission_title_en'] ?? '') }}" placeholder="Our Mission" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">লক্ষ্যের বিস্তারিত বক্তব্য (বাংলা)</label>
                                <textarea name="about_mission_desc_bn" rows="3" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent" placeholder="ইসলামী মূল্যবোধের আলোকে শিক্ষার্থীদের নৈতিক চরিত্র ও মেধা বিকাশ করা...">{{ old('about_mission_desc_bn', $settings['about_mission_desc_bn'] ?? '') }}</textarea>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">Mission Statement (English)</label>
                                <textarea name="about_mission_desc_en" rows="3" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent" placeholder="To build the character and intellect of students based on Islamic values...">{{ old('about_mission_desc_en', $settings['about_mission_desc_en'] ?? '') }}</textarea>
                            </div>
                        </div>

                        <!-- Vision (দৃষ্টিভঙ্গি) -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                আমাদের দৃষ্টিভঙ্গি (Our Vision)
                            </span>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">শিরোনাম (বাংলা)</label>
                                <input type="text" name="about_vision_title_bn" value="{{ old('about_vision_title_bn', $settings['about_vision_title_bn'] ?? '') }}" placeholder="আমাদের দৃষ্টিভঙ্গি (Vision)" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">Title (English)</label>
                                <input type="text" name="about_vision_title_en" value="{{ old('about_vision_title_en', $settings['about_vision_title_en'] ?? '') }}" placeholder="Our Vision" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">দৃষ্টিভঙ্গির বিস্তারিত বক্তব্য (বাংলা)</label>
                                <textarea name="about_vision_desc_bn" rows="3" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent" placeholder="একটি ন্যায়বিচারভিত্তিক, দুর্নীতিমুক্ত ও সমৃদ্ধ বাংলাদেশ গড়ে তোলা...">{{ old('about_vision_desc_bn', $settings['about_vision_desc_bn'] ?? '') }}</textarea>
                            </div>
                            <div class="space-y-1">
                                <label class="block text-[11px] font-semibold text-info">Vision Statement (English)</label>
                                <textarea name="about_vision_desc_en" rows="3" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent" placeholder="To establish a just, corruption-free, and prosperous Bangladesh...">{{ old('about_vision_desc_en', $settings['about_vision_desc_en'] ?? '') }}</textarea>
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
                            <input type="text" name="about_program_title_bn" value="{{ old('about_program_title_bn', $settings['about_program_title_bn'] ?? '') }}" placeholder="ছাত্রশিবিরের ৫ দফা কর্মসূচি" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-semibold text-info">Program Section Title (English)</label>
                            <input type="text" name="about_program_title_en" value="{{ old('about_program_title_en', $settings['about_program_title_en'] ?? '') }}" placeholder="5-Point Program of Chhatrashibir" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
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
                            <textarea name="about_p1_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent" placeholder="বিশ্ববিদ্যালয়, কলেজ ও মাদরাসার সাধারণ ছাত্রসমাজের নিকট ইসলামের পূর্ণাঙ্গ আহ্বান পৌঁছে দেওয়া।">{{ old('about_p1_desc_bn', $settings['about_p1_desc_bn'] ?? '') }}</textarea>
                        </div>

                        <!-- Point 2 -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent">২য় দফা: সংগঠন</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <input type="text" name="about_p2_title_bn" value="{{ old('about_p2_title_bn', $settings['about_p2_title_bn'] ?? '') }}" placeholder="সংগঠন" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                                <input type="text" name="about_p2_title_en" value="{{ old('about_p2_title_en', $settings['about_p2_title_en'] ?? '') }}" placeholder="Organization" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <textarea name="about_p2_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent" placeholder="যে সকল ছাত্র এই আহ্বানে সাড়া দেয়, তাদেরকে সংগঠনের সুশৃঙ্খল কাঠামোর মধ্যে সংগঠিত করা।">{{ old('about_p2_desc_bn', $settings['about_p2_desc_bn'] ?? '') }}</textarea>
                        </div>

                        <!-- Point 3 -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent">৩য় দফা: প্রশিক্ষণ</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <input type="text" name="about_p3_title_bn" value="{{ old('about_p3_title_bn', $settings['about_p3_title_bn'] ?? '') }}" placeholder="প্রশিক্ষণ" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                                <input type="text" name="about_p3_title_en" value="{{ old('about_p3_title_en', $settings['about_p3_title_en'] ?? '') }}" placeholder="Training & Development" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <textarea name="about_p3_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent" placeholder="সংগঠিত ছাত্রদের মধ্যে ইসলামী জ্ঞান অর্জন, চরিত্র গঠন এবং মেধার বিকাশ সাধনের লক্ষ্যে উপযুক্ত প্রশিক্ষণের ব্যবস্থা করা।">{{ old('about_p3_desc_bn', $settings['about_p3_desc_bn'] ?? '') }}</textarea>
                        </div>

                        <!-- Point 4 -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent">৪র্থ দফা: ইসলামী শিক্ষা আন্দোলন ও ছাত্র সমস্যা</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <input type="text" name="about_p4_title_bn" value="{{ old('about_p4_title_bn', $settings['about_p4_title_bn'] ?? '') }}" placeholder="ইসলামী শিক্ষা আন্দোলন ও ছাত্র সমস্যা" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                                <input type="text" name="about_p4_title_en" value="{{ old('about_p4_title_en', $settings['about_p4_title_en'] ?? '') }}" placeholder="Islamic Education Movement & Student Welfare" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <textarea name="about_p4_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent" placeholder="নৈতিক মূল্যবোধভিত্তিক ইসলামী শিক্ষা ব্যবস্থা প্রবর্তনের আন্দোলন এবং শিক্ষার্থীদের ন্যায্য অধিকার ও সমস্যা সমাধানে নেতৃত্ব প্রদান।">{{ old('about_p4_desc_bn', $settings['about_p4_desc_bn'] ?? '') }}</textarea>
                        </div>

                        <!-- Point 5 -->
                        <div class="p-3 bg-white rounded-xs border border-surface space-y-2">
                            <span class="text-xs font-bold text-accent">৫ম দফা: ইসলামী সমাজ বিনির্মাণ</span>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <input type="text" name="about_p5_title_bn" value="{{ old('about_p5_title_bn', $settings['about_p5_title_bn'] ?? '') }}" placeholder="ইসলামী সমাজ বিনির্মাণ" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                                <input type="text" name="about_p5_title_en" value="{{ old('about_p5_title_en', $settings['about_p5_title_en'] ?? '') }}" placeholder="Building an Ideal Society" class="text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent">
                            </div>
                            <textarea name="about_p5_desc_bn" rows="2" class="w-full text-xs border-surface rounded-xs px-2.5 py-1.5 focus:ring-accent" placeholder="মানব রচিত মতবাদের ব্যর্থতা দূর করে আল্লাহর আইন ও সৎ লোকের শাসন প্রতিষ্ঠার মাধ্যমে একটি শোষণমুক্ত ও কল্যাণময় সমাজ গঠনে ভূমিকা রাখা।">{{ old('about_p5_desc_bn', $settings['about_p5_desc_bn'] ?? '') }}</textarea>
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
                            <input type="text" name="about_district_title_en" value="{{ old('about_district_title_en', $settings['about_district_title_en'] ?? '') }}" placeholder="Traditions and Activities of Noakhali District Unit" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-info">বর্ণনা / বক্তব্য (বাংলা)</label>
                            <textarea name="about_district_body_bn" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent" placeholder="নোয়াখালী জেলার সকল উপজেলা, থানা, পৌরসভা এবং ক্যাম্পাসগুলোতে...">{{ old('about_district_body_bn', $settings['about_district_body_bn'] ?? '') }}</textarea>
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="block text-xs font-semibold text-info">Description / Statement (English)</label>
                            <textarea name="about_district_body_en" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent" placeholder="Islami Chhatrashibir is relentlessly working for the moral and intellectual nurturing...">{{ old('about_district_body_en', $settings['about_district_body_en'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEO Defaults -->
        <div class="space-y-4 pt-4 border-t border-surface">
            <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2">ডিফল্ট এসইও মেটাডাটা</h3>

            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">ডিফল্ট মেটা ডেসক্রিপশন (Default Meta Description)</label>
                <textarea name="meta_description_default" rows="2" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('meta_description_default', $settings['meta_description_default'] ?? '') }}</textarea>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-4 border-t border-surface">
            <button type="submit" class="bg-accent text-primary font-medium text-sm py-2.5 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                সকল সেটিংস সংরক্ষণ করুন
            </button>
        </div>
    </form>
</div>
@endsection
