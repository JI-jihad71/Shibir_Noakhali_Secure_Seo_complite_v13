@extends('layouts.public')

@section('title', $branch->display_name . ' — ' . __('messages.site_title'))
@section('meta_description', Str::limit(strip_tags($branch->display_description), 160))

@section('content')
<!-- Breadcrumb Header -->
<div class="bg-surface/50 border-b border-surface py-3">
    <div class="container-custom">
        <nav class="flex items-center text-xs text-neutral-2 gap-2">
            <a href="{{ route('home') }}" class="hover:text-accent no-underline">{{ __('messages.nav_home') }}</a>
            <span>&rsaquo;</span>
            <a href="{{ route('branches.index') }}" class="hover:text-accent no-underline">{{ __('messages.nav_branches') }}</a>
            <span>&rsaquo;</span>
            <span class="text-accent font-semibold truncate">{{ $branch->display_name }}</span>
        </nav>
    </div>
</div>

<!-- Main Detail Section -->
<section class="py-section bg-primary">
    <div class="container-custom">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left/Main Column: Full Description, Images, Activities -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Branch Title & Header -->
                <div class="space-y-3 pb-4 border-b border-surface">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="bg-accent text-primary text-xs font-bold px-3 py-1 rounded-none">
                            {{ $branch->institution_type_label }}
                        </span>
                        @if($branch->display_location)
                            <span class="text-xs text-neutral-2 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-accent-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span>{{ $branch->display_location }}</span>
                            </span>
                        @endif
                    </div>
                    <h1 class="font-display text-2xl sm:text-3xl md:text-4xl font-bold text-accent leading-tight">
                        {{ $branch->display_name }}
                    </h1>
                </div>

                <!-- Cover Image -->
                @if($branch->cover_image)
                    <div class="w-full rounded-xs overflow-hidden border border-surface bg-surface max-h-[420px]">
                        <img src="{{ storage_file_url($branch->cover_image) }}" alt="{{ $branch->display_name }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <!-- Description & Details -->
                <div class="bg-primary border border-surface rounded-xs p-6 space-y-4">
                    <div class="flex items-center gap-2 pb-3 border-b border-surface">
                        <span class="w-1 h-5 bg-accent inline-block rounded-full"></span>
                        <h2 class="font-display text-lg font-bold text-accent">
                            {{ app()->getLocale() === 'en' ? 'Branch Profile & Activities' : 'শাখা পরিচিতি ও বিস্তারিত বিবরণ' }}
                        </h2>
                    </div>

                    <div class="prose max-w-none text-info text-sm sm:text-base leading-relaxed space-y-4 font-body">
                        {!! nl2br(e($branch->display_description)) !!}
                    </div>
                </div>

                <!-- Back to listing link -->
                <div class="pt-2">
                    <a href="{{ route('branches.index') }}" class="inline-flex items-center gap-2 text-sm text-accent hover:text-accent-1 font-semibold transition-colors no-underline">
                        <span>&larr;</span>
                        <span>{{ app()->getLocale() === 'en' ? 'Back to All Branches' : 'সকল শাখার তালিকায় ফিরুন' }}</span>
                    </a>
                </div>
            </div>

            <!-- Right Sidebar Column: Contact & Quick Info -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Quick Info Card -->
                <div class="bg-surface/40 border border-surface rounded-xs p-5 space-y-4">
                    <div class="flex items-center gap-2 pb-2 border-b border-surface">
                        <span class="w-1 h-4 bg-accent-1 inline-block rounded-full"></span>
                        <h3 class="font-display text-base font-bold text-accent">
                            {{ app()->getLocale() === 'en' ? 'Quick Information' : 'এক নজরে তথ্য' }}
                        </h3>
                    </div>

                    <dl class="space-y-3 text-xs">
                        <div>
                            <dt class="text-neutral-2 font-medium">{{ app()->getLocale() === 'en' ? 'Institution Type' : 'প্রতিষ্ঠান ধরন' }}</dt>
                            <dd class="font-semibold text-accent mt-0.5">{{ $branch->institution_type_label }}</dd>
                        </div>

                        @if($branch->display_location)
                        <div class="pt-2 border-t border-surface">
                            <dt class="text-neutral-2 font-medium">{{ app()->getLocale() === 'en' ? 'Location / Campus' : 'অবস্থান / ক্যাম্পাস' }}</dt>
                            <dd class="font-semibold text-info mt-0.5">{{ $branch->display_location }}</dd>
                        </div>
                        @endif

                        @if($branch->display_contact_person_name)
                        <div class="pt-2 border-t border-surface">
                            <dt class="text-neutral-2 font-medium">{{ app()->getLocale() === 'en' ? 'Contact Person' : 'দায়িত্বশীল / যোগাযোগ' }}</dt>
                            <dd class="font-semibold text-info mt-0.5">{{ $branch->display_contact_person_name }}</dd>
                        </div>
                        @endif

                        @if($branch->contact_phone)
                        <div class="pt-2 border-t border-surface">
                            <dt class="text-neutral-2 font-medium">{{ app()->getLocale() === 'en' ? 'Phone Number' : 'ফোন নম্বর' }}</dt>
                            <dd class="font-semibold text-accent mt-0.5">
                                <a href="tel:{{ $branch->contact_phone }}" class="hover:underline text-inherit no-underline">
                                    {{ $branch->contact_phone }}
                                </a>
                            </dd>
                        </div>
                        @endif

                        @if($branch->contact_email)
                        <div class="pt-2 border-t border-surface">
                            <dt class="text-neutral-2 font-medium">{{ app()->getLocale() === 'en' ? 'Email Address' : 'ইমেইল' }}</dt>
                            <dd class="font-semibold text-accent mt-0.5">
                                <a href="mailto:{{ $branch->contact_email }}" class="hover:underline text-inherit no-underline">
                                    {{ $branch->contact_email }}
                                </a>
                            </dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Call to Action Banner -->
                <div class="bg-accent text-primary rounded-xs p-5 space-y-3">
                    <h3 class="font-display text-base font-bold">
                        {{ app()->getLocale() === 'en' ? 'Join this Branch' : 'শাখায় যুক্ত হোন' }}
                    </h3>
                    <p class="text-xs text-surface leading-relaxed">
                        {{ app()->getLocale() === 'en' ? 'Are you a student of this campus? Apply online to join our activities.' : 'আপনি কি এই শিক্ষাপ্রতিষ্ঠানের শিক্ষার্থী? আমাদের গঠনমূলক কার্যক্রমে অংশ নিতে আজই সদস্যপদ আবেদন করুন।' }}
                    </p>
                    <a href="{{ route('membership') }}" class="inline-block w-full text-center bg-accent-1 text-primary font-bold text-xs py-2.5 px-4 rounded-none hover:bg-[#00a0d8] transition-colors no-underline">
                        {{ __('messages.btn_join_full') }} &rarr;
                    </a>
                </div>

                <!-- Other Branches Listing -->
                @if($otherBranches->isNotEmpty())
                <div class="bg-primary border border-surface rounded-xs p-5 space-y-3">
                    <h3 class="font-display text-sm font-bold text-accent pb-2 border-b border-surface">
                        {{ app()->getLocale() === 'en' ? 'Other Branches' : 'অন্যান্য শাখাসমূহ' }}
                    </h3>
                    <div class="space-y-2.5">
                        @foreach($otherBranches as $other)
                        <a href="{{ route('branches.show', $other->slug) }}" class="block text-xs font-semibold text-info hover:text-accent transition-colors no-underline group">
                            <div class="flex items-center justify-between">
                                <span class="group-hover:translate-x-1 transition-transform inline-block truncate max-w-[200px]">{{ $other->display_name }}</span>
                                <span class="text-[10px] text-neutral-2 font-normal">{{ $other->institution_type_label }}</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
