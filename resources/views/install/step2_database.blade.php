@extends('install.layout', ['step' => 2])

@section('title', 'ধাপ ২: ডাটাবেজ কনফিগারেশন')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-xl sm:text-2xl font-bold text-accent">ডাটাবেজ সংযোগ বিবরণ</h2>
        <p class="text-sm text-info/80 mt-1">আপনার MySQL ডাটাবেজের হোস্ট, নাম এবং ক্রেডেনশিয়ালস সঠিকভাবে প্রদান করুন।</p>
    </div>

    <form method="POST" action="{{ route('install.step2.post') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2 space-y-1">
                <label class="block text-xs font-bold text-accent uppercase tracking-wider">
                    ডাটাবেজ হোস্ট (DB Host) <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="db_host" value="{{ old('db_host', $dbConfig['db_host'] ?? '127.0.0.1') }}" required class="w-full text-sm font-mono border border-surface rounded px-3 py-2 focus:ring-accent focus:border-accent">
                @error('db_host') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-bold text-accent uppercase tracking-wider">
                    পোর্ট (DB Port) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="db_port" value="{{ old('db_port', $dbConfig['db_port'] ?? '3306') }}" required class="w-full text-sm font-mono border border-surface rounded px-3 py-2 focus:ring-accent focus:border-accent">
                @error('db_port') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="space-y-1">
            <label class="block text-xs font-bold text-accent uppercase tracking-wider">
                ডাটাবেজের নাম (DB Database Name) <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="db_database" value="{{ old('db_database', $dbConfig['db_database'] ?? 'shibir_noakhali') }}" required placeholder="উদাঃ shibir_db" class="w-full text-sm font-mono border border-surface rounded px-3 py-2 focus:ring-accent focus:border-accent">
            <p class="text-[11px] text-neutral-2">ডাটাবেজটি পূর্বে তৈরি না থাকলে ইনস্টলার তা স্বয়ংক্রিয়ভাবে তৈরি করার চেষ্টা করবে।</p>
            @error('db_database') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="block text-xs font-bold text-accent uppercase tracking-wider">
                    ইউজারনেম (DB Username) <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="db_username" value="{{ old('db_username', $dbConfig['db_username'] ?? 'root') }}" required placeholder="উদাঃ root বা cPanel DB user" class="w-full text-sm font-mono border border-surface rounded px-3 py-2 focus:ring-accent focus:border-accent">
                @error('db_username') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1">
                <label class="block text-xs font-bold text-accent uppercase tracking-wider">
                    পাসওয়ার্ড (DB Password)
                </label>
                <input type="password" name="db_password" value="{{ old('db_password', $dbConfig['db_password'] ?? '') }}" placeholder="পাসওয়ার্ড না থাকলে খালি রাখুন" class="w-full text-sm font-mono border border-surface rounded px-3 py-2 focus:ring-accent focus:border-accent">
                @error('db_password') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="pt-4 border-t border-surface flex items-center justify-between">
            <a href="{{ route('install.step1') }}" class="text-xs font-semibold text-neutral-2 hover:text-accent inline-flex items-center gap-1">
                &larr; পূর্ববর্তী ধাপ
            </a>

            <button type="submit" class="bg-accent hover:bg-[#0c3154] text-primary font-bold text-sm px-6 py-2.5 rounded transition-colors inline-flex items-center gap-2">
                সংযোগ পরীক্ষা ও এগিয়ে যান &rarr;
            </button>
        </div>
    </form>
</div>
@endsection
