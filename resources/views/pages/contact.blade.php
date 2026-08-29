@extends('layouts.public')

@section('title', 'যোগাযোগ করুন — ' . ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ'))

@section('content')
<!-- Page Header -->
<section class="bg-accent text-primary py-section border-b border-accent">
    <div class="container-custom text-center space-y-sm">
        <span class="text-caption text-accent-1 uppercase tracking-wider font-bold">যোগাযোগ</span>
        <h1 class="font-display text-display-md text-primary font-bold">আমাদের সাথে যোগাযোগ করুন</h1>
        <p class="text-body-md text-surface max-w-2xl mx-auto">যেকোনো প্রশ্ন, মতামত বা সহযোগিতার জন্য {{ $siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী দক্ষিণ' }} কার্যালয়ে বার্তা পাঠান</p>
    </div>
</section>

<!-- Content -->
<section class="bg-primary py-section">
    <div class="container-custom max-w-5xl">

        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-800 text-sm font-semibold">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-8 p-4 bg-rose-50 border border-rose-200 rounded-lg">
                <ul class="list-disc list-inside text-xs text-rose-700 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('contact.submit') }}" class="bg-primary border border-surface rounded-lg p-8 space-y-5">
                    @csrf

                    <!-- Honeypot -->
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <input type="text" name="website_url_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">আপনার নাম <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="পূর্ণ নাম লিখুন" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent @error('name') border-rose-400 @enderror">
                            @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">ইমেইল ঠিকানা <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="your@email.com" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent @error('email') border-rose-400 @enderror">
                            @error('email') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">ফোন নম্বর (ঐচ্ছিক)</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="০১XXXXXXXXX" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">বিষয় (Subject)</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="আপনার বার্তার বিষয়" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-info">আপনার বার্তা / বক্তব্য <span class="text-rose-500">*</span></label>
                        <textarea name="message" rows="6" required placeholder="বিস্তারিত লিখুন..." class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent @error('message') border-rose-400 @enderror">{{ old('message') }}</textarea>
                        @error('message') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 border-t border-surface">
                        <button type="submit" class="w-full bg-accent text-primary font-bold text-sm py-3 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                            বার্তা পাঠান
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sidebar Contact Info -->
            <div class="space-y-6">
                <div class="bg-surface/40 border border-surface rounded-lg p-6 space-y-5">
                    <h3 class="font-display text-lg font-bold text-accent border-b border-surface pb-2">যোগাযোগের তথ্য</h3>

                    <div class="space-y-4 text-sm text-info">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-accent-1 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <div>
                                <span class="font-semibold text-accent block text-xs uppercase tracking-wider mb-1">অফিস ঠিকানা</span>
                                {{ $siteSettings['office_address_bn'] ?? 'জেলা কার্যালয়, মাইজদী কোর্ট, নোয়াখালী — ৩৮০০, বাংলাদেশ' }}
                            </div>
                        </div>

                        @if(!empty($siteSettings['office_phone']))
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-accent-1 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <div>
                                    <span class="font-semibold text-accent block text-xs uppercase tracking-wider mb-1">ফোন</span>
                                    <a href="tel:{{ $siteSettings['office_phone'] }}" class="text-accent hover:underline font-mono">{{ $siteSettings['office_phone'] }}</a>
                                </div>
                            </div>
                        @endif

                        @if(!empty($siteSettings['office_email']))
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-accent-1 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <div>
                                    <span class="font-semibold text-accent block text-xs uppercase tracking-wider mb-1">ইমেইল</span>
                                    <a href="mailto:{{ $siteSettings['office_email'] }}" class="text-accent hover:underline">{{ $siteSettings['office_email'] }}</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Social Links -->
                <div class="bg-accent text-primary rounded-lg p-6 space-y-4">
                    <h4 class="font-display text-lg font-bold">সামাজিক মাধ্যমে যুক্ত হন</h4>
                    <div class="flex flex-col gap-2.5">
                        @if(!empty($siteSettings['facebook_url']))
                            <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-xs font-semibold text-surface hover:text-accent-1 no-underline transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                Facebook
                            </a>
                        @endif
                        @if(!empty($siteSettings['youtube_url']))
                            <a href="{{ $siteSettings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-xs font-semibold text-surface hover:text-accent-1 no-underline transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                YouTube
                            </a>
                        @endif
                        @if(!empty($siteSettings['twitter_url']))
                            <a href="{{ $siteSettings['twitter_url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-xs font-semibold text-surface hover:text-accent-1 no-underline transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                X (Twitter)
                            </a>
                        @endif
                        @if(!empty($siteSettings['telegram_url']))
                            <a href="{{ $siteSettings['telegram_url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-xs font-semibold text-surface hover:text-accent-1 no-underline transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.537-.194 1.006.128.832.942z"/></svg>
                                Telegram
                            </a>
                        @endif
                    </div>
                </div>

                @if(!empty($siteSettings['map_embed_code']))
                    <div class="border border-surface rounded-lg overflow-hidden shadow-sm">
                        {!! $siteSettings['map_embed_code'] !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
