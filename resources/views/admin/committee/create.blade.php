@extends('layouts.admin')

@section('title', 'নতুন দায়িত্বশীল যুক্ত করুন')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">নতুন দায়িত্বশীল যুক্তকরণ</h1>
            <p class="text-sm text-neutral-2">জেলা, থানা বা ক্যাম্পাস শাখার দায়িত্বশীলের বিবরণ লিখুন</p>
        </div>
        <a href="{{ route('admin.committee.index') }}" class="text-sm text-accent bg-surface px-3 py-1.5 rounded-xs hover:bg-surface-alt no-underline">
            &larr; তালিকায় ফিরে যান
        </a>
    </div>

    <form method="POST" action="{{ route('admin.committee.store') }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Bengali Name -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">দায়িত্বশীলের নাম (বাংলা) <span class="text-accent-2">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- English Name -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">Full Name (English)</label>
                <input type="text" name="name_en" value="{{ old('name_en') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Position BN -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">পদবী / দায়িত্ব (বাংলা) <span class="text-accent-2">*</span></label>
                <input type="text" name="position" value="{{ old('position') }}" required placeholder="e.g. জেলা সভাপতি / সাধারণ সম্পাদক" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Position EN -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">Position / Title (English)</label>
                <input type="text" name="position_en" value="{{ old('position_en') }}" placeholder="e.g. District President" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Committee Level -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">কমিটি স্তর <span class="text-accent-2">*</span></label>
                <select name="committee_level" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    <option value="district" {{ old('committee_level') == 'district' ? 'selected' : '' }}>জেলা শাখা (District)</option>
                    <option value="thana" {{ old('committee_level') == 'thana' ? 'selected' : '' }}>থানা শাখা (Thana)</option>
                    <option value="ward_campus" {{ old('committee_level') == 'ward_campus' ? 'selected' : '' }}>ক্যাম্পাস / ওয়ার্ড শাখা</option>
                </select>
            </div>

            <!-- Unit Name -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">শাখা / ইউনিটের নাম</label>
                <input type="text" name="unit_name" value="{{ old('unit_name') }}" placeholder="e.g. বেগমগঞ্জ থানা / নোবিপ্রবি" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Display Order -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">ক্রমবিন্যাস (Display Order) <span class="text-accent-2">*</span></label>
                <input type="number" name="display_order" value="{{ old('display_order', 1) }}" required class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Phone -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">ফোন নম্বর</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+880 1800-000000" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <!-- Email -->
            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">ইমেইল ঠিকানা</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="leader@shibir.org.bd" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>
        </div>

        <!-- Photo Upload -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">ছবি (Photo) <span class="text-xs text-neutral-2">(Passport size/Square recommended, Max: 2MB)</span></label>
            <input type="file" name="photo" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent">
        </div>

        <!-- Bio -->
        <div class="space-y-1">
            <label class="block text-sm font-semibold text-info">সংক্ষিপ্ত পরিচিতি / বায়ো</label>
            <textarea name="bio" rows="3" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('bio') }}</textarea>
        </div>

        <!-- Visibility Checkbox -->
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_visible" id="is_visible" value="1" {{ old('is_visible', true) ? 'checked' : '' }} class="rounded border-surface text-accent focus:ring-accent">
            <label for="is_visible" class="text-sm font-medium text-info">ওয়েবসাইটে দৃশ্যমান থাকবে (Visible on Public Site)</label>
        </div>

        <!-- Submit Buttons -->
        <div class="flex items-center gap-3 pt-4 border-t border-surface">
            <button type="submit" class="bg-accent text-primary font-medium text-sm py-2.5 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                তথ্য সংরক্ষণ করুন
            </button>
            <a href="{{ route('admin.committee.index') }}" class="bg-neutral-1 text-on-primary font-medium text-sm py-2.5 px-5 rounded-xs hover:bg-surface transition-colors no-underline">
                বাতিল
            </a>
        </div>
    </form>
</div>
@endsection
