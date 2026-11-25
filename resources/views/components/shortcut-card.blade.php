{{-- Clickable card used on the account and management dashboards. --}}
@props([
    'href',
    'icon',
    'title',
    'action' => null,
])

<a href="{{ $href }}" {{ $attributes->class('flex min-h-44 flex-col items-start rounded-[18px] border border-line bg-surface p-4.5 transition hover:-translate-y-0.5 hover:border-forest/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest') }}>
    <i class="fa-solid {{ $icon }} text-xl text-forest" aria-hidden="true"></i>
    <strong class="mt-4 text-[13px]">{{ $title }}</strong>
    <span class="mt-1 text-[11px] text-muted">{{ $slot }}</span>
    <span class="mt-auto pt-4 text-[11px] font-bold text-forest">
        {{ $action ?? __('Manage') }}
        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
    </span>
</a>
