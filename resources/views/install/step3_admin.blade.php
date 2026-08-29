@extends('install.layout', ['step' => 3])

@section('title', 'ধাপ ৩: সুপার অ্যাডমিন একাউন্ট তৈরি')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-xl sm:text-2xl font-bold text-[#114575]">সুপার অ্যাডমিন একাউন্ট তৈরি</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">অ্যাডমিন প্যানেলে সম্পূর্ণ নিয়ন্ত্রণের জন্য আপনার ব্যক্তিগত ক্রেডেনশিয়ালস নির্ধারণ করুন। কোনো ডিফল্ট বা দুর্বল পাসওয়ার্ড ব্যবহার করবেন না।</p>
    </div>

    <form method="POST" action="{{ route('install.step3.post') }}" class="space-y-5">
        @csrf

        <div class="space-y-1.5">
            <label class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                অ্যাডমিনের পূর্ণ নাম (Full Name) <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name', $adminConfig['name'] ?? 'Super Administrator') }}" required placeholder="উদাঃ মো. জিয়াউল ইসলাম" class="w-full text-sm border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white">
            @error('name') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                ইমেইল ঠিকানা (Email Address) <span class="text-rose-500">*</span>
            </label>
            <input type="email" name="email" value="{{ old('email', $adminConfig['email'] ?? '') }}" required placeholder="admin@shibir.org.bd" class="w-full text-sm font-mono border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white">
            <p class="text-[11px] text-slate-500">এই ইমেইলটি অ্যাডমিন প্যানেলে লগইন করতে ব্যবহার করা হবে।</p>
            @error('email') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                    পাসওয়ার্ড (Password) <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password" required placeholder="ন্যূনতম ৮ অক্ষরের শক্তিশালী পাসওয়ার্ড" class="w-full text-sm font-mono border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white">
                @error('password') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                    পাসওয়ার্ড নিশ্চিত করুন (Confirm Password) <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password_confirmation" required placeholder="পুনরায় পাসওয়ার্ড লিখুন" class="w-full text-sm font-mono border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200/80 flex items-center justify-between">
            <a href="{{ route('install.step2') }}" class="text-xs font-semibold text-slate-500 hover:text-[#114575] inline-flex items-center gap-1 no-underline">
                &larr; পূর্ববর্তী ধাপ
            </a>

            <button type="submit" class="bg-gradient-to-r from-[#00B3F1] to-[#0284c7] hover:from-[#0096cc] hover:to-[#0369a1] text-white font-bold text-xs sm:text-sm px-6 py-2.5 rounded-xl transition-all shadow-md inline-flex items-center gap-2">
                পরবর্তী ধাপ: পর্যালোচনা ও ইনস্টল &rarr;
            </button>
        </div>
    </form>
</div>
@endsection
