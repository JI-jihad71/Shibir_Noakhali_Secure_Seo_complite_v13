<x-guest-layout>
    <x-slot name="title">লগইন (Login)</x-slot>

    <div class="bg-white border border-surface rounded-2xl shadow-xl shadow-accent/5 overflow-hidden transition-all">
        <!-- Top Colored Accent Stripe -->
        <div class="h-1.5 w-full bg-gradient-to-r from-accent via-accent-1 to-accent"></div>

        <div class="p-6 sm:p-8 space-y-6">
            <!-- Branding Header -->
            <div class="text-center space-y-2">
                <a href="{{ url('/') }}" class="inline-flex justify-center mb-1 no-underline">
                    @php $siteLogo = \App\Models\SiteSetting::get('site_logo'); @endphp
                    @if($siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo))
                        <img src="{{ storage_file_url($siteLogo) }}" alt="Logo" class="h-12 w-auto max-w-[140px] object-contain mx-auto">
                    @else
                        <div class="w-12 h-12 bg-accent text-primary rounded-xl flex items-center justify-center font-bold text-lg shadow-sm">
                            <span class="font-display text-accent-1">বিআই</span>
                        </div>
                    @endif
                </a>
                <h1 class="font-display text-xl sm:text-2xl font-bold text-accent">প্রশাসনিক প্যানেল</h1>
                <p class="text-xs text-neutral-2">আপনার অনুমোদিত অ্যাডমিন ক্রেডেনশিয়াল দিয়ে প্রবেশ করুন</p>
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
                        <span>লগইন ব্যর্থ হয়েছে:</span>
                    </div>
                    <ul class="list-disc list-inside text-[11px] space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{ showPassword: false }">
                @csrf

                <!-- Email Address -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-bold text-info uppercase tracking-wider">
                        ইমেইল ঠিকানা (Email)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"></path>
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@shibir.org.bd" class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-neutral-1/30 border border-neutral-2/30 rounded-xl text-info placeholder:text-neutral-400 focus:bg-white focus:border-accent focus:ring-2 focus:ring-accent/10 outline-none transition-all">
                    </div>
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-xs font-bold text-info uppercase tracking-wider">
                            পাসওয়ার্ড (Password)
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-accent hover:text-accent-1 font-semibold transition-colors no-underline">
                                পাসওয়ার্ড ভুলে গেছেন?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-neutral-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full pl-10 pr-10 py-2.5 text-sm bg-neutral-1/30 border border-neutral-2/30 rounded-xl text-info placeholder:text-neutral-400 focus:bg-white focus:border-accent focus:ring-2 focus:ring-accent/10 outline-none transition-all">
                        <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-neutral-2 hover:text-accent focus:outline-none" aria-label="Toggle password visibility">
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <svg x-show="showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded border-neutral-300 text-accent focus:ring-accent focus:ring-offset-0 transition-colors">
                        <span class="text-xs font-medium text-neutral-2">লগইন তথ্য মনে রাখুন</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full bg-accent hover:bg-on-primary text-primary font-bold text-sm py-3 px-5 rounded-xl transition-all shadow-md shadow-accent/10 hover:shadow-lg hover:shadow-accent/20 flex items-center justify-center gap-2 group">
                        <span>লগইন করুন (Log In)</span>
                        <svg class="w-4 h-4 text-accent-1 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Security Note Footer Card -->
        <div class="px-6 py-3.5 bg-neutral-1/60 border-t border-surface flex items-center justify-center gap-2 text-[11px] text-neutral-2">
            <svg class="w-3.5 h-3.5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            <span>নিরাপদ ও এনক্রিপ্টেড সেশন (256-bit SSL Protected)</span>
        </div>
    </div>
</x-guest-layout>
