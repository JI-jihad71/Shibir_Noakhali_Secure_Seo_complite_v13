@extends('layouts.public')

@section('title', 'সদস্যপদ আবেদন — ' . ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ'))

@section('content')
<!-- Page Header -->
<section class="bg-accent text-primary py-section border-b border-accent">
    <div class="container-custom text-center space-y-sm">
        <span class="text-caption text-accent-1 uppercase tracking-wider font-bold">সাংগঠনিক সদস্যপদ</span>
        <h1 class="font-display text-display-md text-primary font-bold">সদস্যপদ আবেদন ফরম</h1>
        <p class="text-body-md text-surface max-w-2xl mx-auto">আল্লাহর সন্তুষ্টি অর্জনে নৈতিক ও আদর্শিক ছাত্র আন্দোলনে অংশ নিতে নিচের ফরমটি পূরণ করুন</p>
    </div>
</section>

<!-- Form Section -->
<section class="bg-primary py-section">
    <div class="container-custom max-w-3xl">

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
            <!-- Form -->
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('membership.submit') }}" class="bg-primary border border-surface rounded-lg p-8 space-y-5">
                    @csrf

                    <!-- Honeypot field – hidden from real users -->
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <input type="text" name="website_url_hp" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">পূর্ণ নাম <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" required placeholder="আপনার পূর্ণ নাম লিখুন" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent @error('name') border-rose-400 @enderror">
                            @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">ফোন নম্বর <span class="text-rose-500">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="০১XXXXXXXXX" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent @error('phone') border-rose-400 @enderror">
                            @error('phone') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">শিক্ষা প্রতিষ্ঠানের নাম <span class="text-rose-500">*</span></label>
                            <input type="text" name="institution" value="{{ old('institution') }}" required placeholder="বিশ্ববিদ্যালয় / কলেজ / মাদরাসার নাম" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent @error('institution') border-rose-400 @enderror">
                            @error('institution') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">বর্ষ / শ্রেণি</label>
                            <input type="text" name="class_or_year" value="{{ old('class_or_year') }}" placeholder="যেমন: ১ম বর্ষ / দ্বাদশ শ্রেণি" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">থানা / উপজেলা <span class="text-rose-500">*</span></label>
                            <input type="text" name="thana" value="{{ old('thana') }}" required placeholder="আপনার থানা বা উপজেলার নাম" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent @error('thana') border-rose-400 @enderror">
                            @error('thana') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="block text-sm font-semibold text-info">ইমেইল ঠিকানা</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="optional@email.com" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent @error('email') border-rose-400 @enderror">
                            @error('email') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-info">বর্তমান ঠিকানা</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="গ্রাম / মহল্লা, থানা, জেলা" class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    </div>

                    <div class="space-y-1">
                        <label class="block text-sm font-semibold text-info">অতিরিক্ত বক্তব্য বা বার্তা (ঐচ্ছিক)</label>
                        <textarea name="message" rows="3" placeholder="আপনার যদি কোনো প্রশ্ন বা বিষয় জানানোর থাকে..." class="w-full text-sm border border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('message') }}</textarea>
                    </div>

                    <div class="pt-4 border-t border-surface">
                        <button type="submit" class="w-full bg-accent text-primary font-bold text-sm py-3 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                            আবেদন ফরম জমা দিন
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-6">
                <div class="bg-surface/40 border border-surface rounded-lg p-6 space-y-4">
                    <h3 class="font-display text-lg font-bold text-accent border-b border-surface pb-2">কেন শিবিরে যোগ দেবেন?</h3>
                    <ul class="space-y-3 text-sm text-info">
                        <li class="flex items-start gap-2">
                            <span class="text-accent-1 font-bold mt-0.5">✓</span>
                            <span>কোরআন ও সুন্নাহর আলোকে আত্মগঠন ও চরিত্র বিনির্মাণ</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-accent-1 font-bold mt-0.5">✓</span>
                            <span>মেধা ও নেতৃত্বের গুণাবলী উন্নয়নে বিশেষ প্রশিক্ষণ কার্যক্রম</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-accent-1 font-bold mt-0.5">✓</span>
                            <span>দেশের সৎ ও যোগ্য ভবিষ্যত নেতৃত্ব তৈরিতে সক্রিয় ভূমিকা</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-accent-1 font-bold mt-0.5">✓</span>
                            <span>সমাজসেবা, দুর্যোগ সহায়তা ও জনকল্যাণমূলক কাজে অংশগ্রহণ</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-accent/5 border border-accent/20 rounded-lg p-6 space-y-2">
                    <h4 class="font-display text-sm font-bold text-accent">আবেদনের পরের ধাপ</h4>
                    <p class="text-xs text-info/80 leading-relaxed">
                        আবেদন জমা দেওয়ার পর {{ $siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী দক্ষিণ' }}র একজন দায়িত্বশীল শীঘ্রই আপনার সাথে যোগাযোগ করবেন এবং পরবর্তী পদক্ষেপ জানাবেন।
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
