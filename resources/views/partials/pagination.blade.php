{{--
    Shared pagination for admin lists.
    Usage: $items->links('partials.pagination', ['summary' => trans(':count brands', ['count' => $items->total()])])
--}}
@php
    $pageClasses = 'inline-flex min-h-9 min-w-9 items-center justify-center rounded-[10px] border px-2.5 text-xs font-bold';
@endphp

@if ($paginator->hasPages())
    <nav class="mt-4 flex flex-wrap items-center justify-between gap-3" aria-label="@lang('Page navigation')">
        <p class="text-xs text-muted">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} / {{ $summary ?? $paginator->total() }}
        </p>

        <div class="flex flex-wrap gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="{{ $pageClasses }} border-line bg-surface text-muted" aria-disabled="true">@lang('Previous')</span>
            @else
                <a class="{{ $pageClasses }} border-line bg-surface transition hover:border-forest hover:bg-sage hover:text-forest focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest" href="{{ $paginator->previousPageUrl() }}" rel="prev">@lang('Previous')</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="{{ $pageClasses }} border-line bg-surface text-muted" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="{{ $pageClasses }} border-forest bg-sage text-forest" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="{{ $pageClasses }} border-line bg-surface transition hover:border-forest hover:bg-sage hover:text-forest focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest" href="{{ $url }}" aria-label="{{ trans('Page :page', ['page' => $page]) }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="{{ $pageClasses }} border-line bg-surface transition hover:border-forest hover:bg-sage hover:text-forest focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest" href="{{ $paginator->nextPageUrl() }}" rel="next">@lang('Next')</a>
            @else
                <span class="{{ $pageClasses }} border-line bg-surface text-muted" aria-disabled="true">@lang('Next')</span>
            @endif
        </div>
    </nav>
@endif
