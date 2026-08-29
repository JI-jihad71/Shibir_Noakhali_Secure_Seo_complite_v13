@extends('install.layout', ['step' => 1])

@section('title', 'ধাপ ১: সার্ভার রিকোয়ারমেন্টস চেক')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-xl sm:text-2xl font-bold text-accent">সার্ভার ও সিস্টেম পরিবেশ পরীক্ষা</h2>
        <p class="text-sm text-info/80 mt-1">ইনস্টলেশন শুরু করার পূর্বে সার্ভার কনফিগারেশন এবং পারমিশন সঠিকভাবে প্রস্তুত কিনা তা যাচাই করুন।</p>
    </div>

    <!-- 1. PHP Version -->
    <div class="border border-surface rounded-lg p-4 space-y-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="font-bold text-sm text-accent">PHP সংস্করণ (PHP Version)</span>
                <span class="text-xs text-neutral-2 font-mono">ন্যূনতম v{{ $minPhpVersion }} আবশ্যক (বর্তমান: v{{ $currentPhpVersion }})</span>
            </div>
            @if($phpVersionPass)
                <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded">
                    ✓ উত্তীর্ণ
                </span>
            @else
                <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-600 bg-rose-50 px-2.5 py-1 rounded">
                    ✗ ব্যর্থ
                </span>
            @endif
        </div>
        @if(!$phpVersionPass)
            <p class="text-xs text-rose-600 bg-rose-50/60 p-2.5 rounded border border-rose-100">
                আপনার সার্ভারের বর্তমান PHP সংস্করণ (v{{ $currentPhpVersion }}) প্রকল্পের জন্য উপযুক্ত নয়। অনুগ্রহ করে PHP {{ $minPhpVersion }} বা তদূর্ধ্ব ভার্সনে আপগ্রেড করুন।
            </p>
        @endif
    </div>

    <!-- 2. PHP Extensions Grid -->
    <div class="border border-surface rounded-lg p-4 space-y-3">
        <div class="flex items-center justify-between border-b border-surface pb-2">
            <span class="font-bold text-sm text-accent">প্রয়োজনীয় পিএইচপি এক্সটেনশন (PHP Extensions)</span>
            @if($extensionsPass)
                <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded">
                    ✓ সকল এক্সটেনশন সক্রিয়
                </span>
            @else
                <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-600 bg-rose-50 px-2.5 py-1 rounded">
                    ✗ কিছু এক্সটেনশন অনুপস্থিত
                </span>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
            @foreach($extensionResults as $ext => $res)
                <div class="flex items-center justify-between p-2 rounded bg-neutral-1/40 border border-surface/50">
                    <span class="font-medium text-info">{{ $res['label'] }}</span>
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
    <div class="border border-surface rounded-lg p-4 space-y-3">
        <div class="flex items-center justify-between border-b border-surface pb-2">
            <span class="font-bold text-sm text-accent">ফোল্ডার পারমিশন (Directory Permissions)</span>
            @if($foldersPass)
                <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded">
                    ✓ রাইটেবল পারমিশন সঠিক
                </span>
            @else
                <span class="inline-flex items-center gap-1 text-xs font-bold text-rose-600 bg-rose-50 px-2.5 py-1 rounded">
                    ✗ পারমিশন সংক্রান্ত ত্রুটি
                </span>
            @endif
        </div>

        <div class="space-y-2 text-xs">
            @foreach($folderResults as $name => $res)
                <div class="flex items-center justify-between p-2 rounded bg-neutral-1/40 border border-surface/50">
                    <div>
                        <span class="font-semibold text-info">{{ $name }}</span>
                        <span class="text-[11px] text-neutral-2 block font-mono">{{ $res['path'] }}</span>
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
            <div class="text-xs text-rose-700 bg-rose-50 p-3 rounded border border-rose-200 space-y-1">
                <p class="font-bold">সমাধানের নির্দেশনা:</p>
                <p>Linux/cPanel সার্ভারে টার্মিনালে নিচের কমান্ডটি রান করুন অথবা ফাইল ম্যানেজারে ফোল্ডারগুলোর পারমিশন 755 বা 775 করে দিন:</p>
                <code class="block bg-white p-2 rounded border font-mono text-[11px]">chmod -R 775 storage bootstrap/cache</code>
            </div>
        @endif
    </div>

    <!-- Form for Base URL & Proceed -->
    <form method="POST" action="{{ route('install.step1.post') }}" class="space-y-6 pt-4 border-t border-surface">
        @csrf

        <div class="space-y-2">
            <label class="block text-sm font-bold text-accent">
                ওয়েবসাইট বেস URL (Auto-detected Base URL) <span class="text-rose-500">*</span>
            </label>
            <p class="text-xs text-neutral-2">আপনার ওয়েবসাইটের রুট বা লাইভ ডোমেইন লিংক। স্বয়ংক্রিয়ভাবে চিহ্নিত করা হয়েছে, প্রয়োজনে পরিবর্তন করতে পারেন।</p>
            <input type="url" name="app_url" value="{{ old('app_url', $autoAppUrl) }}" required placeholder="https://example.com" class="w-full text-sm font-mono border border-surface rounded px-3.5 py-2.5 focus:ring-accent focus:border-accent">
            <p class="text-xs bg-amber-50 border border-amber-200 text-amber-700 rounded px-3 py-2">
                <strong>⚠️ গুরুত্বপূর্ণ:</strong> এই URL-টি হুবহু সেই ঠিকানা হতে হবে যেটি আপনি ব্রাউজারে ব্যবহার করেন।
                উদাহরণ: XAMPP-এ <code class="font-mono bg-amber-100 px-1">http://localhost/shibir-noakhali</code>,
                লাইভ সার্ভারে <code class="font-mono bg-amber-100 px-1">https://example.com</code>।
                ভুল URL দিলে ছবি ও ফাইল (লোগো, PDF ইত্যাদি) ৪০৪ দেখাবে।
            </p>
            @error('app_url')
                <p class="text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ url()->current() }}" class="text-xs font-semibold text-accent hover:underline inline-flex items-center gap-1">
                🔄 পুনরায় চেক করুন (Re-check)
            </a>

            @if($allPassed)
                <button type="submit" class="bg-accent hover:bg-[#0c3154] text-primary font-bold text-sm px-6 py-2.5 rounded transition-colors inline-flex items-center gap-2">
                    পরবর্তী ধাপ: ডাটাবেজ কনফিগারেশন &rarr;
                </button>
            @else
                <button type="button" disabled class="bg-neutral-2 text-primary font-bold text-sm px-6 py-2.5 rounded cursor-not-allowed opacity-60">
                    রিকোয়ারমেন্টস ঠিক করে এগিয়ে যান
                </button>
            @endif
        </div>
    </form>
</div>
@endsection
