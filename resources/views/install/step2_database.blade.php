@extends('install.layout', ['step' => 2])

@section('title', 'ধাপ ২: ডাটাবেজ কনফিগারেশন')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-xl sm:text-2xl font-bold text-[#114575]">ডাটাবেজ সংযোগ বিবরণ</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">আপনার MySQL ডাটাবেজের হোস্ট, নাম এবং ক্রেডেনশিয়ালস সঠিকভাবে প্রদান করুন।</p>
    </div>

    <form method="POST" action="{{ route('install.step2.post') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2 space-y-1.5">
                <label class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                    ডাটাবেজ হোস্ট (DB Host) <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="db_host" value="{{ old('db_host', $dbConfig['db_host'] ?? '127.0.0.1') }}" required class="w-full text-sm font-mono border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white">
                @error('db_host') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                    পোর্ট (DB Port) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="db_port" value="{{ old('db_port', $dbConfig['db_port'] ?? '3306') }}" required class="w-full text-sm font-mono border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white">
                @error('db_port') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="space-y-1.5">
            <label class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                ডাটাবেজের নাম (DB Database Name) <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="db_database" value="{{ old('db_database', $dbConfig['db_database'] ?? 'shibir_noakhali') }}" required placeholder="উদাঃ shibir_db" class="w-full text-sm font-mono border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white">
            <p class="text-[11px] text-slate-500">ডাটাবেজটি পূর্বে তৈরি না থাকলে ইনস্টলার তা স্বয়ংক্রিয়ভাবে তৈরি করার চেষ্টা করবে।</p>
            @error('db_database') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                    ইউজারনেম (DB Username) <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="db_username" value="{{ old('db_username', $dbConfig['db_username'] ?? 'root') }}" required placeholder="উদাঃ root বা cPanel DB user" class="w-full text-sm font-mono border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white">
                @error('db_username') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-[#114575] uppercase tracking-wider">
                    পাসওয়ার্ড (DB Password)
                </label>
                <input type="password" name="db_password" value="{{ old('db_password', $dbConfig['db_password'] ?? '') }}" placeholder="পাসওয়ার্ড না থাকলে খালি রাখুন" class="w-full text-sm font-mono border border-slate-300 rounded-xl px-3.5 py-2.5 focus:ring-2 focus:ring-[#00B3F1] focus:border-transparent outline-none bg-white">
                @error('db_password') <span class="text-xs text-rose-600 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="pt-4 border-t border-slate-200/80 flex items-center justify-between">
            <a href="{{ route('install.step1') }}" class="text-xs font-semibold text-slate-500 hover:text-[#114575] inline-flex items-center gap-1 no-underline">
                &larr; পূর্ববর্তী ধাপ
            </a>

            <button type="submit" class="bg-gradient-to-r from-[#00B3F1] to-[#0284c7] hover:from-[#0096cc] hover:to-[#0369a1] text-white font-bold text-xs sm:text-sm px-6 py-2.5 rounded-xl transition-all shadow-md inline-flex items-center gap-2">
                সংযোগ পরীক্ষা ও এগিয়ে যান &rarr;
            </button>
        </div>
    </form>
</div>
@endsection
