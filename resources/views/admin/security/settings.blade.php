@extends('layouts.admin')

@section('title', 'সিকিউরিটি ও ফায়ারওয়াল কনফিগারেশন')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-surface pb-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent flex items-center gap-2">
                <svg class="w-7 h-7 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>সিকিউরিটি ও ফায়ারওয়াল কনফিগারেশন (Security Settings)</span>
            </h1>
            <p class="text-xs text-neutral-2 mt-1">
                ফায়ারওয়াল রুলস, ২-ফ্যাক্টর অথেন্টিকেশন (2FA), ভিপিএন ডিটেকশন ও অটো-ব্লকিং থ্রেশহোল্ড নিয়ন্ত্রণ
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.security.index') }}" class="btn-ghost text-xs inline-flex items-center gap-1 no-underline">
                &larr; সিকিউরিটি ড্যাশবোর্ড
            </a>
        </div>
    </div>

    <!-- Settings Form -->
    <form method="POST" action="{{ route('admin.security.settings.update') }}" class="space-y-6">
        @csrf

        <!-- Section 1: Core Protection Switches -->
        <div class="bg-white border border-surface rounded-xl p-6 shadow-xs space-y-5">
            <h2 class="font-display text-base font-bold text-accent border-b border-surface pb-2 flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <span>প্রধান নিরাপত্তা সুইচ ও ফিচারসমূহ</span>
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- WAF Toggle -->
                <div class="flex items-start justify-between p-4 bg-surface/30 rounded-xl border border-surface">
                    <div class="space-y-1 pr-4">
                        <label for="waf_enabled" class="font-bold text-xs text-info cursor-pointer">
                            Web Application Firewall (WAF) সক্রিয়করণ
                        </label>
                        <p class="text-[11px] text-neutral-2 leading-relaxed">
                            ডিরেক্টরি প্রোবিং, ট্রাভার্সাল ও ক্ষতিকর আক্রমণ প্রতিরোধে গ্লোবাল ফায়ারওয়াল ইঞ্জিন চালু রাখুন।
                        </p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer mt-1">
                        <input type="checkbox" id="waf_enabled" name="waf_enabled" value="1" {{ ($settings['waf_enabled'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                    </label>
                </div>

                <!-- 2FA Toggle -->
                <div class="flex items-start justify-between p-4 bg-surface/30 rounded-xl border border-surface">
                    <div class="space-y-1 pr-4">
                        <label for="two_factor_enabled" class="font-bold text-xs text-info cursor-pointer flex items-center gap-1.5">
                            <span>অ্যাডমিন ২-ফ্যাক্টর অথেন্টিকেশন (2FA)</span>
                            <span class="px-1.5 py-0.2 rounded text-[10px] font-bold bg-blue-100 text-blue-800">Email OTP</span>
                        </label>
                        <p class="text-[11px] text-neutral-2 leading-relaxed">
                            চালু থাকলে প্রতিটি অ্যাডমিন লগইনে নিবন্ধিত ইমেইলে ৬-সংখ্যার ওটিপি কোড পাঠানো হবে।
                        </p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer mt-1">
                        <input type="checkbox" id="two_factor_enabled" name="two_factor_enabled" value="1" {{ ($settings['two_factor_enabled'] ?? '0') === '1' ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>

                <!-- VPN & Proxy Detection Toggle -->
                <div class="flex items-start justify-between p-4 bg-surface/30 rounded-xl border border-surface">
                    <div class="space-y-1 pr-4">
                        <label for="vpn_detection_enabled" class="font-bold text-xs text-info cursor-pointer">
                            VPN ও অ্যানোনিমাস প্রক্সি ট্রাফিক ব্লকিং
                        </label>
                        <p class="text-[11px] text-neutral-2 leading-relaxed">
                            ভিপিএন বা টর নেটওয়ার্ক থেকে ভিজিটের চেষ্টা সনাক্ত করে স্বয়ংক্রিয়ভাবে সাইট অ্যাক্সেস ব্লক করবে।
                        </p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer mt-1">
                        <input type="checkbox" id="vpn_detection_enabled" name="vpn_detection_enabled" value="1" {{ ($settings['vpn_detection_enabled'] ?? '0') === '1' ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600"></div>
                    </label>
                </div>

                <!-- Honeypot Trap Toggle -->
                <div class="flex items-start justify-between p-4 bg-surface/30 rounded-xl border border-surface">
                    <div class="space-y-1 pr-4">
                        <label for="honeypot_enabled" class="font-bold text-xs text-info cursor-pointer">
                            হনিপট ফাঁদ সুরক্ষা (Honeypot Trap Defense)
                        </label>
                        <p class="text-[11px] text-neutral-2 leading-relaxed">
                            স্বয়ংক্রিয় হ্যাকিং স্ক্রিপ্টগুলো ভুয়া অ্যাডমিন পাথ (`/wp-login.php`, `eval-stdin.php`) স্পর্শ করলেই সাথে সাথে ব্লক হবে।
                        </p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer mt-1">
                        <input type="checkbox" id="honeypot_enabled" name="honeypot_enabled" value="1" {{ ($settings['honeypot_enabled'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                    </label>
                </div>

                <!-- SQLi and XSS Signature Filter -->
                <div class="flex items-start justify-between p-4 bg-surface/30 rounded-xl border border-surface md:col-span-2">
                    <div class="space-y-1 pr-4">
                        <label for="sqli_xss_filter_enabled" class="font-bold text-xs text-info cursor-pointer">
                            SQL Injection ও ক্ষতিকর স্ক্রিপ্ট (XSS) পে-লোড ফিল্টারিং
                        </label>
                        <p class="text-[11px] text-neutral-2 leading-relaxed">
                            ইউআরএল কোয়েরি প্যারামিটার ও ইনপুটে ক্ষতিকর SQL কমান্ড বা স্ক্রিপ্ট পে-লোড থাকলে সরাসরি ইন্টারসেপ্ট করবে।
                        </p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer mt-1">
                        <input type="checkbox" id="sqli_xss_filter_enabled" name="sqli_xss_filter_enabled" value="1" {{ ($settings['sqli_xss_filter_enabled'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rose-600"></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Section 2: Thresholds and Duration Limits -->
        <div class="bg-white border border-surface rounded-xl p-6 shadow-xs space-y-5">
            <h2 class="font-display text-base font-bold text-accent border-b border-surface pb-2 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>অটো-ব্লকিং থ্রেশহোল্ড ও সময়সীমা (Threshold Limits)</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 text-xs">
                <!-- Max Probing Attempts (Default 10) -->
                <div class="space-y-1.5">
                    <label for="max_probing_attempts" class="font-bold text-info block">
                        সর্বোচ্চ ডিরেক্টরি প্রোবিং / অননুমোদিত চেষ্টা *
                    </label>
                    <input 
                        type="number" 
                        id="max_probing_attempts" 
                        name="max_probing_attempts" 
                        value="{{ old('max_probing_attempts', $settings['max_probing_attempts'] ?? '10') }}" 
                        min="3" 
                        max="100" 
                        required
                        class="w-full text-xs py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-accent"
                    >
                    <span class="text-[11px] text-neutral-2">নির্ধারিত সংখ্যক বার (যেমন: ১০ বার) ভুল চেষ্টায় অটো-ব্লক হবে।</span>
                </div>

                <!-- Probing Window Decay (Minutes) -->
                <div class="space-y-1.5">
                    <label for="probing_decay_minutes" class="font-bold text-info block">
                        প্রোবিং ট্র্যাকিং উইন্ডো (মিনিট) *
                    </label>
                    <input 
                        type="number" 
                        id="probing_decay_minutes" 
                        name="probing_decay_minutes" 
                        value="{{ old('probing_decay_minutes', $settings['probing_decay_minutes'] ?? '60') }}" 
                        min="5" 
                        max="1440" 
                        required
                        class="w-full text-xs py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-accent"
                    >
                    <span class="text-[11px] text-neutral-2">কত মিনিটের মধ্যে ভুল চেষ্টাগুলো গণনা করা হবে (ডিফল্ট: ৬০ মিনিট)।</span>
                </div>

                <!-- Max Login Failures (Default 5) -->
                <div class="space-y-1.5">
                    <label for="max_login_attempts" class="font-bold text-info block">
                        অ্যাডমিন লগইন ভুল পাসওয়ার্ড সীমা *
                    </label>
                    <input 
                        type="number" 
                        id="max_login_attempts" 
                        name="max_login_attempts" 
                        value="{{ old('max_login_attempts', $settings['max_login_attempts'] ?? '5') }}" 
                        min="3" 
                        max="20" 
                        required
                        class="w-full text-xs py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-accent"
                    >
                    <span class="text-[11px] text-neutral-2">বারবার ভুল পাসওয়ার্ডে ব্রুট-ফোর্স প্রতিরোধ থ্রেশহোল্ড (ডিফল্ট: ৫ বার)।</span>
                </div>

                <!-- Block Duration Hours -->
                <div class="space-y-1.5">
                    <label for="block_duration_hours" class="font-bold text-info block">
                        ব্লকের কার্যকাল মেয়াদ (ঘণ্টা) *
                    </label>
                    <select id="block_duration_hours" name="block_duration_hours" class="w-full text-xs py-2 px-3 border border-surface rounded-lg">
                        <option value="24" {{ ($settings['block_duration_hours'] ?? '24') == '24' ? 'selected' : '' }}>২৪ ঘণ্টা (ডিফল্ট)</option>
                        <option value="48" {{ ($settings['block_duration_hours'] ?? '24') == '48' ? 'selected' : '' }}>৪৮ ঘণ্টা (২ দিন)</option>
                        <option value="168" {{ ($settings['block_duration_hours'] ?? '24') == '168' ? 'selected' : '' }}>৭ দিন (১৬৮ ঘণ্টা)</option>
                        <option value="720" {{ ($settings['block_duration_hours'] ?? '24') == '720' ? 'selected' : '' }}>৩০ দিন (৭২০ ঘণ্টা)</option>
                        <option value="0" {{ ($settings['block_duration_hours'] ?? '24') == '0' ? 'selected' : '' }}>স্থায়ী ব্লক (Permanent)</option>
                    </select>
                    <span class="text-[11px] text-neutral-2">অটোমেটিক ব্লক হওয়ার পর কতক্ষণ কার্যকর থাকবে।</span>
                </div>

                <!-- Security Alert Email -->
                <div class="space-y-1.5 sm:col-span-2">
                    <label for="alert_email" class="font-bold text-info block">
                        সিকিউরিটি নোটিফিকেশন ইমেইল (ঐচ্ছিক)
                    </label>
                    <input 
                        type="email" 
                        id="alert_email" 
                        name="alert_email" 
                        value="{{ old('alert_email', $settings['alert_email'] ?? 'superadmin@shibir.org.bd') }}" 
                        placeholder="admin@shibir.org.bd"
                        class="w-full text-xs py-2 px-3 border border-surface rounded-lg focus:ring-1 focus:ring-accent"
                    >
                    <span class="text-[11px] text-neutral-2">গুরুত্বপূর্ণ ফায়ারওয়াল অ্যালার্ট পাঠানোর ইমেইল ঠিকানা।</span>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="btn-primary text-xs py-2.5 px-6 shadow-sm">
                ফায়ারওয়াল সেটিংস সংরক্ষণ করুন
            </button>
        </div>
    </form>
</div>
@endsection
