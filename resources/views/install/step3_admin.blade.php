@extends('install.layout', ['step' => 3])

@section('title', 'ধাপ ৩: সুপার অ্যাডমিন একাউন্ট তৈরি')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-xl sm:text-2xl font-bold text-accent">সুপার অ্যাডমিন একাউন্ট তৈরি</h2>
        <p class="text-sm text-info/80 mt-1">অ্যাডমিন প্যানেলে সম্পূর্ণ নিয়ন্ত্রণের জন্য আপনার ব্যক্তিগত ক্রেডেনশিয়ালস নির্ধারণ করুন। কোনো ডিফল্ট বা দুর্বল পাসওয়ার্ড ব্যবহার করবেন না।</p>
    </div>

    <form method="POST" action="{{ route('install.step3.post') }}" class="space-y-5">
        @csrf

        <div class="space-y-1">
            <label class="block text-xs font-bold text-accent uppercase tracking-wider">
                অ্যাডমিনের পূর্ণ নাম (Full Name) <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name', $adminConfig['name'] ?? 'Super Administrator') }}" required placeholder="উদাঃ মো. জিয়াউল ইসলাম" class="w-full text-sm border border-surface rounded px-3 py-2 focus:ring-accent focus:border-accent">
            @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
        </div>

        <div class="space-y-1">
            <label class="block text-xs font-bold text-accent uppercase tracking-wider">
                ইমেইল ঠিকানা (Email Address) <span class="text-rose-500">*</span>
            </label>
            <input type="email" name="email" value="{{ old('email', $adminConfig['email'] ?? '') }}" required placeholder="admin@shibir.org.bd" class="w-full text-sm font-mono border border-surface rounded px-3 py-2 focus:ring-accent focus:border-accent">
            <p class="text-[11px] text-neutral-2">এই ইমেইলটি অ্যাডমিন প্যানেলে লগইন করতে ব্যবহার করা হবে।</p>
            @error('email') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="block text-xs font-bold text-accent uppercase tracking-wider">
                    পাসওয়ার্ড (Password) <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password" required placeholder="ন্যূনতম ৮ অক্ষরের শক্তিশালী পাসওয়ার্ড" class="w-full text-sm font-mono border border-surface rounded px-3 py-2 focus:ring-accent focus:border-accent">
                @error('password') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-bold text-accent uppercase tracking-wider">
                    পাসওয়ার্ড নিশ্চিত করুন (Confirm Password) <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password_confirmation" required placeholder="পুনরায় পাসওয়ার্ড লিখুন" class="w-full text-sm font-mono border border-surface rounded px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="pt-4 border-t border-surface flex items-center justify-between">
            <a href="{{ route('install.step2') }}" class="text-xs font-semibold text-neutral-2 hover:text-accent inline-flex items-center gap-1">
                &larr; পূর্ববর্তী ধাপ
            </a>

            <button type="submit" class="bg-accent hover:bg-[#0c3154] text-primary font-bold text-sm px-6 py-2.5 rounded transition-colors inline-flex items-center gap-2">
                পরবর্তী ধাপ: পর্যালোচনা ও ইনস্টল &rarr;
            </button>
        </div>
    </form>
</div>
@endsection
