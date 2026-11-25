@extends('layouts.app')

@section('title', trans('My favorites'))

@section('content')
    <div class="mb-7">
        <x-eyebrow class="text-clay">@lang('Your favorites in one place')</x-eyebrow>
        <h1 class="mt-2 font-display text-4xl">@lang('My favorites')</h1>
        <p class="mt-2 text-sm text-muted">@lang('Find the products you want to explore later here.')</p>
    </div>

    <div class="bg-surface mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line p-4">
        <span class="text-sm font-semibold">@lang('Saved products') <span class="font-normal text-muted">· @lang(':count products', ['count' => 4])</span></span>
        <a href="{{ route('category') }}" class="text-sm font-semibold text-forest hover:text-clay">@lang('Continue shopping') <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i></a>
    </div>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            [trans('Wireless Bluetooth Headphones'), '2.499 TL', '4.8', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', trans('Wireless headphones')],
            [trans('Smart Watch 44 mm'), '1.899 TL', '4.7', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', trans('Smart watch')],
            [trans('Minimal Desk Lamp'), '749 TL', '4.9', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', trans('Desk lamp')],
            [trans('Everyday Backpack'), '1.249 TL', '4.6', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', trans('Backpack')],
        ] as [$name, $price, $rating, $image, $alt])
            <article class="group bg-surface rounded-2xl border border-line p-3 sm:p-4">
                <a href="{{ route('detay') }}" class="block aspect-4/5 overflow-hidden bg-sage/60 relative block rounded-xl">
                    <img class="size-full object-cover transition duration-500 group-hover:scale-[1.045]" src="{{ $image }}" alt="{{ $alt }}" loading="lazy">
                    <span class="absolute right-3 top-3 grid size-9 place-items-center rounded-full bg-cream text-clay" aria-label="@lang('Added to favorites')">
                        <i class="fa-solid fa-heart" aria-hidden="true"></i>
                    </span>
                </a>
                <a href="{{ route('detay') }}" class="mt-4 block min-h-10 text-sm font-semibold leading-5 hover:text-forest">{{ $name }}</a>
                <p class="mt-2 text-xs text-clay"><i class="fa-solid fa-star" aria-hidden="true"></i> {{ $rating }}</p>
                <div class="mt-3 flex items-center justify-between gap-2">
                    <strong class="text-lg">{{ $price }}</strong>
                    <a href="{{ route('sepet') }}" class="grid size-10 place-items-center rounded-full bg-sage text-forest transition hover:bg-forest hover:text-white" aria-label="{{ trans('Add :product to cart', ['product' => $name]) }}">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
@endsection
