<section class="space-y-6">
    <div class="border-b border-surface pb-4">
        <div class="flex items-center gap-2 mb-1">
            <div class="w-8 h-8 rounded-lg bg-accent/10 text-accent flex items-center justify-center font-bold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <h2 class="font-display text-lg font-bold text-accent">ব্যক্তিগত তথ্য (Profile Information)</h2>
        </div>
        <p class="text-xs text-neutral-2">আপনার অ্যাকাউন্টের নাম ও অফিসিয়াল ইমেইল ঠিকানা আপডেট করুন।</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        <!-- Full Name -->
        <div class="space-y-1.5">
            <label for="name" class="block text-xs font-bold text-info uppercase tracking-wider">
                পূর্ণ নাম (Full Name) <span class="text-accent-2">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" placeholder="আপনার পূর্ণ নাম" class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-neutral-1/30 border border-neutral-2/30 rounded-xl text-info focus:bg-white focus:border-accent focus:ring-2 focus:ring-accent/10 outline-none transition-all">
            </div>
            <x-input-error class="mt-1" :messages="$errors->get('name')" />
        </div>

        <!-- Email Address -->
        <div class="space-y-1.5">
            <label for="email" class="block text-xs font-bold text-info uppercase tracking-wider">
                ইমেইল ঠিকানা (Email Address) <span class="text-accent-2">*</span>
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path>
                    </svg>
                </div>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" placeholder="admin@shibir.org.bd" class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-neutral-1/30 border border-neutral-2/30 rounded-xl text-info focus:bg-white focus:border-accent focus:ring-2 focus:ring-accent/10 outline-none transition-all">
            </div>
            <x-input-error class="mt-1" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 space-y-1 mt-2">
                    <p class="font-medium">আপনার ইমেইল ঠিকানাটি এখনও যাচাই (Unverified) করা হয়নি।</p>
                    <button form="send-verification" class="text-accent underline font-semibold hover:text-accent-1">
                        যাচাইকরণ ইমেইল পুনরায় পাঠান (Resend Verification Email)
                    </button>
                    @if (session('status') === 'verification-link-sent')
                        <p class="font-bold text-emerald-700 mt-1">
                            ✓ আপনার ইমেইল ঠিকানায় নতুন একটি ভেরিফিকেশন লিংক পাঠানো হয়েছে।
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Role (Read Only Display) -->
        <div class="space-y-1.5">
            <label class="block text-xs font-bold text-neutral-2 uppercase tracking-wider">
                প্রশাসনিক ভূমিকা (Assigned Role)
            </label>
            <div class="flex items-center gap-2 p-2.5 bg-neutral-1/50 border border-surface rounded-xl text-xs font-semibold text-info">
                <span class="px-2 py-0.5 rounded-md {{ $user->isSuperAdmin() ? 'bg-accent-2 text-white' : 'bg-surface text-accent' }}">
                    {{ $user->isSuperAdmin() ? 'সুপার অ্যাডমিনিস্ট্রেটর (Super Admin)' : 'কন্টেন্ট এডিটর (Content Editor)' }}
                </span>
                <span class="text-neutral-400">• ভূমিকা পরিবর্তন শুধুমাত্র সুপার অ্যাডমিনদের মাধ্যমে সম্ভব।</span>
            </div>
        </div>

        <!-- Submit & Status Feedback -->
        <div class="flex items-center justify-between pt-2 border-t border-surface">
            <div>
                @if (session('status') === 'profile-updated')
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 3000)"
                        class="text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200 flex items-center gap-1.5"
                    >
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>প্রোফাইল সফলভাবে আপডেট হয়েছে!</span>
                    </div>
                @endif
            </div>

            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-accent hover:bg-on-primary text-primary font-bold text-xs rounded-xl transition-all shadow-sm">
                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>তথ্য সংরক্ষণ করুন (Save)</span>
            </button>
        </div>
    </form>
</section>
