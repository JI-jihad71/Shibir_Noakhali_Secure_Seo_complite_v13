<x-guest-layout>
    <x-slot name="title">ইমেইল যাচাইকরণ (Verify Email)</x-slot>

    <div class="bg-white border border-surface rounded-2xl shadow-xl shadow-accent/5 overflow-hidden transition-all">
        <!-- Top Colored Accent Stripe -->
        <div class="h-1.5 w-full bg-gradient-to-r from-accent via-accent-1 to-accent"></div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Branding Header -->
            <div class="text-center space-y-2">
                <div class="w-12 h-12 bg-accent/10 text-accent rounded-xl flex items-center justify-center mx-auto mb-1 border border-accent/20">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="font-display text-xl sm:text-2xl font-bold text-accent">ইমেইল ঠিকানা যাচাই করুন</h1>
                <p class="text-xs text-neutral-2 max-w-sm mx-auto leading-relaxed">
                    অ্যাকাউন্ট ব্যবহারের পূর্বে আপনার ইমেইল ঠিকানায় পাঠানো ভেরিফিকেশন লিংকে ক্লিক করে অ্যাকাউন্ট নিশ্চিত করুন।
                </p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>আপনার প্রদানকৃত ইমেইলে নতুন একটি ভেরিফিকেশন লিংক পাঠানো হয়েছে।</span>
                </div>
            @endif

            <div class="space-y-3 pt-2">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="w-full bg-accent hover:bg-on-primary text-primary font-bold text-sm py-3 px-5 rounded-xl transition-all shadow-md shadow-accent/10 hover:shadow-lg hover:shadow-accent/20 flex items-center justify-center gap-2 group">
                        <span>পুনরায় ভেরিফিকেশন ইমেইল পাঠান</span>
                        <svg class="w-4 h-4 text-accent-1 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="text-center pt-2">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-accent-2 hover:underline">
                        লগআউট করুন (Log Out)
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
