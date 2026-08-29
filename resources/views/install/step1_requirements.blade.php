@extends('install.layout', ['step' => 1])

@section('title', 'ধাপ ১: সার্ভার রিকোয়ারমেন্টস চেক')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-xl sm:text-2xl font-bold text-[#114575]">সার্ভার ও সিস্টেম পরিবেশ পরীক্ষা</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">ইনস্টলেশন শুরু করার পূর্বে সার্ভার কনফিগারেশন এবং পারমিশন সঠিকভাবে প্রস্তুত কিনা তা যাচাই করুন।</p>
    </div>

    <!-- 1. PHP Version -->
    <div class="border border-slate-200/80 rounded-xl p-4 sm:p-5 space-y-2.5 bg-slate-50/50">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="font-bold text-sm text-[#114575]">PHP সংস্করণ (PHP Version)</span>
                <span class="text-xs text-slate-500 font-mono">ন্যূনতম v{{ $minPhpVersion }} আবশ্যক (বর্তমান: v{{ $currentPhpVersion }})</span>
            </div>
            @if($phpVersionPass)
                <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full w-fit">
                    ✓ উত্তীর্ণ
                </span>
            @else
                <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-700 bg-rose-100 px-3 py-1 rounded-full w-fit">
                    ✗ ব্যর্থ
                </span>
            @endif
        </div>
        @if(!$phpVersionPass)
            <p class="text-xs text-rose-600 bg-rose-50 p-3 rounded-lg border border-rose-200">
                আপনার সার্ভারের বর্তমান PHP সংস্করণ (v{{ $currentPhpVersion }}) প্রকল্পের জন্য উপযুক্ত নয়। অনুগ্রহ করে PHP {{ $minPhpVersion }} বা তদূর্ধ্ব ভার্সনে আপগ্রেড করুন।
            </p>
        @endif
    </div>

    <!-- 2. PHP Extensions Grid -->
    <div class="border border-slate-200/80 rounded-xl p-4 sm:p-5 space-y-3 bg-slate-50/50">
        <div class="flex items-center justify-between border-b border-slate-200/80 pb-2.5">
            <span class="font-bold text-sm text-[#114575]">প্রয়োজনীয় পিএইচপি এক্সটেনশন (PHP Extensions)</span>
            @if($extensionsPass)
                <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full">
                    ✓ সকল এক্সটেনশন সক্রিয়
                </span>
            @else
                <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-700 bg-rose-100 px-3 py-1 rounded-full">
                    ✗ কিছু এক্সটেনশন অনুপস্থিত
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
            @foreach($extensionResults as $ext => $res)
                <div class="flex items-center justify-between p-2.5 rounded-lg bg-white border border-slate-200/70 shadow-2xs">
                    <span class="font-medium text-slate-700">{{ $res['label'] }}</span>
                    @if($res['pass'])
                        <span class="text-emerald-600 font-bold">✓ সক্রিয়</span>
                    @else
                        <span class="text-rose-600 font-bold">✗ নিষ্ক্রিয়</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <!-- 3. Directory Permissions -->
    <div class="border border-slate-200/80 rounded-xl p-4 sm:p-5 space-y-3 bg-slate-50/50">
        <div class="flex items-center justify-between border-b border-slate-200/80 pb-2.5">
            <span class="font-bold text-sm text-[#114575]">ফোল্ডার পারমিশন (Directory Permissions)</span>
            @if($foldersPass)
                <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full">
                    ✓ রাইটেবল পারমিশন সঠিক
                </span>
            @else
                <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-700 bg-rose-100 px-3 py-1 rounded-full">
                    ✗ পারমিশন সংক্রান্ত ত্রুটি
                </span>
            @endif
        </div>

        <div class="space-y-2 text-xs">
            @foreach($folderResults as $name => $res)
                <div class="flex items-center justify-between p-2.5 rounded-lg bg-white border border-slate-200/70 shadow-2xs">
                    <div>
                        <span class="font-semibold text-slate-800">{{ $name }}</span>
                        <span class="text-[11px] text-slate-400 block font-mono">{{ $res['path'] }}</span>
                    </div>
                    @if($res['pass'])
                        <span class="text-emerald-600 font-bold whitespace-nowrap">✓ Writable</span>
                    @else
                        <span class="text-rose-600 font-bold whitespace-nowrap">✗ Not Writable</span>
                    @endif
                </div>
            @endforeach
        </div>
        @if(!$foldersPass)
            <div class="text-xs text-rose-700 bg-rose-50 p-3 rounded-lg border border-rose-200 space-y-1">
                <p class="font-bold">সমাধানের নির্দেশনা:</p>
                <p>Linux/cPanel সার্ভারে টার্মিনালে নিচের কমান্ডটি রান করুন অথবা ফাইল ম্যানেজারে ফোল্ডারগুলোর পারমিশন 755 বা 775 করে দিন:</p>
                <code class="block bg-white p-2 rounded border font-mono text-[11px]">chmod -R 775 storage bootstrap/cache</code>
            </div>
        @endif
    </div>

    <!-- 4. Website Base URL -->
    <form method="POST" action="{{ route('install.step1.post') }}" class="space-y-4 pt-2">
        @csrf

        <div class="border border-slate-200/80 rounded-xl p-4 sm:p-5 space-y-2 bg-slate-50/50">
            <label for="app_url" class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                ওয়েবসাইটের বেস URL (Website Base URL) <span class="text-rose-500">*</span>
            </label>
            <input
                type="url"
                id="app_url"
                name="app_url"
                value="{{ old('app_url', $autoAppUrl) }}"
                required
                class="w-full text-sm font-mono border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white"
                placeholder="https://yourdomain.com"
            >
            <p class="text-[11px] text-slate-500">আপনার ওয়েবসাইটের সম্পূর্ণ ডোমেন বা সাব-ফোল্ডার পাথ (উদাঃ https://domain.com বা http://localhost/shibir-noakhali)।</p>
            @error('app_url')
                <span class="text-xs text-rose-600 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="pt-4 border-t border-slate-200/80 flex items-center justify-between">
            <button type="button" onclick="window.location.reload();" class="text-xs font-semibold text-slate-500 hover:text-[#114575] inline-flex items-center gap-1">
                🔄 পুনরায় পরীক্ষা করুন
            </button>

            @if($allPassed)
                <button type="submit" class="bg-gradient-to-r from-[#00B3F1] to-[#0284c7] hover:from-[#0096cc] hover:to-[#0369a1] text-white font-bold text-xs sm:text-sm px-6 py-2.5 rounded-xl transition-all shadow-md inline-flex items-center gap-2">
                    পরবর্তী ধাপ: ডাটাবেজ কনফিগারেশন &rarr;
                </button>
            @else
                <button type="submit" class="bg-slate-400 hover:bg-slate-500 text-white font-bold text-xs sm:text-sm px-6 py-2.5 rounded-xl transition-all inline-flex items-center gap-2" onclick="return confirm('কিছু সার্ভার প্রয়োজনীয়তা অনুপস্থিত। আপনি কি তবুও এগিয়ে যেতে চান?');">
                    সতর্কতাসহ এগিয়ে যান &rarr;
                </button>
            @endif
        </div>
    </form>
</div>
@endsection
