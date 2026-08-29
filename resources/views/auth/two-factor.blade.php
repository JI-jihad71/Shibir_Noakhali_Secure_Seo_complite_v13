<x-guest-layout>
    <x-slot name="title">২-ফ্যাক্টর নিরাপত্তা যাচাই (2FA Verification)</x-slot>

    <div class="bg-white border border-surface rounded-2xl shadow-xl shadow-accent/5 overflow-hidden transition-all">
        <!-- Top Colored Accent Stripe -->
        <div class="h-1.5 w-full bg-gradient-to-r from-emerald-600 via-accent-1 to-emerald-600"></div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Branding Header -->
            <div class="text-center space-y-2">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 mb-1 border border-emerald-200 shadow-sm">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h1 class="font-display text-xl sm:text-2xl font-bold text-accent">২-ফ্যাক্টর নিরাপত্তা যাচাই</h1>
                <p class="text-xs text-neutral-2">
                    আপনার ইমেইল <strong class="text-info font-mono">{{ $user->email }}</strong> এ পাঠানো ৬-সংখ্যার ওটিপি কোডটি লিখুন
                </p>
            </div>

            <!-- Session Status Alert -->
            @if (session('status'))
                <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-1">
                    <div class="font-bold flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>যাচাইকরণ ত্রুটি:</span>
                    </div>
                    <ul class="list-disc list-inside text-[11px] space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- 2FA Form -->
            <form method="POST" action="{{ route('2fa.verify') }}" class="space-y-5">
                @csrf

                <!-- OTP Input -->
                <div class="space-y-2 text-center">
                    <label for="code" class="block text-xs font-bold text-info uppercase tracking-wider">
                        ৬-সংখ্যার সিকিউরিটি কোড (OTP Code)
                    </label>
                    <input 
                        id="code" 
                        type="text" 
                        name="code" 
                        maxlength="6" 
                        pattern="[0-9]{6}" 
                        inputmode="numeric" 
                        autocomplete="one-time-code"
                        placeholder="••••••" 
                        required 
                        autofocus
                        class="w-full text-center text-3xl tracking-[12px] font-mono font-bold py-3 px-4 border border-surface rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all bg-surface/30"
                    >
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-xl shadow-lg shadow-emerald-600/20 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>যাচাই করে ড্যাশবোর্ডে প্রবেশ করুন</span>
                </button>
            </form>

            <!-- Resend / Cancel Actions -->
            <div class="pt-4 border-t border-surface flex items-center justify-between text-xs">
                <form method="POST" action="{{ route('2fa.resend') }}">
                    @csrf
                    <button type="submit" class="text-emerald-700 hover:text-emerald-900 font-semibold underline transition-colors">
                        কোড পাননি? পুনরায় ওটিপি পাঠান
                    </button>
                </form>

                <a href="{{ route('login') }}" class="text-neutral-2 hover:text-info transition-colors no-underline">
                    &larr; লগইনে ফিরে যান
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
