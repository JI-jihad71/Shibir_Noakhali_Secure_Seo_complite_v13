@extends('install.layout', ['step' => 4])

@section('title', 'ধাপ ৪: চূড়ান্ত ইনস্টলেশন নিশ্চিতকরণ')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-xl sm:text-2xl font-bold text-[#114575]">ইনস্টলেশন তথ্য পর্যালোচনা ও চূড়ান্তকরণ</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">সবকিছু প্রস্তুত। নিচের তথ্যগুলো যাচাই করে "ওয়েবসাইট ইনস্টল করুন" বাটনে ক্লিক করুন।</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
        <!-- Site Info Summary -->
        <div class="border border-slate-200/80 rounded-xl p-4 sm:p-5 bg-slate-50/60 space-y-2.5">
            <h3 class="font-bold text-sm text-[#114575] border-b border-slate-200/80 pb-1.5 flex items-center gap-1.5 font-display">
                <span>🌐 ওয়েব অ্যাপ্লিকেশন বিবরণ</span>
            </h3>
            <div>
                <span class="text-slate-500 block">ওয়েবসাইট URL:</span>
                <span class="font-mono font-semibold text-slate-800 break-all">{{ $appUrl }}</span>
            </div>
            <div>
                <span class="text-slate-500 block">পরিবেশ (Environment):</span>
                <span class="font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded inline-block">Production (নিরাপদ মোড)</span>
            </div>
            <div>
                <span class="text-slate-500 block">ফাইল সার্ভিসিং মোড:</span>
                <span class="font-semibold text-[#00B3F1]">Route-Based Serving (Symlink-Free)</span>
            </div>
        </div>

        <!-- Database Summary -->
        <div class="border border-slate-200/80 rounded-xl p-4 sm:p-5 bg-slate-50/60 space-y-2.5">
            <h3 class="font-bold text-sm text-[#114575] border-b border-slate-200/80 pb-1.5 flex items-center gap-1.5 font-display">
                <span>🗄️ ডাটাবেজ তথ্য</span>
            </h3>
            <div>
                <span class="text-slate-500 block">ডাটাবেজ হোস্ট ও পোর্ট:</span>
                <span class="font-mono font-semibold text-slate-800">{{ $dbConfig['db_host'] }}:{{ $dbConfig['db_port'] }}</span>
            </div>
            <div>
                <span class="text-slate-500 block">ডাটাবেজের নাম:</span>
                <span class="font-mono font-semibold text-slate-800">{{ $dbConfig['db_database'] }}</span>
            </div>
            <div>
                <span class="text-slate-500 block">ব্যবহারকারী (User):</span>
                <span class="font-mono font-semibold text-slate-800">{{ $dbConfig['db_username'] }}</span>
            </div>
        </div>
    </div>

    <!-- Admin Account Summary -->
    <div class="border border-slate-200/80 rounded-xl p-4 sm:p-5 bg-slate-50/60 space-y-2.5 text-xs">
        <h3 class="font-bold text-sm text-[#114575] border-b border-slate-200/80 pb-1.5 flex items-center gap-1.5 font-display">
            <span>👤 তৈরি হতে যাওয়া সুপার অ্যাডমিন</span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <div>
                <span class="text-slate-500 block">অ্যাডমিনের নাম:</span>
                <span class="font-semibold text-slate-800">{{ $adminConfig['name'] }}</span>
            </div>
            <div>
                <span class="text-slate-500 block">ইমেইল ঠিকানা:</span>
                <span class="font-mono font-semibold text-slate-800">{{ $adminConfig['email'] }}</span>
            </div>
        </div>
    </div>

    <!-- What will happen notice -->
    <div class="bg-sky-50/80 border border-sky-200 rounded-xl p-4 text-xs text-[#114575] space-y-2">
        <p class="font-bold flex items-center gap-1.5">
            <svg class="w-4 h-4 text-[#00B3F1]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"></path></svg>
            <span>ইনস্টলেশন প্রক্রিয়া চলাকালীন সিস্টেমে যা ঘটবে:</span>
        </p>
        <ul class="list-disc list-inside space-y-1.5 text-slate-700 pl-1">
            <li>নতুন ও নিরাপদ <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-sky-200 text-sky-900">.env</code> ফাইল তৈরি এবং ইউনিক অ্যাপ্লিকেশন এনক্রিপশন কি জেনারেট হবে।</li>
            <li>ডাটাবেজ টেবিল স্কিমা মাইগ্রেশন এবং প্রাথমিক ডিফল্ট সেটিংস সিড হবে।</li>
            <li>আপনার দেওয়া ক্রেডেনশিয়ালস দিয়ে সুপার অ্যাডমিন অ্যাকাউন্ট সুরক্ষিতভাবে তৈরি হবে।</li>
            <li>ওয়েব অ্যাপ্লিকেশন ফায়ারওয়াল (<span class="font-bold text-[#114575]">WAF</span>), ডিরেক্টরি প্রোবিং অটো-ব্লকিং (১০ বার লিমিট) ও ব্রুট-ফোর্স প্রটেকশন সক্রিয় হবে।</li>
            <li>অ্যাডমিন প্যানেল ২-ফ্যাক্টর অথেন্টিকেশন (<span class="font-bold text-[#114575]">2FA Email OTP</span>) এবং VPN ডিটেকশন সুবিধা কনফিগার হবে।</li>
            <li>শেয়ার্ড/ক্লাউড হোস্টিংয়ে সিমলিংক জটিলতা মুক্ত <span class="font-bold text-[#114575]">Route-Based ফাইল স্টোরেজ সার্ভিসিং</span> সক্রিয় হবে।</li>
            <li>ইনস্টলেশন সফল হওয়ামাত্রই <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-sky-200 text-sky-900">storage/installed.lock</code> তৈরি হয়ে ইনস্টলারটি <span class="font-bold text-rose-600">স্থায়ীভাবে লক</span> হয়ে যাবে।</li>
        </ul>
    </div>

    <form method="POST" action="{{ route('install.step4.run') }}" onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerText = 'ইনস্টল হচ্ছে, অনুগ্রহ করে অপেক্ষা করুন...';" class="pt-4 border-t border-slate-200/80 flex items-center justify-between">
        @csrf

        <a href="{{ route('install.step3') }}" class="text-xs font-semibold text-slate-500 hover:text-[#114575] inline-flex items-center gap-1 no-underline">
            &larr; তথ্য পরিবর্তন করুন
        </a>

        <button type="submit" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-xs sm:text-sm px-8 py-3 rounded-xl transition-all shadow-md inline-flex items-center gap-2">
            <span>🚀 ওয়েবসাইট ইনস্টল করুন</span>
        </button>
    </form>
</div>
@endsection
