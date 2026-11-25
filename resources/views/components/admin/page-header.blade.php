{{--
    Breadcrumb + page title for account and management pages.

    breadcrumbs: [label => url] for the links before the current page. The title is shown as the last item.
    The default slot holds the actions on the right (e.g. a "New brand" button).
--}}
@props([
    'title',
    'eyebrow' => null,
    'intro' => null,
    'breadcrumbs' => [],
])

@if ($breadcrumbs !== [])
    <nav class="mb-6 flex flex-wrap items-center gap-2.5 text-xs text-muted" aria-label="@lang('Breadcrumb')">
        @foreach ($breadcrumbs as $label => $url)
            <a href="{{ $url }}" class="transition hover:text-forest">{{ $label }}</a>
            <i class="fa-solid fa-chevron-right text-[9px]" aria-hidden="true"></i>
        @endforeach
        <strong class="font-semibold text-foreground">{{ $title }}</strong>
    </nav>
@endif

<header {{ $attributes->class('mb-7 flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-end') }}>
    <div>
        @if ($eyebrow)
            <x-eyebrow class="text-clay">{{ $eyebrow }}</x-eyebrow>
        @endif
        <h1 class="mt-2 font-display text-[clamp(2rem,5vw,2.625rem)] font-medium tracking-tight">{{ $title }}</h1>
        @if ($intro)
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-muted">{{ $intro }}</p>
        @endif
        {{ $details ?? '' }}
    </div>

    @if ($slot->isNotEmpty())
        <div class="flex w-full flex-wrap gap-3 sm:w-auto">{{ $slot }}</div>
    @endif
</header>
