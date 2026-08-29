@props(['href' => '#'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'block font-body text-body-md text-accent bg-surface border border-black/20 rounded-lg p-[25px_40px] transition-colors duration-150 hover:bg-surface-alt hover:text-on-primary no-underline shadow-none']) }}>
    {{ $slot }}
</a>
