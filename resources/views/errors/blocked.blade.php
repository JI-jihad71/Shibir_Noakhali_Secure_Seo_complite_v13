<!DOCTYPE html>
<html lang="bn" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>প্রবেশাধিকার নিষিদ্ধ (Access Blocked) | বাংলাদেশ ইসলামী ছাত্রশিবির</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-body bg-[#0F172A] text-slate-100 min-h-screen flex items-center justify-center p-4 antialiased selection:bg-rose-500 selection:text-white">
    <div class="max-w-xl w-full bg-[#1E293B] border border-rose-500/30 rounded-xl shadow-2xl p-6 sm:p-8 text-center relative overflow-hidden">
        <!-- Glowing Top Bar -->
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-rose-500 via-amber-500 to-rose-600"></div>

        <!-- Security Badge Icon -->
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-rose-500/10 text-rose-500 mb-6 border border-rose-500/20 shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v2m0-2h2m-2 0H10m4-6V7a4 4 0 00-8 0v4m-2 0h12a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2v-6a2 2 0 012-2z"></path>
            </svg>
        </div>

        <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-white mb-2 tracking-tight">
            অ্যাক্সেস সাময়িকভাবে স্থগিত করা হয়েছে
        </h1>
        <p class="text-rose-400 font-semibold text-sm sm:text-base mb-6">
            নিরাপত্তা সতর্কতা: আপনার আইপি অ্যাড্রেস ফায়ারওয়াল দ্বারা ব্লক করা হয়েছে
        </p>

        <!-- Reason & Details Box -->
        <div class="bg-slate-900/80 border border-slate-700/60 rounded-lg p-4 sm:p-5 text-left text-xs sm:text-sm space-y-3 mb-6">
            <div class="flex items-start justify-between border-b border-slate-800 pb-2">
                <span class="text-slate-400">ব্লক করার কারণ:</span>
                <span class="text-rose-300 font-medium text-right max-w-[65%]">{{ $reason }}</span>
            </div>
            <div class="flex items-center justify-between border-b border-slate-800 pb-2">
                <span class="text-slate-400">আপনার আইপি অ্যাড্রেস:</span>
                <span class="font-mono text-emerald-400 font-bold">{{ $ip }}</span>
            </div>
            <div class="flex items-center justify-between border-b border-slate-800 pb-2">
                <span class="text-slate-400">রেফারেন্স কোড:</span>
                <span class="font-mono text-amber-400 font-bold">{{ $referenceId }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-400">ব্লক কার্যকর সময়:</span>
                <span class="text-slate-300">{{ $blockedAt }}</span>
            </div>
            @if(!empty($expiresAt))
                <div class="flex items-center justify-between pt-1 text-slate-400">
                    <span>স্বয়ংক্রিয় আনব্লক সময়:</span>
                    <span class="text-blue-300 font-medium">{{ $expiresAt }}</span>
                </div>
            @endif
        </div>

        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed mb-6">
            ওয়েবসাইটের তথ্যের নিরাপত্তা ও সার্ভার সুরক্ষায় অননুমোদিত ডিরেক্টরি প্রোবিং, ক্ষতিকর রিকোয়েস্ট বা বারবার ভুল লগইনের কারণে এই পদক্ষেপ নেওয়া হয়েছে। আপনি যদি মনে করেন এটি অনিচ্ছাকৃত বা ভুলবশত হয়েছে, তবে অ্যাডমিন দলের সাথে যোগাযোগ করুন।
        </p>

        <!-- Action / Support Info -->
        <div class="pt-4 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="mailto:noakhali@shibir.org.bd?subject=IP%20Unblock%20Request%20[{{ $referenceId }}]&body=My%20IP:%20{{ $ip }}%0AReference%20ID:%20{{ $referenceId }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md bg-rose-600 hover:bg-rose-500 text-white font-medium text-sm transition-colors no-underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span>সহায়তার জন্য ইমেইল করুন</span>
            </a>
            <button onclick="window.location.reload();" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md bg-slate-800 hover:bg-slate-700 text-slate-200 font-medium text-sm transition-colors border border-slate-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                <span>পুনরায় চেষ্টা করুন</span>
            </button>
        </div>

        <div class="mt-6 text-[11px] text-slate-500">
            বাংলাদেশ ইসলামী ছাত্রশিবির — নোয়াখালী জেলা দক্ষিণ শাখা সাইবার নিরাপত্তা কেন্দ্র
        </div>
    </div>
</body>
</html>
