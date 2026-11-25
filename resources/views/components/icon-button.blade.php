{{--
    Square icon-only button. "label" is required for screen readers.

    variant: default | danger
--}}
@props([
    'icon',
    'label',
    'href' => null,
    'variant' => 'default',
    'type' => 'button',
])

@php
    $classes = [
        'grid size-8.5 shrink-0 cursor-pointer place-items-center rounded-[10px] border border-line bg-surface text-xs text-foreground transition',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest',
        'hover:border-forest hover:bg-sage hover:text-forest' => $variant === 'default',
        'hover:border-danger/30 hover:bg-danger-light hover:text-danger' => $variant === 'danger',
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" aria-label="{{ $label }}" {{ $attributes->class($classes) }}>
        <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
    </a>
@else
    <button type="{{ $type }}" aria-label="{{ $label }}" {{ $attributes->class($classes) }}>
        <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
    </button>
@endif
