@extends('layouts.admin')

@section('title', 'মেইল কনফিগারেশন ও ব্র্যান্ডিং (Mail Settings & Templates)')

@section('content')
<div class="space-y-6" x-data="{
    activeTab: 'smtp',
    previewType: 'test',
    previewUrl: '{{ route('admin.settings.mail.preview') }}?type=test',
    updatePreview(type) {
        this.previewType = type;
        this.previewUrl = '{{ route('admin.settings.mail.preview') }}?type=' + type;
    }
}">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-primary p-6 rounded-xs border border-surface shadow-none">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold font-display text-on-primary">এসএমটিপি মেইল কনফিগারেশন, ব্র্যান্ডিং ও টেমপ্লেট</h1>
            <p class="text-xs text-neutral-2 mt-1">স্বয়ংক্রিয় ও কাস্টম ইমেইল প্রেরণের জন্য SMTP তথ্য, ব্র্যান্ডিং এবং এইচটিএমএল টেমপ্লেট প্রিভিউ পরিচালনা করুন।</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('admin.settings.edit') }}#mail-branding" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xs text-xs font-semibold bg-surface hover:bg-surface-alt text-accent transition-colors no-underline">
                <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                <span>মেইল ব্র্যান্ডিং সেটিংস</span>
            </a>
            <a href="{{ route('admin.mail.compose') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xs text-xs font-semibold bg-accent hover:bg-on-primary text-primary transition-colors no-underline">
                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                <span>কাস্টম মেইল কম্পোজার</span>
            </a>
            <a href="{{ route('admin.mail.logs') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xs text-xs font-semibold bg-surface hover:bg-surface-alt text-accent transition-colors no-underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span>মেইল লগ</span>
            </a>
        </div>
    </div>

    <!-- Tab Bar -->
    <div class="flex items-center gap-2 border-b border-surface">
        <button type="button" @click="activeTab = 'smtp'" :class="activeTab === 'smtp' ? 'border-accent text-accent font-bold bg-white' : 'border-transparent text-neutral-500 hover:text-accent font-medium'" class="px-4 py-2.5 text-sm border-b-2 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
            <span>এসএমটিপি কনফিগারেশন</span>
        </button>
        <button type="button" @click="activeTab = 'preview'" :class="activeTab === 'preview' ? 'border-accent text-accent font-bold bg-white' : 'border-transparent text-neutral-500 hover:text-accent font-medium'" class="px-4 py-2.5 text-sm border-b-2 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
            <span>লাইভ ইমেইল টেমপ্লেট প্রিভিউয়ার</span>
        </button>
    </div>

    <!-- Tab 1: SMTP Settings Form -->
    <div x-show="activeTab === 'smtp'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main SMTP Settings Form (2 cols) -->
        <div class="lg:col-span-2">
            <form action="{{ route('admin.settings.mail.update') }}" method="POST" class="bg-primary p-6 rounded-xs border border-surface shadow-none space-y-6">
                @csrf
                @method('PUT')

                <h2 class="text-base font-bold text-accent pb-2 border-b border-surface flex items-center gap-2">
                    <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span>এসএমটিপি সার্ভার তথ্য (SMTP Server Details)</span>
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- SMTP Host -->
                    <div class="sm:col-span-2">
                        <label for="smtp_host" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                            SMTP Host <span class="text-accent-2">*</span>
                        </label>
                        <input type="text" name="smtp_host" id="smtp_host" value="{{ old('smtp_host', $settings->smtp_host ?? '') }}" placeholder="mail.yourdomain.org or smtp.gmail.com" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
                        <p class="text-[11px] text-neutral-2 mt-1">আপনার মেইলবক্সের আউটগোয়িং সার্ভার অ্যাড্রেস।</p>
                    </div>

                    <!-- SMTP Port -->
                    <div>
                        <label for="smtp_port" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                            SMTP Port <span class="text-accent-2">*</span>
                        </label>
                        <input type="number" name="smtp_port" id="smtp_port" value="{{ old('smtp_port', $settings->smtp_port ?? 587) }}" placeholder="587" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
                        <p class="text-[11px] text-neutral-2 mt-1">সাধারণত TLS এর জন্য 587, SSL এর জন্য 465।</p>
                    </div>

                    <!-- Encryption -->
                    <div>
                        <label for="smtp_encryption" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                            Encryption (নিরাপত্তা প্রটোকল)
                        </label>
                        <select name="smtp_encryption" id="smtp_encryption" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none bg-primary">
                            <option value="tls" {{ old('smtp_encryption', $settings->smtp_encryption ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (Recommended - 587)</option>
                            <option value="ssl" {{ old('smtp_encryption', $settings->smtp_encryption ?? '') === 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                            <option value="none" {{ old('smtp_encryption', $settings->smtp_encryption ?? '') === 'none' ? 'selected' : '' }}>None (Port 25)</option>
                        </select>
                    </div>

                    <!-- Username -->
                    <div>
                        <label for="smtp_username" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                            SMTP Username <span class="text-accent-2">*</span>
                        </label>
                        <input type="text" name="smtp_username" id="smtp_username" value="{{ old('smtp_username', $settings->smtp_username ?? '') }}" placeholder="info@yourdomain.org" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="smtp_password" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                            SMTP Password @if($settings && $settings->smtp_password) <span class="text-emerald-600 text-[11px] font-normal">(সংরক্ষিত আছে - পরিবর্তন করতে চাইলে লিখুন)</span> @endif
                        </label>
                        <input type="password" name="smtp_password" id="smtp_password" placeholder="{{ $settings && $settings->smtp_password ? '••••••••••••' : 'মেইল পাসওয়ার্ড বা App Password' }}" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
                        <p class="text-[11px] text-neutral-2 mt-1">ডাটাবেজে এটি স্বয়ংক্রিয়ভাবে শক্তিশালী এনক্রিপশন (Encrypted) মাধ্যমে সংরক্ষিত হয়।</p>
                    </div>
                </div>

                <h2 class="text-base font-bold text-accent pt-4 pb-2 border-b border-surface flex items-center gap-2">
                    <svg class="w-5 h-5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>প্রেরকের তথ্য (Default "From" Address)</span>
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- From Address -->
                    <div>
                        <label for="from_address" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                            From Email Address <span class="text-accent-2">*</span>
                        </label>
                        <input type="email" name="from_address" id="from_address" value="{{ old('from_address', $settings->from_address ?? '') }}" placeholder="info@shibir-noakhali.org.bd" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
                    </div>

                    <!-- From Name -->
                    <div>
                        <label for="from_name" class="block text-xs font-semibold text-info uppercase tracking-wider mb-1">
                            From Sender Name <span class="text-accent-2">*</span>
                        </label>
                        <input type="text" name="from_name" id="from_name" value="{{ old('from_name', $settings->from_name ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী') }}" placeholder="বাংলাদেশ ইসলামী ছাত্রশিবির, নোয়াখালী" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
                    </div>
                </div>

                <div class="pt-4 border-t border-surface flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-accent hover:bg-on-primary text-primary font-semibold text-sm rounded-xs transition-colors shadow-none">
                        <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>কনফিগারেশন সংরক্ষণ করুন</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Sidebar: Test Email Tool (1 col) -->
        <div class="space-y-6">
            <div class="bg-primary p-6 rounded-xs border border-surface shadow-none">
                <h3 class="text-sm font-bold text-accent mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span>টেস্ট ইমেইল পাঠান (Test SMTP)</span>
                </h3>
                <p class="text-xs text-neutral-2 mb-4">
                    কনফিগারেশন ঠিকমতো কাজ করছে কিনা পরীক্ষা করতে যেকোনো সক্রিয় ইমেইল অ্যাড্রেস লিখে টেস্ট করুন।
                </p>

                <form action="{{ route('admin.settings.mail.test') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label for="test_email" class="block text-xs font-semibold text-info mb-1">
                            প্রাপকের ইমেইল (Recipient Email)
                        </label>
                        <input type="email" name="test_email" id="test_email" value="{{ old('test_email', Auth::user()->email) }}" required placeholder="your.email@example.com" class="w-full px-3 py-2 text-sm rounded-xs border border-neutral-2/30 focus:border-accent focus:ring-1 focus:ring-accent outline-none">
                    </div>
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-accent-1 hover:bg-sky-500 text-primary font-semibold text-sm rounded-xs transition-colors shadow-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        <span>টেস্ট ইমেইল পাঠান</span>
                    </button>
                </form>
            </div>

            <!-- Helpful Information Card -->
            <div class="bg-[#EEF6FF] p-5 rounded-xs border border-[#D0E7FF] text-xs text-[#082F54] space-y-3">
                <div class="font-bold flex items-center gap-1.5 text-accent">
                    <svg class="w-4 h-4 text-accent-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"></path></svg>
                    <span>গুরুত্বপূর্ণ নির্দেশনা</span>
                </div>
                <ul class="list-disc list-inside space-y-1.5 text-neutral-600">
                    <li>cPanel মেইলবক্সের জন্য সাধারণত Host: <code class="bg-white px-1 py-0.5 rounded text-accent">mail.yourdomain.org</code> এবং Port: <code class="bg-white px-1 py-0.5 rounded text-accent">587 (TLS)</code> হয়।</li>
                    <li>Gmail SMTP ব্যবহার করতে চাইলে Google অ্যাকাউন্টে 2-Step Verification অন করে <strong>App Password</strong> তৈরি করতে হবে।</li>
                    <li>ইমেইলের লোগো ও ব্র্যান্ড কালার কাস্টমাইজ করতে <a href="{{ route('admin.settings.edit') }}#mail-branding" class="text-accent underline font-semibold">ওয়েবসাইট সেটিংস</a> অপশনে যান।</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Tab 2: Live Template Previewer -->
    <div x-show="activeTab === 'preview'" class="space-y-4">
        <div class="bg-primary p-4 rounded-xs border border-surface flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-accent uppercase tracking-wider">টেমপ্লেট নির্বাচন করুন:</span>
                <div class="flex items-center gap-1.5 flex-wrap">
                    <button type="button" @click="updatePreview('test')" :class="previewType === 'test' ? 'bg-accent text-white font-bold' : 'bg-surface text-accent hover:bg-surface-alt'" class="px-3 py-1 text-xs rounded-xs transition-colors">
                        টেস্ট ইমেইল
                    </button>
                    <button type="button" @click="updatePreview('membership-confirmation')" :class="previewType === 'membership-confirmation' ? 'bg-accent text-white font-bold' : 'bg-surface text-accent hover:bg-surface-alt'" class="px-3 py-1 text-xs rounded-xs transition-colors">
                        সদস্যপদ প্রাপ্তি স্বীকার
                    </button>
                    <button type="button" @click="updatePreview('membership-reply')" :class="previewType === 'membership-reply' ? 'bg-accent text-white font-bold' : 'bg-surface text-accent hover:bg-surface-alt'" class="px-3 py-1 text-xs rounded-xs transition-colors">
                        আবেদন অনুমোদন/উত্তর
                    </button>
                    <button type="button" @click="updatePreview('contact-reply')" :class="previewType === 'contact-reply' ? 'bg-accent text-white font-bold' : 'bg-surface text-accent hover:bg-surface-alt'" class="px-3 py-1 text-xs rounded-xs transition-colors">
                        যোগাযোগ বার্তার উত্তর
                    </button>
                    <button type="button" @click="updatePreview('custom')" :class="previewType === 'custom' ? 'bg-accent text-white font-bold' : 'bg-surface text-accent hover:bg-surface-alt'" class="px-3 py-1 text-xs rounded-xs transition-colors">
                        কাস্টম নোটিশ/বার্তা
                    </button>
                </div>
            </div>
            <a :href="previewUrl" target="_blank" class="inline-flex items-center gap-1 text-xs text-accent hover:underline font-semibold">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>নতুন ট্যাবে খুলুন</span>
            </a>
        </div>

        <!-- Preview Container Iframe -->
        <div class="bg-neutral-100 p-4 rounded-xs border border-surface flex justify-center">
            <iframe :src="previewUrl" class="w-full max-w-[700px] h-[650px] bg-white rounded-md shadow-sm border border-neutral-300"></iframe>
        </div>
    </div>
</div>
@endsection
