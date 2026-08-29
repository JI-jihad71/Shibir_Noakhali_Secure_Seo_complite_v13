@extends('install.layout', ['step' => 4])

@section('title', 'ধাপ ৪: চূড়ান্ত ইনস্টলেশন নিশ্চিতকরণ')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-xl sm:text-2xl font-bold text-accent">ইনস্টলেশন তথ্য পর্যালোচনা ও চূড়ান্তকরণ</h2>
        <p class="text-sm text-info/80 mt-1">সবকিছু প্রস্তুত। নিচের তথ্যগুলো যাচাই করে "ওয়েবসাইট ইনস্টল করুন" বাটনে ক্লিক করুন।</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
        <!-- Site Info Summary -->
        <div class="border border-surface rounded-lg p-4 bg-neutral-1/30 space-y-2">
            <h3 class="font-bold text-sm text-accent border-b border-surface pb-1">🌐 ওয়েব অ্যাপ্লিকেশন বিবরণ</h3>
            <div>
                <span class="text-neutral-2 block">ওয়েবসাইট URL:</span>
                <span class="font-mono font-semibold text-info">{{ $appUrl }}</span>
            </div>
            <div>
                <span class="text-neutral-2 block">পরিবেশ (Environment):</span>
                <span class="font-semibold text-emerald-700">Production (নিরাপদ মোড)</span>
            </div>
            <div>
                <span class="text-neutral-2 block">ফাইল সার্ভিসিং মোড:</span>
                <span class="font-semibold text-accent">Route-Based Serving (Symlink-Free)</span>
            </div>
        </div>

        <!-- Database Summary -->
        <div class="border border-surface rounded-lg p-4 bg-neutral-1/30 space-y-2">
            <h3 class="font-bold text-sm text-accent border-b border-surface pb-1">🗄️ ডাটাবেজ তথ্য</h3>
            <div>
                <span class="text-neutral-2 block">ডাটাবেজ হোস্ট ও পোর্ট:</span>
                <span class="font-mono font-semibold text-info">{{ $dbConfig['db_host'] }}:{{ $dbConfig['db_port'] }}</span>
            </div>
            <div>
                <span class="text-neutral-2 block">ডাটাবেজের নাম:</span>
                <span class="font-mono font-semibold text-info">{{ $dbConfig['db_database'] }}</span>
            </div>
            <div>
                <span class="text-neutral-2 block">ব্যবহারকারী (User):</span>
                <span class="font-mono font-semibold text-info">{{ $dbConfig['db_username'] }}</span>
            </div>
        </div>
    </div>

    <!-- Admin Account Summary -->
    <div class="border border-surface rounded-lg p-4 bg-neutral-1/30 space-y-2 text-xs">
        <h3 class="font-bold text-sm text-accent border-b border-surface pb-1">👤 তৈরি হতে যাওয়া সুপার অ্যাডমিন</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <div>
                <span class="text-neutral-2 block">অ্যাডমিনের নাম:</span>
                <span class="font-semibold text-info">{{ $adminConfig['name'] }}</span>
            </div>
            <div>
                <span class="text-neutral-2 block">ইমেইল ঠিকানা:</span>
                <span class="font-mono font-semibold text-info">{{ $adminConfig['email'] }}</span>
            </div>
        </div>
    </div>

    <!-- What will happen notice -->
    <div class="bg-blue-50/70 border border-blue-200 rounded-lg p-4 text-xs text-blue-900 space-y-2">
        <p class="font-bold">ইনস্টলেশন প্রক্রিয়া চলাকালীন সিস্টেমে যা ঘটবে:</p>
        <ul class="list-disc list-inside space-y-1 text-blue-800/90 pl-1">
            <li>নতুন ও নিরাপদ <code class="font-mono bg-blue-100 px-1 py-0.5 rounded">.env</code> ফাইল তৈরি এবং ইউনিক অ্যাপ্লিকেশন এনক্রিপশন কি জেনারেট হবে।</li>
            <li>ডাটাবেজ টেবিল স্কিমা মাইগ্রেশন এবং প্রাথমিক ডিফল্ট সেটিংস সিড হবে।</li>
            <li>আপনার দেওয়া ক্রেডেনশিয়ালস দিয়ে সুপার অ্যাডমিন অ্যাকাউন্ট সুরক্ষিতভাবে তৈরি হবে।</li>
            <li>শেয়ার্ড/ক্লাউড হোস্টিংয়ে সিমলিংক জটিলতা মুক্ত <span class="font-bold">Route-Based ফাইল স্টোরেজ সার্ভিসিং</span> সক্রিয় হবে।</li>
            <li>ইনস্টলেশন সফল হওয়ামাত্রই <code class="font-mono bg-blue-100 px-1 py-0.5 rounded">storage/installed.lock</code> তৈরি হয়ে ইনস্টলারটি <span class="font-bold">স্থায়ীভাবে লক</span> হয়ে যাবে।</li>
        </ul>
    </div>

    <form method="POST" action="{{ route('install.step4.run') }}" onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerText = 'ইনস্টল হচ্ছে, অনুগ্রহ করে অপেক্ষা করুন...';" class="pt-4 border-t border-surface flex items-center justify-between">
        @csrf

        <a href="{{ route('install.step3') }}" class="text-xs font-semibold text-neutral-2 hover:text-accent inline-flex items-center gap-1">
            &larr; তথ্য পরিবর্তন করুন
        </a>

        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-primary font-bold text-sm px-8 py-3 rounded-md transition-colors shadow-sm inline-flex items-center gap-2">
            🚀 ওয়েবসাইট ইনস্টল করুন
        </button>
    </form>
</div>
@endsection
