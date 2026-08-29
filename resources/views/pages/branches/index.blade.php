@extends('layouts.public')

@section('title', (app()->getLocale() === 'en' ? 'Our Branches & Units' : 'আমাদের শাখাসমূহ') . ' — ' . __('messages.site_title'))
@section('meta_description', app()->getLocale() === 'en' ? 'List of all upazila, thana, college, university, and madrasah branches under Bangladesh Islami Chhatrashibir Noakhali District unit.' : 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণের অধীনস্থ সকল উপজেলা, থানা, কলেজ, মাদরাসা ও ক্যাম্পাস শাখার পরিচিতি ও বিবরণ।')

@section('content')
<!-- Page Header Banner -->
<section class="bg-accent text-primary pt-10 pb-12 border-b border-accent relative overflow-hidden">
    <div class="container-custom text-center space-y-3 relative z-10">
        <div class="inline-flex items-center gap-2 bg-accent-1 text-primary px-3 py-1 text-xs uppercase tracking-wider font-bold">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            {{ app()->getLocale() === 'en' ? 'Branch & Campus Network' : 'উপজেলা, থানা ও ক্যাম্পাস নেটওয়ার্ক' }}
        </div>
        <h1 class="font-display text-3xl md:text-4xl font-bold leading-tight">
            {{ app()->getLocale() === 'en' ? 'Our Branches' : 'আমাদের শাখাসমূহ' }}
        </h1>
        <p class="font-body text-surface text-sm md:text-base max-w-2xl mx-auto leading-relaxed">
            {{ app()->getLocale() === 'en' ? 'Browse all upazila, thana, college, university, and campus level units actively operating under Noakhali District.' : 'ছাত্রশিবির নোয়াখালী দক্ষিণের আওতাধীন সকল উপজেলা, থানা, পৌরসভা, কলেজ, বিশ্ববিদ্যালয় ও মাদরাসা শাখার পরিচিতি, ইতিহাস ও কার্যক্রম।' }}
        </p>
    </div>
</section>

<!-- Main Listing Section -->
<section class="py-section bg-primary">
    <div class="container-custom space-y-8">
        <!-- Filter & Search Bar -->
        <div class="bg-surface/50 border border-surface rounded-xs p-4">
            <form method="GET" action="{{ route('branches.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-6">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ app()->getLocale() === 'en' ? 'Search by branch name, location...' : 'শাখার নাম বা অবস্থান দিয়ে খুঁজুন...' }}" class="w-full text-sm border-surface rounded-xs px-3 py-2 bg-primary focus:ring-accent focus:border-accent">
                </div>
                <div class="sm:col-span-4">
                    <select name="type" class="w-full text-sm border-surface rounded-xs px-3 py-2 bg-primary focus:ring-accent focus:border-accent">
                        <option value="">{{ app()->getLocale() === 'en' ? 'All Institution Types' : 'সকল প্রতিষ্ঠান ধরন' }}</option>
                        @foreach($institutionTypes as $key => $label)
                            <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'en' ? (\App\Models\Branch::$institutionTypesEn[$key] ?? $label) : $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="flex-grow bg-accent text-primary text-sm font-semibold py-2 px-4 rounded-xs hover:bg-[#0c3154] transition-colors">
                        {{ __('messages.btn_filter') }}
                    </button>
                    @if(request()->hasAny(['search', 'type']) && (request('search') || request('type')))
                        <a href="{{ route('branches.index') }}" class="bg-surface text-accent text-sm py-2 px-3 rounded-xs hover:bg-surface-alt transition-colors no-underline flex items-center justify-center">
                            {{ __('messages.btn_reset') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Branches Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($branches as $branch)
                <div class="bg-primary border border-surface rounded-xs overflow-hidden flex flex-col justify-between hover:border-accent/40 transition-colors group">
                    <div>
                        <!-- Cover Image / Banner -->
                        <div class="h-44 bg-surface relative overflow-hidden">
                            @if($branch->cover_image)
                                <img src="{{ storage_file_url($branch->cover_image) }}" alt="{{ $branch->display_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-surface text-accent p-4 text-center">
                                    <svg class="w-10 h-10 text-accent/40 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    <span class="text-xs font-bold uppercase tracking-wider text-accent/70">{{ $branch->institution_type_label }}</span>
                                </div>
                            @endif
                            <span class="absolute top-3 left-3 bg-accent text-primary text-[11px] font-bold px-2.5 py-0.5 rounded-none">
                                {{ $branch->institution_type_label }}
                            </span>
                        </div>

                        <!-- Content Area -->
                        <div class="p-5 space-y-2.5">
                            @if($branch->display_location)
                                <p class="text-xs text-neutral-2 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-accent-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span>{{ $branch->display_location }}</span>
                                </p>
                            @endif

                            <h2 class="font-display text-lg font-bold text-accent group-hover:text-accent-1 transition-colors leading-snug">
                                <a href="{{ route('branches.show', $branch->slug) }}" class="no-underline text-inherit">
                                    {{ $branch->display_name }}
                                </a>
                            </h2>

                            <p class="text-xs text-info/75 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($branch->display_description), 130) }}
                            </p>

                            @if($branch->display_contact_person_name)
                                <div class="pt-2 border-t border-surface text-[11px] text-neutral-2 flex items-center justify-between">
                                    <span class="font-medium text-info">{{ $branch->display_contact_person_name }}</span>
                                    @if($branch->contact_phone)
                                        <span>{{ $branch->contact_phone }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer Link -->
                    <div class="px-5 pb-5 pt-0">
                        <a href="{{ route('branches.show', $branch->slug) }}" class="text-xs font-bold text-accent hover:text-accent-1 inline-flex items-center gap-1.5 no-underline transition-colors">
                            <span>{{ app()->getLocale() === 'en' ? 'View Details' : 'বিস্তারিত বিবরণ' }}</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-neutral-2 bg-surface/30 rounded-xs border border-surface">
                    <svg class="w-12 h-12 mx-auto text-neutral-2/50 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <p class="text-base font-semibold text-accent mb-1">{{ app()->getLocale() === 'en' ? 'No branches found' : 'কোন শাখা পাওয়া যায়নি' }}</p>
                    <p class="text-xs text-neutral-2">{{ app()->getLocale() === 'en' ? 'Try adjusting your search criteria or view all branches.' : 'অন্যান্য ক্যাটাগরি অথবা ফিল্টার রিসেট করে চেষ্টা করুন।' }}</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($branches->hasPages())
            <div class="pt-4">
                {{ $branches->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
