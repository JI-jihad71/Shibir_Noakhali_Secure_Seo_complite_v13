<!DOCTYPE html>
<html lang="bn" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ওয়েব ইনস্টলেশন উইজার্ড') — বাংলাদেশ ইসলামী ছাত্রশিবির</title>
    
    <!-- Fonts & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body bg-[#F0F4F8] text-info min-h-screen flex flex-col justify-between antialiased selection:bg-accent selection:text-primary">

    <!-- Header -->
    <header class="bg-accent text-primary py-4 border-b border-accent shadow-sm">
        <div class="max-w-4xl mx-auto px-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary text-accent flex items-center justify-center rounded font-bold text-lg border border-white/20">
                    <span class="font-display text-accent-1 font-bold">বিআই</span>
                </div>
                <div>
                    <h1 class="font-display text-lg font-bold text-primary leading-tight">বাংলাদেশ ইসলামী ছাত্রশিবির</h1>
                    <p class="text-xs text-surface">ওয়েব ইনস্টলেশন ও সেটআপ উইজার্ড</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold bg-white/10 text-white border border-white/20">
                    v1.0.0 Setup
                </span>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-grow max-w-4xl w-full mx-auto px-4 py-8">
        
        <!-- Step Progress Bar -->
        @php
            $currentStep = $step ?? 1;
        @endphp
        <div class="mb-8 bg-white border border-surface rounded-lg p-4 shadow-sm">
            <div class="grid grid-cols-4 gap-2 text-center text-xs font-semibold">
                <div class="flex flex-col items-center gap-1.5 {{ $currentStep >= 1 ? 'text-accent' : 'text-neutral-2' }}">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs {{ $currentStep >= 1 ? 'bg-accent text-primary' : 'bg-neutral-1 text-neutral-2' }}">
                        ১
                    </div>
                    <span>রিকোয়ারমেন্টস</span>
                </div>
                <div class="flex flex-col items-center gap-1.5 {{ $currentStep >= 2 ? 'text-accent' : 'text-neutral-2' }}">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs {{ $currentStep >= 2 ? 'bg-accent text-primary' : 'bg-neutral-1 text-neutral-2' }}">
                        ২
                    </div>
                    <span>ডাটাবেজ</span>
                </div>
                <div class="flex flex-col items-center gap-1.5 {{ $currentStep >= 3 ? 'text-accent' : 'text-neutral-2' }}">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs {{ $currentStep >= 3 ? 'bg-accent text-primary' : 'bg-neutral-1 text-neutral-2' }}">
                        ৩
                    </div>
                    <span>অ্যাডমিন একাউন্ট</span>
                </div>
                <div class="flex flex-col items-center gap-1.5 {{ $currentStep >= 4 ? 'text-accent' : 'text-neutral-2' }}">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs {{ $currentStep >= 4 ? 'bg-accent text-primary' : 'bg-neutral-1 text-neutral-2' }}">
                        ৪
                    </div>
                    <span>ইনস্টলেশন</span>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('error') || $errors->has('error') || $errors->has('install_error') || $errors->has('db_error'))
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-lg text-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="leading-relaxed">
                    {{ session('error') ?? $errors->first('error') ?? $errors->first('install_error') ?? $errors->first('db_error') }}
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-lg text-sm flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Card Content -->
        <div class="bg-white border border-surface rounded-lg shadow-sm p-6 sm:p-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-surface py-4 text-center text-xs text-neutral-2">
        <p>© {{ date('Y') }} বাংলাদেশ ইসলামী ছাত্রশিবির — নোয়াখালী জেলা দক্ষিণ শাখা। সর্বস্বত্ব সংরক্ষিত।</p>
    </footer>

</body>
</html>
