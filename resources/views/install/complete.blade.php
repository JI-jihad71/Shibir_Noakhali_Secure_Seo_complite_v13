<!DOCTYPE html>
<html lang="bn" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, maximum-scale=5">
    <title>ইনস্টলেশন সফলভাবে সম্পন্ন হয়েছে — বাংলাদেশ ইসলামী ছাত্রশিবির</title>
    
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
                    <p class="text-xs text-sky-200">নোয়াখালী জেলা দক্ষিণ শাখা — ইনস্টলেশন সম্পন্ন</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 backdrop-blur-sm shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>✓ Installed & Locked</span>
                </span>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-grow max-w-2xl w-full mx-auto px-4 sm:px-6 py-10 sm:py-14">
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm p-6 sm:p-10 text-center space-y-6">
            
            <!-- Success Icon -->
            <div class="w-20 h-20 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center border-2 border-emerald-200 shadow-xs animate-bounce">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>

            <div class="space-y-2">
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#114575]">আলহামদুলিল্লাহ! ইনস্টলেশন সফল হয়েছে</h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">আপনার ওয়েবসাইট ও ডাটাবেজ সফলভাবে কনফিগার হয়েছে এবং সম্পূর্ণভাবে ব্যবহারের জন্য প্রস্তুত।</p>
            </div>

            <!-- Security Status Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-left">
                <div class="bg-emerald-50/80 border border-emerald-200 text-emerald-900 rounded-xl p-3.5 space-y-1">
                    <div class="flex items-center gap-2 font-bold text-emerald-800">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>ফায়ারওয়াল (WAF) সক্রিয়</span>
                    </div>
                    <p class="text-emerald-800/90 text-[11px] leading-relaxed">
                        ডিরেক্টরি প্রোবিং (১০ বার লিমিট), ব্রুট-ফোর্স প্রটেকশন ও হনিপট সক্রিয় রয়েছে।
                    </p>
                </div>

                <div class="bg-blue-50/80 border border-blue-200 text-blue-900 rounded-xl p-3.5 space-y-1">
                    <div class="flex items-center gap-2 font-bold text-blue-800">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span>২-ফ্যাক্টর (2FA) প্রস্তুত</span>
                    </div>
                    <p class="text-blue-800/90 text-[11px] leading-relaxed">
                        অ্যাডমিন প্যানেলের সিকিউরিটি সেটিংস থেকে যেকোনো সময় 2FA চালু করতে পারবেন।
                    </p>
                </div>
            </div>

            <!-- Security Lock Notice -->
            <div class="bg-amber-50/80 border border-amber-200 text-amber-900 rounded-xl p-4 sm:p-5 text-xs text-left space-y-1.5">
                <div class="flex items-center gap-2 font-bold text-amber-800">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span>নিরাপত্তা লক সক্রিয় (Security Lock Active)</span>
                </div>
                <p class="text-amber-800/90 leading-relaxed">
                    সাইটের নিরাপত্তা নিশ্চিত করতে ইনস্টলারটি স্থায়ীভাবে লক করা হয়েছে (<code class="font-mono bg-white px-1.5 py-0.5 rounded border border-amber-200 text-amber-900">storage/installed.lock</code>)। এখন থেকে <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-amber-200 text-amber-900">/install</code> রাউটে আর কোনোভাবে প্রবেশ করা যাবে না।
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('login') }}" class="w-full sm:w-auto bg-gradient-to-r from-[#00B3F1] to-[#0284c7] hover:from-[#0096cc] hover:to-[#0369a1] text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-xl transition-all shadow-md inline-flex items-center justify-center gap-2 no-underline">
                    <span>অ্যাডমিন প্যানেলে লগইন করুন</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>

                <a href="{{ route('home') }}" class="w-full sm:w-auto bg-slate-100 hover:bg-slate-200 text-[#114575] font-bold text-xs sm:text-sm px-6 py-3 rounded-xl transition-all border border-slate-200 inline-flex items-center justify-center gap-2 no-underline">
                    <span>🌐 মূল ওয়েবসাইট দেখুন</span>
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200/80 py-4 text-center text-xs text-slate-500">
        <p>© {{ date('Y') }} বাংলাদেশ ইসলামী ছাত্রশিবির — নোয়াখালী জেলা দক্ষিণ শাখা। সর্বস্বত্ব সংরক্ষিত।</p>
    </footer>

</body>
</html>
