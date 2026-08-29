<x-guest-layout>
    <x-slot name="title">পাসওয়ার্ড নিশ্চিতকরণ (Confirm Password)</x-slot>

    <div class="bg-white border border-surface rounded-2xl shadow-xl shadow-accent/5 overflow-hidden transition-all">
        <!-- Top Colored Accent Stripe -->
        <div class="h-1.5 w-full bg-gradient-to-r from-accent via-accent-1 to-accent"></div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Branding Header -->
            <div class="text-center space-y-2">
                <div class="w-12 h-12 bg-amber-50 text-amber-700 rounded-xl flex items-center justify-center mx-auto mb-1 border border-amber-200">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h1 class="font-display text-xl sm:text-2xl font-bold text-accent">পাসওয়ার্ড নিশ্চিত করুন</h1>
                <p class="text-xs text-neutral-2">এটি অ্যাপ্লিকেশনের একটি সুরক্ষিত অংশ। এগিয়ে যাওয়ার আগে অনুগ্রহ করে আপনার পাসওয়ার্ড পুনরায় নিশ্চিত করুন।</p>
            </div>

            @if ($errors->any())
                <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs text-rose-800 space-y-1">
                    <div class="font-bold flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>ভুল পাসওয়ার্ড প্রদান করা হয়েছে।</span>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
                @csrf

                <!-- Password -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-bold text-info uppercase tracking-wider">
                        পাসওয়ার্ড (Password)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-neutral-1/30 border border-neutral-2/30 rounded-xl text-info focus:bg-white focus:border-accent focus:ring-2 focus:ring-accent/10 outline-none transition-all">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full bg-accent hover:bg-on-primary text-primary font-bold text-sm py-3 px-5 rounded-xl transition-all shadow-md shadow-accent/10 hover:shadow-lg hover:shadow-accent/20 flex items-center justify-center gap-2 group">
                        <span>নিশ্চিত করুন (Confirm)</span>
                        <svg class="w-4 h-4 text-accent-1 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
