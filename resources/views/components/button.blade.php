{{--
    Pill-shaped button. Renders an <a> when "href" is given, otherwise a <button>.

    variant: primary | secondary | light | outline
    size:    sm | md | lg
--}}
@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $classes = [
        'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full font-semibold transition hover:-translate-y-px',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest',
        'min-h-8 px-3 text-xs' => $size === 'sm',
        'min-h-10.5 px-4.5 text-[13px]' => $size === 'md',
        'px-5 py-3.5 text-sm' => $size === 'lg',
        'bg-forest text-white hover:bg-forest-dark dark:bg-[#93aa91] dark:text-ink dark:hover:bg-[#a6b9a3]' => $variant === 'primary',
        'border border-line bg-surface text-foreground hover:border-forest' => $variant === 'secondary',
        'bg-sage text-forest hover:bg-white' => $variant === 'light',
        'border border-forest text-forest hover:bg-white' => $variant === 'outline',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
