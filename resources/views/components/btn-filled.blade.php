@props(['href' => null, 'type' => 'button', 'disabled' => false])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center font-body text-body-md text-primary bg-accent border border-accent rounded-xs py-[5px] px-[20px] min-h-[36px] transition-colors duration-150 hover:bg-[#0c3154] hover:border-[#0b2b48] active:bg-[#0b2b48] disabled:opacity-65 cursor-pointer no-underline select-none']) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => 'inline-flex items-center justify-center font-body text-body-md text-primary bg-accent border border-accent rounded-xs py-[5px] px-[20px] min-h-[36px] transition-colors duration-150 hover:bg-[#0c3154] hover:border-[#0b2b48] active:bg-[#0b2b48] disabled:opacity-65 cursor-pointer select-none']) }}>
        {{ $slot }}
    </button>
@endif
