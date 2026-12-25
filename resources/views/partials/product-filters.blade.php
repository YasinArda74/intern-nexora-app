{{-- Kategori ve arama sayfasında aynı filtre formu kullanılır; GET ile gider, sayfalama query string'i korur --}}
@php
    $selectedBrands = array_map('intval', (array) request('brands', []));
    $selectedTags = array_map('intval', (array) request('tags', []));
    $sortOptions = [
        'newest' => trans('Newest'),
        'price_asc' => trans('Price: low to high'),
        'price_desc' => trans('Price: high to low'),
        'top_rated' => trans('Top rated'),
    ];
@endphp

<form method="GET" action="{{ url()->current() }}" class="bg-surface flex flex-col gap-5 rounded-2xl border border-line p-5" aria-label="@lang('Filter products')">
    @if (request()->filled('q'))
        <input type="hidden" name="q" value="{{ request('q') }}">
    @endif

    <div>
        <label for="filter-sort" class="text-sm font-semibold">@lang('Sort by')</label>
        <x-form.select id="filter-sort" name="sort" class="mt-2">
            @foreach ($sortOptions as $value => $label)
                <option value="{{ $value }}" @selected(request('sort', 'newest') === $value)>{{ $label }}</option>
            @endforeach
        </x-form.select>
    </div>

    <fieldset>
        <legend class="text-sm font-semibold">@lang('Price range')</legend>
        <div class="mt-2 grid grid-cols-2 gap-2">
            <x-form.input type="number" name="min_price" min="0" step="0.01" :value="request('min_price')" :placeholder="trans('Min')" :aria-label="trans('Minimum price')" />
            <x-form.input type="number" name="max_price" min="0" step="0.01" :value="request('max_price')" :placeholder="trans('Max')" :aria-label="trans('Maximum price')" />
        </div>
        <x-form.error name="max_price" />
    </fieldset>

    @if ($filterBrands->isNotEmpty())
        <fieldset>
            <legend class="text-sm font-semibold">@lang('Brands')</legend>
            <div class="mt-2 flex max-h-48 flex-col gap-2 overflow-y-auto text-sm">
                @foreach ($filterBrands as $brand)
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="brands[]" value="{{ $brand->id }}" class="accent-forest" @checked(in_array($brand->id, $selectedBrands, true))>
                        {{ $brand->name }}
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    @if ($filterTags->isNotEmpty())
        <fieldset>
            <legend class="text-sm font-semibold">@lang('Tags')</legend>
            <div class="mt-2 flex flex-wrap gap-2 text-xs">
                @foreach ($filterTags as $tag)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="peer sr-only" @checked(in_array($tag->id, $selectedTags, true))>
                        <span class="block rounded-full border border-line px-3 py-1 font-semibold text-muted transition peer-checked:border-forest peer-checked:bg-forest peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-forest">{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    <div class="flex gap-2">
        <x-button type="submit" class="flex-1">@lang('Apply')</x-button>
        <x-button :href="url()->current().(request()->filled('q') ? '?q='.urlencode(request('q')) : '')" variant="secondary">@lang('Clear')</x-button>
    </div>
</form>
