@if ($paginator->hasPages())
    <nav class="category-pagination" role="navigation" aria-label="@lang('Pagination')">
        <p class="pagination-summary">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} / {{ trans(':count root categories', ['count' => $paginator->total()]) }}
        </p>

        <div class="pagination-pages">
            @if ($paginator->onFirstPage())
                <span class="pagination-link is-disabled" aria-disabled="true">@lang('Previous')</span>
            @else
                <a class="pagination-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">@lang('Previous')</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pagination-ellipsis" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pagination-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="pagination-link" href="{{ $url }}" aria-label="{{ trans('Page :page', ['page' => $page]) }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="pagination-link" href="{{ $paginator->nextPageUrl() }}" rel="next">@lang('Next')</a>
            @else
                <span class="pagination-link is-disabled" aria-disabled="true">@lang('Next')</span>
            @endif
        </div>
    </nav>
@endif
