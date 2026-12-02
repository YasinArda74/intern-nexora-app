{{--
    One row of an admin list.

    depth:    indentation level (used by the category tree)
    slots:    toggle (optional expand button), leading (replaces the icon), subtitle, meta (shown before the actions), actions
--}}
@props([
    'title',
    'icon',
    'depth' => 0,
])

<div
    {{ $attributes->class('flex min-h-14.5 flex-wrap items-center gap-x-3.5 gap-y-2.5 py-2.5 pr-3.5 pl-[calc(0.75rem+var(--depth)*0.75rem)] sm:pl-[calc(0.875rem+var(--depth)*1.375rem)]') }}
    style="--depth: {{ $depth }}"
>
    @isset($toggle)
        {{ $toggle }}
    @else
        <span class="size-7 shrink-0" aria-hidden="true"></span>
    @endisset

    <div class="flex min-w-[min(100%,180px)] flex-[1_1_220px] items-center gap-2.5">
        @isset($leading)
            {{ $leading }}
        @else
            <span @class([
                'grid size-7 shrink-0 place-items-center rounded-lg text-xs text-forest',
                'bg-sage' => $depth === 0,
            ])>
                <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
            </span>
        @endisset
        <span class="min-w-0">
            <span class="block truncate text-[13px] font-bold">{{ $title }}</span>
            @isset($subtitle)
                <span class="mt-0.5 block text-[11px] text-muted">{{ $subtitle }}</span>
            @endisset
        </span>
    </div>

    {{ $meta ?? '' }}

    <div class="ml-auto flex shrink-0 gap-2">
        {{ $actions }}
    </div>
</div>
