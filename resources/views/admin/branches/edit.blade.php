@extends('layouts.admin')

@section('title', 'শাখা সম্পাদনা')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold text-accent">শাখা সম্পাদনা</h1>
            <p class="text-sm text-neutral-2">শাখার বিবরণ, অবস্থান বা যোগাযোগের তথ্য আপডেট করুন</p>
        </div>
        <a href="{{ route('admin.branches.index') }}" class="inline-flex items-center gap-1 text-sm text-accent hover:text-accent-1 font-medium transition-colors no-underline">
            &larr; শাখা তালিকায় ফিরুন
        </a>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.branches.update', $branch) }}" enctype="multipart/form-data" class="bg-primary border border-surface rounded-xs p-6 space-y-6">
        @csrf
        @method('PATCH')

        <!-- Names (BN & EN) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-semibold text-accent mb-1">
                    শাখার নাম (বাংলা) <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $branch->name) }}" placeholder="যেমন: নোয়াখালী সরকারি কলেজ শাখা" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent" required>
                @error('name')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="name_en" class="block text-sm font-semibold text-accent mb-1">
                    শাখার নাম (ইংরেজি)
                </label>
                <input type="text" name="name_en" id="name_en" value="{{ old('name_en', $branch->name_en) }}" placeholder="e.g. Noakhali Govt. College Branch" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('name_en')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Institution Type & Custom Slug -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="institution_type" class="block text-sm font-semibold text-accent mb-1">
                    প্রতিষ্ঠান ধরন <span class="text-rose-500">*</span>
                </label>
                <select name="institution_type" id="institution_type" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent" required>
                    @foreach($institutionTypes as $key => $label)
                        <option value="{{ $key }}" {{ old('institution_type', $branch->institution_type) == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('institution_type')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="slug" class="block text-sm font-semibold text-accent mb-1">
                    ইউআরএল স্লাগ (Slug) <span class="text-xs font-normal text-neutral-2">(খালি রাখলে স্বয়ংক্রিয় তৈরি হবে)</span>
                </label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $branch->slug) }}" placeholder="e.g. noakhali-govt-college" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('slug')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Locations (BN & EN) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="location" class="block text-sm font-semibold text-accent mb-1">
                    অবস্থান / ঠিকানা (বাংলা)
                </label>
                <input type="text" name="location" id="location" value="{{ old('location', $branch->location) }}" placeholder="যেমন: মাইজদী কোর্ট, সদর, নোয়াখালী" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('location')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="location_en" class="block text-sm font-semibold text-accent mb-1">
                    অবস্থান / ঠিকানা (ইংরেজি)
                </label>
                <input type="text" name="location_en" id="location_en" value="{{ old('location_en', $branch->location_en) }}" placeholder="e.g. Maijdee Court, Sadar, Noakhali" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                @error('location_en')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Cover Image -->
        <div class="space-y-3">
            @if($branch->cover_image)
                <label class="block text-sm font-semibold text-accent">
                    বর্তমান কভার ছবি
                </label>
                <div class="w-full max-w-sm h-36 rounded overflow-hidden border border-surface bg-surface">
                    <img src="{{ storage_file_url($branch->cover_image) }}" alt="{{ $branch->name }}" class="w-full h-full object-cover">
                </div>
            @endif

            <label for="cover_image" class="block text-sm font-semibold text-accent pt-1">
                {{ $branch->cover_image ? 'নতুন ছবি আপলোড করুন' : 'কভার ছবি / ক্যাম্পাসের ছবি' }} <span class="text-xs font-normal text-neutral-2">({{ $branch->cover_image ? 'পরিবর্তন না করতে চাইলে খালি রাখুন, ' : '' }}সর্বোচ্চ ৩ MB, JPG/PNG/WebP)</span>
            </label>
            <div class="border-2 border-dashed border-surface rounded-xs p-4 text-center hover:border-accent/40 transition-colors">
                <input type="file" name="cover_image" id="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp" class="w-full text-sm text-neutral-2 file:mr-4 file:py-2 file:px-4 file:rounded-xs file:border-0 file:text-sm file:font-semibold file:bg-accent file:text-primary hover:file:bg-[#0c3154] cursor-pointer">
            </div>
            <div id="image-preview" class="hidden mt-3">
                <p class="text-xs font-semibold text-accent mb-1">নতুন ছবির প্রিভিউ:</p>
                <div class="w-full max-w-sm h-36 rounded overflow-hidden border border-surface bg-surface">
                    <img id="preview-img" src="" alt="Preview" class="w-full h-full object-cover">
                </div>
            </div>
            @error('cover_image')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Detailed Descriptions (BN & EN) -->
        <div class="space-y-4">
            <div>
                <label for="description" class="block text-sm font-semibold text-accent mb-1">
                    শাখার বিস্তারিত বিবরণ ও ইতিহাস (বাংলা) <span class="text-rose-500">*</span>
                </label>
                <textarea name="description" id="description" rows="8" placeholder="শাখার প্রতিষ্ঠা, ইতিহাস, সাংগঠনিক কার্যক্রম, উল্লেখযোগ্য কর্মসূচি ও বর্তমান অবস্থা..." class="w-full text-sm border-surface rounded-xs p-3 focus:ring-accent focus:border-accent" required>{{ old('description', $branch->description) }}</textarea>
                <p class="text-[11px] text-neutral-2 mt-1">প্যারাগ্রাফ ও তালিকা আকারে বিস্তারিত তথ্য লিখুন।</p>
                @error('description')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description_en" class="block text-sm font-semibold text-accent mb-1">
                    Detailed Description (English) <span class="text-xs font-normal text-neutral-2">(Optional)</span>
                </label>
                <textarea name="description_en" id="description_en" rows="6" placeholder="Branch establishment, history, student activities, and current status..." class="w-full text-sm border-surface rounded-xs p-3 focus:ring-accent focus:border-accent">{{ old('description_en', $branch->description_en) }}</textarea>
                @error('description_en')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Contact Person Details -->
        <div class="border-t border-surface pt-4 space-y-4">
            <h3 class="text-sm font-bold text-accent">শাখা যোগাযোগ / দায়িত্বশীলের তথ্য (ঐচ্ছিক)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="contact_person_name" class="block text-sm font-semibold text-accent mb-1">
                        যোগাযোগের ব্যক্তির নাম (বাংলা)
                    </label>
                    <input type="text" name="contact_person_name" id="contact_person_name" value="{{ old('contact_person_name', $branch->contact_person_name) }}" placeholder="যেমন: শাখা সভাপতি বা সাধারণ সম্পাদক" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('contact_person_name')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="contact_person_name_en" class="block text-sm font-semibold text-accent mb-1">
                        Contact Person Name (English)
                    </label>
                    <input type="text" name="contact_person_name_en" id="contact_person_name_en" value="{{ old('contact_person_name_en', $branch->contact_person_name_en) }}" placeholder="e.g. Branch President / Secretary" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('contact_person_name_en')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="contact_phone" class="block text-sm font-semibold text-accent mb-1">
                        যোগাযোগ নম্বর (Phone)
                    </label>
                    <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $branch->contact_phone) }}" placeholder="যেমন: 01800000000" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('contact_phone')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="contact_email" class="block text-sm font-semibold text-accent mb-1">
                        ইমেইল (Email)
                    </label>
                    <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $branch->contact_email) }}" placeholder="যেমন: branch@example.com" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                    @error('contact_email')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Order & Active Checkbox -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-surface items-center">
            <div>
                <label for="display_order" class="block text-sm font-semibold text-accent mb-1">
                    প্রদর্শন ক্রম (Display Order)
                </label>
                <input type="number" name="display_order" id="display_order" value="{{ old('display_order', $branch->display_order) }}" min="0" class="w-full text-sm border-surface rounded-xs px-3 py-2 focus:ring-accent focus:border-accent">
                <span class="text-[11px] text-neutral-2">ছোট সংখ্যা আগে দেখাবে</span>
                @error('display_order')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="p-3 bg-neutral-1 border border-surface rounded-xs">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $branch->is_active) ? 'checked' : '' }} class="rounded border-surface text-accent focus:ring-accent w-4 h-4">
                    <div>
                        <span class="text-sm font-semibold text-accent">শাখাটি সক্রিয় রাখুন</span>
                        <p class="text-[11px] text-neutral-2">ওয়েবসাইটের শাখা তালিকায় দৃশ্যমান হবে</p>
                    </div>
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-surface">
            <a href="{{ route('admin.branches.index') }}" class="bg-surface text-accent text-sm py-2 px-4 rounded-xs hover:bg-surface-alt transition-colors no-underline">
                বাতিল
            </a>
            <button type="submit" class="bg-accent text-primary text-sm font-semibold py-2 px-6 rounded-xs hover:bg-[#0c3154] transition-colors">
                শাখার তথ্য আপডেট করুন
            </button>
        </div>
    </form>
</div>

<script>
    document.getElementById('cover_image')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('preview-img').src = evt.target.result;
                document.getElementById('image-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
