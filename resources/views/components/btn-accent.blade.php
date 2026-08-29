@props(['href' => null, 'type' => 'button', 'disabled' => false])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center font-body text-body-md text-primary bg-accent-1 border border-accent-1 rounded-xs py-[10px] px-[25px] min-h-[36px] transition-colors duration-150 hover:bg-[#138496] active:bg-[#0e6b7a] disabled:opacity-65 cursor-pointer no-underline select-none']) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => 'inline-flex items-center justify-center font-body text-body-md text-primary bg-accent-1 border border-accent-1 rounded-xs py-[10px] px-[25px] min-h-[36px] transition-colors duration-150 hover:bg-[#138496] active:bg-[#0e6b7a] disabled:opacity-65 cursor-pointer select-none']) }}>
        {{ $slot }}
    </button>
@endif
