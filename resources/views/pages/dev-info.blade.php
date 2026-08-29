@extends('layouts.public')

@section('title', 'Developer Info — MD Ziaul Islam')

@section('content')
{{-- Hero Band — uses site design tokens: bg-accent = #114575 (navy), text-primary = white --}}
<section class="bg-accent text-primary py-16">
    <div class="container mx-auto px-4 text-center">
        {{-- Circular Profile Photo --}}
        @php
            $photoUrl = null;
            if ($developer && $developer->photo_path) {
                if (str_starts_with($developer->photo_path, 'http')) {
                    $photoUrl = $developer->photo_path;
                } elseif (file_exists(public_path($developer->photo_path))) {
                    $photoUrl = asset($developer->photo_path);
                } else {
                    $photoUrl = storage_file_url($developer->photo_path);
                }
            }
        @endphp
        <div class="flex justify-center mb-6">
            @if($photoUrl)
                <img
                    src="{{ $photoUrl }}"
                    alt="{{ $developer->name ?? 'Developer' }}"
                    class="w-36 h-36 rounded-full object-cover object-top border-4 border-white shadow-xl"
                >
            @else
                <div class="w-36 h-36 rounded-full bg-on-primary border-4 border-white shadow-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
            @endif
        </div>

        <h1 class="text-3xl md:text-4xl font-bold text-primary mb-2">
            {{ $developer->name ?? 'Developer' }}
        </h1>

        @if($developer && $developer->position)
            <p class="text-accent-1 font-medium text-lg">{{ $developer->position }}</p>
        @endif
    </div>
</section>

{{-- Details Card --}}
<section class="py-12 bg-neutral-1">
    <div class="container mx-auto px-4 max-w-2xl">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">

            <div class="bg-accent px-6 py-4">
                <h2 class="text-primary font-semibold text-lg flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"/>
                    </svg>
                    Developer Profile
                </h2>
            </div>

            <div class="divide-y divide-gray-100">

                @if($developer && $developer->age)
                    <div class="flex px-6 py-4 gap-4">
                        <span class="w-36 shrink-0 text-sm font-medium text-neutral-2">Age</span>
                        <span class="text-info">{{ $developer->age }} years</span>
                    </div>
                @endif

                @if($developer && $developer->education)
                    <div class="flex px-6 py-4 gap-4">
                        <span class="w-36 shrink-0 text-sm font-medium text-neutral-2">Education</span>
                        <span class="text-info">{{ $developer->education }}</span>
                    </div>
                @endif

                @if($developer && $developer->position)
                    <div class="flex px-6 py-4 gap-4">
                        <span class="w-36 shrink-0 text-sm font-medium text-neutral-2">Org. Position</span>
                        <span class="text-info">{{ $developer->position }}</span>
                    </div>
                @endif

                @if($developer && $developer->email)
                    <div class="flex px-6 py-4 gap-4">
                        <span class="w-36 shrink-0 text-sm font-medium text-neutral-2">Email</span>
                        <a href="mailto:{{ $developer->email }}" class="text-accent hover:underline">{{ $developer->email }}</a>
                    </div>
                @endif

                @if($developer && $developer->phone)
                    <div class="flex px-6 py-4 gap-4">
                        <span class="w-36 shrink-0 text-sm font-medium text-neutral-2">Phone</span>
                        <span class="text-info">{{ $developer->phone }}</span>
                    </div>
                @endif

                @if($developer && !empty($developer->skills))
                    <div class="flex px-6 py-4 gap-4">
                        <span class="w-36 shrink-0 text-sm font-medium text-neutral-2">Skills</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($developer->skills as $skill)
                                <span class="bg-surface text-accent text-xs font-medium px-2.5 py-1 rounded-full">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($developer && $developer->bio)
                    <div class="flex px-6 py-4 gap-4">
                        <span class="w-36 shrink-0 text-sm font-medium text-neutral-2">About</span>
                        <p class="text-info leading-relaxed">{{ $developer->bio }}</p>
                    </div>
                @endif

            </div>
        </div>

        {{-- Social / External Links --}}
        @if($developer && ($developer->github_url || $developer->facebook_url || $developer->linkedin_url))
            <div class="mt-6 flex justify-center gap-4">
                @if($developer->github_url)
                    <a href="{{ $developer->github_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-info text-primary rounded-lg hover:opacity-80 transition text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0C5.37 0 0 5.373 0 12c0 5.303 3.438 9.8 8.205 11.387.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.418-1.305.762-1.605-2.665-.3-5.467-1.332-5.467-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23A11.51 11.51 0 0 1 12 5.803c1.02.005 2.047.138 3.006.404 2.29-1.552 3.297-1.23 3.297-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.807 5.625-5.48 5.92.43.372.823 1.102.823 2.222 0 1.606-.015 2.896-.015 3.286 0 .322.216.694.825.576C20.565 21.795 24 17.298 24 12c0-6.627-5.373-12-12-12z"/>
                        </svg>
                        GitHub
                    </a>
                @endif
                @if($developer->facebook_url)
                    <a href="{{ $developer->facebook_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-accent-1 text-primary rounded-lg hover:opacity-80 transition text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M22.676 0H1.324C.593 0 0 .593 0 1.324v21.352C0 23.408.593 24 1.324 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.592 1.323-1.324V1.324C24 .593 23.408 0 22.676 0"/>
                        </svg>
                        Facebook
                    </a>
                @endif
                @if($developer->linkedin_url)
                    <a href="{{ $developer->linkedin_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-accent text-primary rounded-lg hover:opacity-80 transition text-sm font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20.447 20.452H16.89v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a1.977 1.977 0 0 1-1.973-1.98 1.977 1.977 0 0 1 1.973-1.979c1.091 0 1.972.886 1.972 1.979 0 1.094-.881 1.98-1.972 1.98zm1.707 13.019H3.63V9h3.414v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                        LinkedIn
                    </a>
                @endif
            </div>
        @endif

        {{-- Back link --}}
        <div class="mt-8 text-center">
            <a href="{{ route('home') }}" class="text-sm text-neutral-2 hover:text-accent transition">
                &larr; Back to Home
            </a>
        </div>
    </div>
</section>
@endsection
