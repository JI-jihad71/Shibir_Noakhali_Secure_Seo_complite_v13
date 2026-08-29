@extends('layouts.admin')

@section('title', 'ডেভেলপার পরিচিতি ব্যবস্থাপনা')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">ডেভেলপার পরিচিতি ব্যবস্থাপনা</h1>
            <p class="text-sm text-neutral-2">ওয়েবসাইটের ডেভেলপার প্রোফাইল ও তথ্যাদি সম্পাদন করুন</p>
        </div>
        <a href="{{ route('dev.info') }}" target="_blank" class="inline-flex items-center gap-1.5 font-body text-xs text-accent bg-surface border border-surface rounded-xs py-2 px-3 hover:bg-surface-alt transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
            <span>পাবলিক পেজ দেখুন (/dev-info)</span>
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xs">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.developer.update') }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Primary Profile & Photo -->
        <div class="space-y-4">
            <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2">ব্যক্তিগত ও সাংগঠনিক পরিচিতি</h3>

            <!-- Photo Upload with Preview -->
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-info">প্রোফাইল ছবি (Profile Photo) <span class="text-xs text-neutral-2 font-normal">(JPG/PNG/WebP, Max: 4MB)</span></label>
                @php
                    $photoSrc = null;
                    if (!empty($developer->photo_path)) {
                        if (file_exists(public_path($developer->photo_path))) {
                            $photoSrc = asset($developer->photo_path);
                        } else {
                            $photoSrc = storage_file_url($developer->photo_path);
                        }
                    }
                @endphp
                @if($photoSrc)
                    <div class="flex items-center gap-4 p-3 bg-surface/50 border border-surface rounded-xs">
                        <img src="{{ $photoSrc }}" alt="{{ $developer->name }}" class="w-20 h-20 rounded-full object-cover object-top border-2 border-accent shadow-xs">
                        <div class="space-y-1">
                            <span class="text-xs text-info font-medium block">বর্তমান ছবি সক্রিয় আছে।</span>
                            <label class="inline-flex items-center gap-1.5 text-xs text-accent-2 cursor-pointer">
                                <input type="checkbox" name="remove_photo" value="1" class="rounded border-surface text-accent-2 focus:ring-accent-2">
                                <span>বর্তমান ছবি মুছে ফেলুন</span>
                            </label>
                        </div>
                    </div>
                @endif
                <input type="file" name="photo" accept="image/*" class="w-full text-sm border border-surface rounded-xs p-2 focus:ring-accent focus:border-accent bg-white">
            </div>

            <!-- Name & Age -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2 space-y-1">
                    <label class="block text-sm font-semibold text-info">নাম (Full Name) <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $developer->name ?? 'MD Ziaul Islam') }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent" required>
                    @error('name')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">বয়স (Age)</label>
                    <input type="number" name="age" value="{{ old('age', $developer->age ?? 19) }}" min="10" max="100" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('age')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Education & Position -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">শিক্ষাগত যোগ্যতা (Education)</label>
                    <input type="text" name="education" value="{{ old('education', $developer->education ?? 'HSC Passed (2026)') }}" placeholder="যেমন: HSC Passed (2026)" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">সাংগঠনিক দায়িত্ব / পদবি (Org. Position)</label>
                    <input type="text" name="position" value="{{ old('position', $developer->position ?? 'কর্মী') }}" placeholder="যেমন: কর্মী" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>
            </div>
        </div>

        <!-- Contact Details -->
        <div class="space-y-4 pt-4 border-t border-surface">
            <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2">যোগাযোগের মাধ্যম</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">ইমেইল ঠিকানা (Email)</label>
                    <input type="email" name="email" value="{{ old('email', $developer->email ?? '') }}" placeholder="যেমন: ziaul@example.com" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('email')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">ফোন নম্বর (Phone)</label>
                    <input type="text" name="phone" value="{{ old('phone', $developer->phone ?? '') }}" placeholder="যেমন: +880 1800-000000" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                </div>
            </div>
        </div>

        <!-- Skills & Bio -->
        <div class="space-y-4 pt-4 border-t border-surface">
            <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2">দক্ষতা ও পরিচিতি বিবরণ</h3>

            <div class="space-y-1">
                @php
                    $skillsString = is_array($developer->skills) ? implode(', ', $developer->skills) : ($developer->skills ?? 'PHP, Laravel, MySQL, Tailwind CSS, Alpine.js, HTML, CSS, JavaScript');
                @endphp
                <label class="block text-sm font-semibold text-info">দক্ষতাসমূহ (Skills) <span class="text-xs text-neutral-2 font-normal">(কমা দিয়ে আলাদা করুন)</span></label>
                <input type="text" name="skills_input" value="{{ old('skills_input', $skillsString) }}" placeholder="যেমন: PHP, Laravel, MySQL, Tailwind CSS, Alpine.js" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
            </div>

            <div class="space-y-1">
                <label class="block text-sm font-semibold text-info">বিস্তারিত পরিচিতি (About / Bio)</label>
                <textarea name="bio" rows="4" placeholder="ডেভেলপারের সংক্ষিপ্ত আত্মপরিচিতি ও ভূমিকা..." class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">{{ old('bio', $developer->bio ?? '') }}</textarea>
            </div>
        </div>

        <!-- Social Profiles & Website -->
        <div class="space-y-4 pt-4 border-t border-surface">
            <h3 class="font-display text-base font-bold text-accent border-b border-surface pb-2">সোশ্যাল ও প্রফেশনাল প্রোফাইল লিংক</h3>

            <div class="space-y-3">
                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">ব্যক্তিগত/প্রফেশনাল ওয়েবসাইট (Website URL)</label>
                    <input type="url" name="website_url" value="{{ old('website_url', $developer->website_url ?? '') }}" placeholder="https://yourportfolio.com" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('website_url')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">GitHub প্রোফাইল লিংক</label>
                    <input type="url" name="github_url" value="{{ old('github_url', $developer->github_url ?? '') }}" placeholder="https://github.com/username" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('github_url')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">Facebook প্রোফাইল লিংক</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $developer->facebook_url ?? '') }}" placeholder="https://facebook.com/username" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('facebook_url')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-semibold text-info">LinkedIn প্রোফাইল লিংক</label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $developer->linkedin_url ?? '') }}" placeholder="https://linkedin.com/in/username" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('linkedin_url')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-surface flex justify-end">
            <button type="submit" class="bg-accent text-primary px-6 py-2.5 rounded-xs font-semibold text-sm hover:bg-[#0c3154] transition-colors shadow-xs">
                সংরক্ষণ ও আপডেট করুন
            </button>
        </div>
    </form>
</div>
@endsection
