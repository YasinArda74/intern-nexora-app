@if (! in_array($category->getKey(), $lineage, true))
    @php
        $depth = count($lineage);
        $hasChildren = $category->relationLoaded('children') && $category->children->isNotEmpty();
        $childrenId = 'category-children-'.implode('-', array_merge($lineage, [$category->getKey()]));
    @endphp
    <div data-tree-branch>
        <x-admin.list-row :title="$category->name" :icon="$depth === 0 ? 'fa-folder' : 'fa-turn-down-right'" :depth="$depth">
            @if ($hasChildren)
                <x-slot:toggle>
                    <button
                        type="button"
                        class="grid size-7 shrink-0 cursor-pointer place-items-center rounded-lg text-muted transition hover:bg-sage hover:text-forest aria-expanded:[&>i]:rotate-90"
                        data-tree-toggle
                        aria-expanded="false"
                        aria-controls="{{ $childrenId }}"
                    >
                        <i class="fa-solid fa-chevron-right text-[11px] transition-transform" aria-hidden="true"></i>
                        <span class="sr-only">{{ trans(':category subcategories', ['category' => $category->name]) }}</span>
                    </button>
                </x-slot:toggle>
            @endif

            <x-slot:subtitle>{{ $category->slug }}</x-slot:subtitle>

            <x-slot:meta>
                <span class="hidden shrink-0 text-[11px] font-bold text-muted sm:inline">
                    {{ $depth === 0 ? trans('Root category') : trans('Subcategory') }}
                    @if ($hasChildren)
                        · {{ trans(':count subcategories', ['count' => $category->children->count()]) }}
                    @endif
                </span>
            </x-slot:meta>

            <x-slot:actions>
                <x-icon-button
                    :href="route('management.categories.detail', $category)"
                    icon="fa-pen"
                    :label="trans('Edit :category category', ['category' => $category->name])"
                />
                <x-admin.delete-button
                    :action="route('management.categories.delete', $category)"
                    :label="trans('Delete :category category', ['category' => $category->name])"
                    :confirm="trans('Are you sure you want to delete the :category category?', ['category' => $category->name])"
                    :confirm-title="trans('Delete category')"
                />
            </x-slot:actions>
        </x-admin.list-row>

        @if ($hasChildren)
            <div class="divide-y divide-line border-t border-line bg-page" id="{{ $childrenId }}" data-tree-children hidden>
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
            const button = event.target.closest('[data-tree-toggle]');

            if (! button) {
                return;
            }

            const panel = button.closest('[data-tree-branch]')?.querySelector(':scope > [data-tree-children]');

            if (! panel) {
                return;
            }

            const open = button.getAttribute('aria-expanded') === 'true';

            button.setAttribute('aria-expanded', open ? 'false' : 'true');
            panel.hidden = open;
        });
    </script>
@endpushOnce
