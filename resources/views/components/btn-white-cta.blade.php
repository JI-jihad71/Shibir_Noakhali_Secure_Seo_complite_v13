@props(['href' => null, 'type' => 'button', 'disabled' => false])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center font-body text-body-lg-loose text-accent-2 bg-primary border-0 rounded-md py-[10px] px-[25px] min-h-[49.5px] transition-colors duration-150 hover:bg-neutral-1 active:bg-surface disabled:opacity-65 cursor-pointer no-underline select-none font-semibold']) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => 'inline-flex items-center justify-center font-body text-body-lg-loose text-accent-2 bg-primary border-0 rounded-md py-[10px] px-[25px] min-h-[49.5px] transition-colors duration-150 hover:bg-neutral-1 active:bg-surface disabled:opacity-65 cursor-pointer select-none font-semibold']) }}>
        {{ $slot }}
    </button>
@endif
