@extends('layouts.admin')

@section('title', 'নতুন অ্যাডমিন ইউজার তৈরি')

@section('content')
<div class="space-y-6 max-w-2xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">নতুন অ্যাডমিন ইউজার তৈরি</h1>
            <p class="text-sm text-neutral-2">নতুন অ্যাডমিন বা এডিটরের তথ্য দিন</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-sm text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
            &larr; তালিকায় ফিরে যান
        </a>
    </div>

    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-primary border border-surface rounded-xs p-6 space-y-4">
        @csrf

        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">পূর্ণ নাম <span class="text-accent-2">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
        </div>

        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">ইমেইল ঠিকানা <span class="text-accent-2">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
        </div>

        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">রোল / দায়িত্বের স্তর <span class="text-accent-2">*</span></label>
            <select name="role" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                <option value="content_editor" {{ old('role') == 'content_editor' ? 'selected' : '' }}>কন্টেন্ট এডিটর (সংবাদ, ইভেন্ট, গ্যালারি ও প্রকাশনা এন্ট্রি)</option>
                <option value="super_admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>সুপার অ্যাডমিন (সকল মডিউল + সেটিংস + ইউজার ব্যবস্থাপনা)</option>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">পাসওয়ার্ড <span class="text-accent-2">*</span></label>
                <input type="password" name="password" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">পাসওয়ার্ড নিশ্চিত করুন <span class="text-accent-2">*</span></label>
                <input type="password" name="password_confirmation" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-surface">
            <button type="submit" class="bg-accent text-primary font-medium text-sm py-2.5 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                ইউজার তৈরি করুন
            </button>
            <a href="{{ route('admin.users.index') }}" class="bg-neutral-1 text-on-primary font-medium text-sm py-2.5 px-5 rounded-xs hover:bg-surface transition-colors no-underline">
                বাতিল
            </a>
        </div>
    </form>
</div>
@endsection
