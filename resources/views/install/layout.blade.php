<!DOCTYPE html>
<html lang="bn" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=5">
    <title>@yield('title', 'ওয়েব ইনস্টলেশন উইজার্ড') — বাংলাদেশ ইসলামী ছাত্রশিবির</title>
    
    <!-- Fonts & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body bg-[#F8FAFC] text-slate-800 min-h-screen flex flex-col justify-between antialiased selection:bg-[#00B3F1] selection:text-white">

    <!-- Header -->
    <header class="bg-gradient-to-r from-[#114575] via-[#0c3358] to-[#114575] text-white py-4 sm:py-5 border-b border-sky-900/40 shadow-md">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 sm:w-11 h-10 sm:h-11 bg-white/10 text-[#00B3F1] flex items-center justify-center rounded-xl font-bold text-lg border border-white/20 shadow-xs backdrop-blur-sm">
                    <span class="font-display text-[#00B3F1] font-bold">বিআই</span>
                </div>
                <div>
                    <h1 class="font-display text-base sm:text-lg font-bold text-white leading-tight">বাংলাদেশ ইসলামী ছাত্রশিবির</h1>
                    <p class="text-xs text-sky-200">নোয়াখালী জেলা দক্ষিণ শাখা — ইনস্টলেশন ও সেটআপ</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-sky-200 border border-white/15 backdrop-blur-sm shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#00B3F1] animate-pulse"></span>
                    <span>v1.0.0 Wizard</span>
                </span>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-grow max-w-4xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-10">
        
        <!-- Step Progress Bar -->
        @php
            $currentStep = $step ?? 1;
        @endphp
        <div class="mb-6 sm:mb-8 bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="grid grid-cols-4 gap-2 text-center text-xs font-semibold">
                <!-- Step 1 -->
                <div class="flex flex-col items-center gap-1.5 {{ $currentStep >= 1 ? 'text-[#114575]' : 'text-slate-400' }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-all {{ $currentStep >= 1 ? 'bg-gradient-to-br from-[#00B3F1] to-[#0284c7] text-white shadow-xs' : 'bg-slate-100 text-slate-400' }}">
                        {{ $currentStep > 1 ? '✓' : '১' }}
                    </div>
                    <span class="hidden xs:inline">রিকোয়ারমেন্টস</span>
                    <span class="xs:hidden">ধাপ ১</span>
                </div>

                <!-- Step 2 -->
                <div class="flex flex-col items-center gap-1.5 {{ $currentStep >= 2 ? 'text-[#114575]' : 'text-slate-400' }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-all {{ $currentStep >= 2 ? 'bg-gradient-to-br from-[#00B3F1] to-[#0284c7] text-white shadow-xs' : 'bg-slate-100 text-slate-400' }}">
                        {{ $currentStep > 2 ? '✓' : '২' }}
                    </div>
                    <span class="hidden xs:inline">ডাটাবেজ</span>
                    <span class="xs:hidden">ধাপ ২</span>
                </div>

                <!-- Step 3 -->
                <div class="flex flex-col items-center gap-1.5 {{ $currentStep >= 3 ? 'text-[#114575]' : 'text-slate-400' }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-all {{ $currentStep >= 3 ? 'bg-gradient-to-br from-[#00B3F1] to-[#0284c7] text-white shadow-xs' : 'bg-slate-100 text-slate-400' }}">
                        {{ $currentStep > 3 ? '✓' : '৩' }}
                    </div>
                    <span class="hidden xs:inline">অ্যাডমিন একাউন্ট</span>
                    <span class="xs:hidden">ধাপ ৩</span>
                </div>

                <!-- Step 4 -->
                <div class="flex flex-col items-center gap-1.5 {{ $currentStep >= 4 ? 'text-[#114575]' : 'text-slate-400' }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs transition-all {{ $currentStep >= 4 ? 'bg-gradient-to-br from-[#00B3F1] to-[#0284c7] text-white shadow-xs' : 'bg-slate-100 text-slate-400' }}">
                        {{ $currentStep >= 4 ? '৪' : '৪' }}
                    </div>
                    <span class="hidden xs:inline">ইনস্টলেশন</span>
                    <span class="xs:hidden">ধাপ ৪</span>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('error') || $errors->has('error') || $errors->has('install_error') || $errors->has('db_error'))
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-xs sm:text-sm flex items-start gap-3 shadow-xs">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="leading-relaxed">
                    {{ session('error') ?? $errors->first('error') ?? $errors->first('install_error') ?? $errors->first('db_error') }}
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-xs sm:text-sm flex items-center gap-3 shadow-xs">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Card Content -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs p-5 sm:p-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200/80 py-4 text-center text-xs text-slate-500">
        <p>© {{ date('Y') }} বাংলাদেশ ইসলামী ছাত্রশিবির — নোয়াখালী জেলা দক্ষিণ শাখা। সর্বস্বত্ব সংরক্ষিত।</p>
    </footer>

</body>
</html>
