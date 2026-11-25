@if (! in_array($category->getKey(), $lineage, true))
    @php
        $hasChildren = $category->relationLoaded('children') && $category->children->isNotEmpty();
        $childrenId = 'category-children-'.implode('-', array_merge($lineage, [$category->getKey()]));
    @endphp
    <div class="category-branch">
        <div class="category-row" data-depth="{{ count($lineage) }}" style="--depth: {{ count($lineage) }}">
            @if ($hasChildren)
                <button
                    type="button"
                    class="category-toggle"
                    data-category-toggle
                    aria-expanded="false"
                    aria-controls="{{ $childrenId }}"
                >
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    <span class="sr-only">{{ trans(':category subcategories', ['category' => $category->name]) }}</span>
                </button>
            @else
                <span class="category-toggle is-static" aria-hidden="true"></span>
            @endif

            <div class="category-row-main">
                <span class="category-mark">
                    <i class="fa-solid {{ count($lineage) === 0 ? 'fa-folder' : 'fa-turn-down-right' }}" aria-hidden="true"></i>
                </span>
                <span class="category-summary">
                    <span class="category-name">{{ $category->name }}</span>
                    <span class="category-parent">{{ $category->slug }}</span>
                </span>
            </div>
            <span class="category-kind">
                {{ count($lineage) === 0 ? trans('Root category') : trans('Subcategory') }}
                @if ($hasChildren)
                    · {{ trans(':count subcategories', ['count' => $category->children->count()]) }}
                @endif
            </span>
            <div class="category-actions">
                <a href="{{ route('management.categories.detail', $category) }}" class="icon-button" aria-label="{{ trans('Edit :category category', ['category' => $category->name]) }}">
                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                </a>
                <form
                    action="{{ route('management.categories.delete', $category) }}"
                    method="POST"
                    data-confirm="{{ trans('Are you sure you want to delete the :category category?', ['category' => $category->name]) }}"
                    data-confirm-title="@lang('Delete category')"
                    data-confirm-accept="@lang('Delete')"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="icon-button danger" aria-label="{{ trans('Delete :category category', ['category' => $category->name]) }}">
                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>

        @if ($hasChildren)
            <div class="category-children" id="{{ $childrenId }}" hidden>
                @foreach ($category->children as $child)
                    @include('partials.category-branch', [
                        'category' => $child,
                        'lineage' => array_merge($lineage, [$category->getKey()]),
                    ])
                @endforeach
            </div>
        @endif
    </div>
@endif

@pushOnce('scripts')
    <script>
        document.addEventListener('click', (event) => {
            const button = event.target.closest('[data-category-toggle]');

            if (! button) {
                return;
            }

            const panel = button.closest('.category-branch')?.querySelector(':scope > .category-children');

            if (! panel) {
                return;
            }

            const open = button.getAttribute('aria-expanded') === 'true';

            button.setAttribute('aria-expanded', open ? 'false' : 'true');
            panel.hidden = open;
        });
    </script>
@endpushOnce
