@props(['href' => null, 'type' => 'button', 'disabled' => false])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center font-body text-button text-on-primary bg-neutral-1 border border-neutral-1 rounded-none p-[5px] min-h-[32.67px] transition-colors duration-150 hover:bg-[#d8e9f5] active:bg-surface disabled:opacity-65 cursor-pointer no-underline select-none']) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => 'inline-flex items-center justify-center font-body text-button text-on-primary bg-neutral-1 border border-neutral-1 rounded-none p-[5px] min-h-[32.67px] transition-colors duration-150 hover:bg-[#d8e9f5] active:bg-surface disabled:opacity-65 cursor-pointer select-none']) }}>
        {{ $slot }}
    </button>
@endif
