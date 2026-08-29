@extends('layouts.public')

@section('title', 'সাংগঠনিক কাঠামো ও নেতৃত্ব — ' . ($siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ'))

@section('content')
<!-- Page Header -->
<section class="bg-accent text-primary py-section border-b border-accent">
    <div class="container-custom text-center space-y-sm">
        <span class="text-caption text-accent-1 uppercase tracking-wider font-bold">দায়িত্বশীল পরিষদ</span>
        <h1 class="font-display text-display-md text-primary font-bold">সাংগঠনিক কাঠামো ও নেতৃত্ব</h1>
        <p class="text-body-md text-surface max-w-2xl mx-auto">{{ $siteSettings['org_name_bn'] ?? 'বাংলাদেশ ইসলামী ছাত্রশিবির, ছাত্রশিবির নোয়াখালী দক্ষিণ' }}, উপজেলা ও ক্যাম্পাস সমূহের নেতৃবৃন্দ</p>
    </div>
</section>

<!-- Content -->
<section class="bg-primary py-section space-y-12">
    <div class="container-custom space-y-12">

        <!-- Tier 1: District Committee (জেলা শাখা কমিটি) -->
        <div class="space-y-6">
            <div class="border-b border-surface pb-3">
                <span class="text-caption text-accent-1 font-bold uppercase tracking-wider">শীর্ষ পরিষদ</span>
                <h2 class="font-display text-2xl font-bold text-accent">{{ $siteSettings['org_short_name'] ?? 'ছাত্রশিবির নোয়াখালী দক্ষিণ' }} পরিষদ</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($districtLeaders as $leader)
                    <div class="bg-primary border border-surface rounded-lg p-6 text-center space-y-3 flex flex-col items-center group">
                        <div class="w-28 h-28 rounded-full overflow-hidden border-2 border-accent group-hover:border-accent-1 transition-colors">
                            @if($leader->photo)
                                <img src="{{ storage_file_url($leader->photo) }}" alt="{{ $leader->display_name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-accent text-primary flex items-center justify-center font-bold text-3xl font-display">
                                    {{ mb_substr($leader->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-display text-lg font-bold text-accent">{{ $leader->display_name }}</h3>
                            <p class="text-sm font-semibold text-accent-1 mt-0.5">{{ $leader->display_position }}</p>
                            @if($leader->unit_name)
                                <p class="text-xs text-neutral-2 mt-0.5">{{ $leader->display_unit_name }}</p>
                            @endif
                        </div>
                        @if($leader->bio)
                            <p class="text-xs text-info/75 line-clamp-3">{{ $leader->bio }}</p>
                        @endif
                        @if($leader->phone || $leader->email)
                            <div class="pt-2 border-t border-surface w-full text-xs text-neutral-2 space-y-1">
                                @if($leader->phone)
                                    <div>{{ $leader->phone }}</div>
                                @endif
                                @if($leader->email)
                                    <div>{{ $leader->email }}</div>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full py-8 text-center text-neutral-2">তথ্য সংরক্ষিত নেই।</div>
                @endforelse
            </div>
        </div>

        <!-- Tier 2: Thana & Upazila Leadership (থানা / উপজেলা শাখা) -->
        @if($thanaLeaders->count() > 0)
            <div class="space-y-6 pt-6 border-t border-surface">
                <div class="border-b border-surface pb-3">
                    <span class="text-caption text-accent-1 font-bold uppercase tracking-wider">উপজেলা ও থানা ফোরাম</span>
                    <h2 class="font-display text-2xl font-bold text-accent">থানা ও উপজেলা শাখার দায়িত্বশীলবৃন্দ</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($thanaLeaders as $leader)
                        <div class="bg-surface/30 border border-surface rounded-lg p-6 text-center space-y-3 flex flex-col items-center">
                            <div class="w-24 h-24 rounded-full overflow-hidden border border-accent">
                                @if($leader->photo)
                                    <img src="{{ storage_file_url($leader->photo) }}" alt="{{ $leader->display_name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-accent text-primary flex items-center justify-center font-bold text-2xl font-display">
                                        {{ mb_substr($leader->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-display text-base font-bold text-accent">{{ $leader->display_name }}</h3>
                                <p class="text-xs font-semibold text-accent-1">{{ $leader->display_position }}</p>
                                <p class="text-xs text-neutral-2">{{ $leader->display_unit_name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Tier 3: Campus & Ward Units (ক্যাম্পাস ও ওয়ার্ড শাখা) -->
        @if($campusLeaders->count() > 0)
            <div class="space-y-6 pt-6 border-t border-surface">
                <div class="border-b border-surface pb-3">
                    <span class="text-caption text-accent-1 font-bold uppercase tracking-wider">ক্যাম্পাস ও ওয়ার্ড ফোরাম</span>
                    <h2 class="font-display text-2xl font-bold text-accent">ক্যাম্পাস ও ওয়ার্ড শাখার দায়িত্বশীলবৃন্দ</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($campusLeaders as $leader)
                        <div class="bg-neutral-1/40 border border-surface rounded-lg p-6 text-center space-y-3 flex flex-col items-center">
                            <div class="w-24 h-24 rounded-full overflow-hidden border border-accent">
                                @if($leader->photo)
                                    <img src="{{ storage_file_url($leader->photo) }}" alt="{{ $leader->display_name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-accent text-primary flex items-center justify-center font-bold text-2xl font-display">
                                        {{ mb_substr($leader->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-display text-base font-bold text-accent">{{ $leader->display_name }}</h3>
                                <p class="text-xs font-semibold text-accent-1">{{ $leader->display_position }}</p>
                                <p class="text-xs text-neutral-2">{{ $leader->display_unit_name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>
@endsection
