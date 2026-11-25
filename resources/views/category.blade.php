@extends('layouts.app')

@section('title', trans('Electronics'))

@section('content')
    <nav class="mb-6 text-xs text-muted" aria-label="@lang('Breadcrumb')">
        <a href="{{ route('home') }}" class="hover:text-forest">@lang('Home')</a>
        <span class="mx-2">/</span>
        <span>@lang('Categories')</span>
        <span class="mx-2">/</span>
        <span class="text-ink">@lang('Electronics')</span>
    </nav>

    <section class="rounded-3xl bg-sage px-6 py-8 sm:px-10 sm:py-10">
        <x-eyebrow class="text-forest">@lang('The world of technology')</x-eyebrow>
        <h1 class="mt-3 font-display text-4xl">@lang('Electronics')</h1>
        <p class="mt-3 max-w-xl text-sm leading-6 text-muted">@lang('Discover technology that makes everyday life easier and brings lasting enjoyment.')</p>
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-[230px_1fr]">
        <aside class="bg-surface h-fit rounded-2xl border border-line p-5">
            <h2 class="font-semibold">@lang('Categories')</h2>
            <nav class="mt-4 flex flex-col gap-3 text-sm text-muted" aria-label="@lang('Electronics subcategories')">
                <a href="{{ route('category') }}" class="hover:text-forest">@lang('Phones & Accessories')</a>
                <a href="{{ route('category') }}" class="hover:text-forest">@lang('Computers')</a>
                <a href="{{ route('category') }}" class="hover:text-forest">@lang('Headphones')</a>
                <a href="{{ route('category') }}" class="hover:text-forest">@lang('Smart Watches')</a>
                <a href="{{ route('category') }}" class="hover:text-forest">@lang('Home Electronics')</a>
            </nav>
            <div class="my-5 border-t border-line"></div>
            <h2 class="font-semibold">@lang('Price range')</h2>
            <div class="mt-3 flex gap-2">
                <x-form.input type="number" :aria-label="__('Minimum price')" :placeholder="__('From')" size="sm" class="min-w-0" />
                <x-form.input type="number" :aria-label="__('Maximum price')" :placeholder="__('To')" size="sm" class="min-w-0" />
            </div>
            <x-button size="sm" class="mt-3 w-full">@lang('Filter')</x-button>
        </aside>

        <section>
            <div class="bg-surface mb-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line p-4">
                <p class="text-sm font-semibold">@lang('Featured products') <span class="font-normal text-muted">· @lang(':count products', ['count' => 248])</span></p>
                <label class="sr-only" for="sort-products">@lang('Sort products')</label>
                <x-form.select id="sort-products" size="sm" class="w-auto">
                    <option>@lang('Recommended')</option>
                    <option>@lang('Lowest price')</option>
                    <option>@lang('Highest rated')</option>
                </x-form.select>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    [trans('Wireless Bluetooth Headphones'), '2.499 TL', '4.8', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', trans('Wireless headphones')],
                    [trans('Smart Watch 44 mm'), '1.899 TL', '4.7', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', trans('Smart watch')],
                    [trans('Minimal Desk Lamp'), '749 TL', '4.9', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', trans('Desk lamp')],
                    [trans('Everyday Backpack'), '1.249 TL', '4.6', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', trans('Backpack')],
                ] as [$name, $price, $rating, $image, $alt])
                    <article class="group bg-surface rounded-2xl border border-line p-3">
                        <a href="{{ route('detay') }}" class="block aspect-4/5 overflow-hidden bg-sage/60 block rounded-xl">
                            <img class="size-full object-cover transition duration-500 group-hover:scale-[1.045]" src="{{ $image }}" alt="{{ $alt }}" loading="lazy">
                        </a>
                        <a href="{{ route('detay') }}" class="mt-3 block min-h-10 text-sm font-semibold leading-5 hover:text-forest">{{ $name }}</a>
                        <p class="mt-2 text-xs text-clay"><i class="fa-solid fa-star" aria-hidden="true"></i> {{ $rating }}</p>
                        <p class="mt-3 text-lg font-bold">{{ $price }}</p>
                        <x-button :href="route('sepet')" variant="secondary" size="sm" class="mt-3 w-full">@lang('Add to cart')</x-button>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection
