@extends('layouts.admin')

@section('title', 'প্রোফাইল সেটিংস ও নিরাপত্তা')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">
    <!-- Top Header & User Overview Card -->
    <div class="bg-primary border border-surface rounded-2xl p-6 sm:p-8 shadow-xs relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-accent-1/5 rounded-full blur-3xl -translate-y-12 translate-x-12 pointer-events-none"></div>

        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 relative z-10">
            <div class="flex items-center gap-4">
                <!-- User Avatar / Initials -->
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-accent to-accent-1 text-primary flex items-center justify-center font-display font-bold text-2xl shadow-md shadow-accent/15 flex-shrink-0">
                    {{ mb_substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="space-y-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="font-display text-xl sm:text-2xl font-bold text-info">{{ Auth::user()->name }}</h1>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ Auth::user()->isSuperAdmin() ? 'bg-accent-2/10 text-accent-2 border border-accent-2/20' : 'bg-surface text-accent border border-surface-alt' }}">
                            {{ Auth::user()->isSuperAdmin() ? 'সুপার অ্যাডমিন' : 'কন্টেন্ট এডিটর' }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            সক্রিয় অ্যাকাউন্ট (Active)
                        </span>
                    </div>
                    <p class="text-xs text-neutral-2 flex items-center gap-3 flex-wrap">
                        <span>ইমেইল: <strong class="text-accent">{{ Auth::user()->email }}</strong></span>
                        <span>•</span>
                        <span>যুক্ত হয়েছেন: {{ Auth::user()->created_at->format('d M, Y') }}</span>
                    </p>
                </div>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-surface hover:bg-surface-alt text-accent transition-colors no-underline">
                <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>ড্যাশবোর্ডে ফিরে যান</span>
            </a>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left 2 Columns: Forms -->
        <div class="lg:col-span-2 space-y-6">
            <!-- 1. Profile Information -->
            <div class="bg-primary border border-surface rounded-2xl p-6 sm:p-7 shadow-xs">
                @include('profile.partials.update-profile-information-form', ['user' => Auth::user()])
            </div>

            <!-- 2. Password Update -->
            <div class="bg-primary border border-surface rounded-2xl p-6 sm:p-7 shadow-xs">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Right 1 Column: Security Overview & Danger Zone -->
        <div class="space-y-6">
            <!-- Security Overview Card -->
            <div class="bg-primary border border-surface rounded-2xl p-6 space-y-4 shadow-xs">
                <h3 class="font-display text-sm font-bold text-accent uppercase tracking-wider flex items-center gap-2 border-b border-surface pb-2">
                    <svg class="w-4 h-4 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span>অ্যাকাউন্ট নিরাপত্তা স্থিতি</span>
                </h3>

                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between p-2.5 bg-surface/30 rounded-xl border border-surface">
                        <span class="text-neutral-2 font-medium">অ্যাক্সেস পারমিশন:</span>
                        <span class="font-bold text-accent">{{ Auth::user()->isSuperAdmin() ? 'সম্পূর্ণ প্রশাসনিক ক্ষমতা' : 'কন্টেন্ট সম্পাদনা' }}</span>
                    </div>

                    <div class="flex items-center justify-between p-2.5 bg-surface/30 rounded-xl border border-surface">
                        <span class="text-neutral-2 font-medium">ইমেইল ভেরিফিকেশন:</span>
                        <span class="font-bold {{ Auth::user()->hasVerifiedEmail() ? 'text-emerald-700' : 'text-amber-700' }}">
                            {{ Auth::user()->hasVerifiedEmail() ? '✓ ভেরিফায়েড' : 'অযাচাইকৃত' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between p-2.5 bg-surface/30 rounded-xl border border-surface">
                        <span class="text-neutral-2 font-medium">পাসওয়ার্ড এনক্রিপশন:</span>
                        <span class="font-bold text-info">Bcrypt (256-bit)</span>
                    </div>

                    <div class="flex items-center justify-between p-2.5 bg-surface/30 rounded-xl border border-surface">
                        <span class="text-neutral-2 font-medium">বর্তমান সেশন:</span>
                        <span class="font-bold text-emerald-700 flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>সক্রিয় (Active)</span>
                        </span>
                    </div>
                </div>

                <div class="p-3 bg-neutral-1/60 rounded-xl border border-surface text-[11px] text-neutral-2 leading-relaxed">
                    পাসওয়ার্ড সুরক্ষিত রাখতে প্রতি ৩-৬ মাস অন্তর পাসওয়ার্ড পরিবর্তন করুন এবং কখনোই আপনার লগইন তথ্য অন্যদের সাথে শেয়ার করবেন না।
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-primary border border-rose-200 rounded-2xl p-6 shadow-xs">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection
