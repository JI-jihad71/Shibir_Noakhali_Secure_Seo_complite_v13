<!DOCTYPE html>
<html lang="bn" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ইনস্টলেশন সফলভাবে সম্পন্ন হয়েছে — বাংলাদেশ ইসলামী ছাত্রশিবির</title>
    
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
                    <p class="text-xs text-surface">ওয়েব পোর্টাল ও ম্যানেজমেন্ট সিস্টেম</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                    ✓ Installed & Locked
                </span>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-grow max-w-2xl w-full mx-auto px-4 py-12">
        <div class="bg-white border border-surface rounded-xl shadow-md p-8 text-center space-y-6">
            
            <!-- Success Icon -->
            <div class="w-20 h-20 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>

            <div class="space-y-2">
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-accent">আলহামদুলিল্লাহ! ইনস্টলেশন সফল হয়েছে</h2>
                <p class="text-sm text-info/80">আপনার ওয়েবসাইট ও ডাটাবেজ সফলভাবে কনফিগার হয়েছে এবং সম্পূর্ণভাবে ব্যবহারের জন্য প্রস্তুত।</p>
            </div>

            <!-- Security Lock Notice -->
            <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-lg p-4 text-xs text-left space-y-1.5">
                <div class="flex items-center gap-2 font-bold text-amber-800">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span>নিরাপত্তা লক সক্রিয় (Security Lock Active)</span>
                </div>
                <p class="text-amber-800/90 leading-relaxed">
                    সাইটের নিরাপত্তা নিশ্চিত করতে ইনস্টলারটি স্থায়ীভাবে লক করা হয়েছে (<code class="font-mono bg-amber-100 px-1 py-0.5 rounded">storage/installed.lock</code>)। এখন থেকে <code class="font-mono bg-amber-100 px-1 py-0.5 rounded">/install</code> রাউটে আর কোনোভাবে প্রবেশ করা যাবে না।
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('login') }}" class="w-full sm:w-auto bg-accent hover:bg-[#0c3154] text-primary font-bold text-sm px-6 py-3 rounded-md transition-colors shadow-sm inline-flex items-center justify-center gap-2 no-underline">
                    অ্যাডমিন প্যানেলে লগইন করুন &rarr;
                </a>

                <a href="{{ route('home') }}" class="w-full sm:w-auto bg-neutral-1 hover:bg-neutral-2/40 text-accent font-bold text-sm px-6 py-3 rounded-md transition-colors border border-surface inline-flex items-center justify-center gap-2 no-underline">
                    🌐 মূল ওয়েবসাইট দেখুন
                </a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-surface py-4 text-center text-xs text-neutral-2">
        <p>© {{ date('Y') }} বাংলাদেশ ইসলামী ছাত্রশিবির — নোয়াখালী জেলা দক্ষিণ শাখা। সর্বস্বত্ব সংরক্ষিত।</p>
    </footer>

</body>
</html>
