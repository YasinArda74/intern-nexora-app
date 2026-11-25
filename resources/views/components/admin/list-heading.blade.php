{{-- Title above an admin list. The slot is shown on the right (count badge or button). --}}
@props([
    'title',
    'description' => null,
    'titleId' => null,
])

<div {{ $attributes->class('mb-3 flex flex-wrap items-center justify-between gap-3') }}>
    <div>
        <h2 @if ($titleId) id="{{ $titleId }}" @endif class="font-display text-[21px] font-medium sm:text-2xl">{{ $title }}</h2>
        @if ($description)
            <p class="mt-1 text-[13px] text-muted">{{ $description }}</p>
        @endif
    </div>
    {{ $slot }}
</div>
