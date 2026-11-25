@extends('layouts.app')

@section('title', trans('Wireless Bluetooth Headphones'))

@section('content')
    <nav class="mb-6 text-xs text-muted" aria-label="@lang('Breadcrumb')">
        <a href="{{ route('home') }}" class="hover:text-forest">@lang('Home')</a>
        <span class="mx-2">/</span>
        <a href="{{ route('category') }}" class="hover:text-forest">@lang('Electronics')</a>
        <span class="mx-2">/</span>
        <span class="text-ink">@lang('Headphones')</span>
    </nav>

    <div class="grid gap-5 lg:grid-cols-[1.05fr_1fr_280px]">
        <div class="bg-surface rounded-3xl border border-line p-4 sm:p-6">
            <div class="block aspect-4/5 overflow-hidden bg-sage/60 rounded-2xl">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1000&q=85" alt="@lang('Wireless Bluetooth headphones')">
            </div>
        </div>

        <section class="bg-surface rounded-3xl border border-line p-6 sm:p-8">
            <x-eyebrow class="text-clay">Sony · @lang('Nexora pick')</x-eyebrow>
            <h1 class="mt-3 font-display text-3xl leading-tight">@lang('Wireless Bluetooth Headphones with Active Noise Cancellation')</h1>
            <p class="mt-4 text-sm text-clay"><i class="fa-solid fa-star" aria-hidden="true"></i> 4.8 <span class="text-muted">· @lang(':count reviews', ['count' => '1,240'])</span></p>
            <div class="my-6 border-y border-line py-5">
                <p class="text-sm text-muted"><del>3.299 TL</del></p>
                <p class="mt-1 text-3xl font-bold">2.499 TL</p>
                <p class="mt-2 text-xs font-semibold text-forest">@lang('Extra 10% off in cart')</p>
            </div>
            <h2 class="font-semibold">@lang('Product features')</h2>
            <ul class="mt-3 flex flex-col gap-3 text-sm text-muted">
                <li><i class="fa-solid fa-check mr-2 text-forest" aria-hidden="true"></i>@lang('Active noise cancellation')</li>
                <li><i class="fa-solid fa-check mr-2 text-forest" aria-hidden="true"></i>@lang('Up to 30 hours of battery life')</li>
                <li><i class="fa-solid fa-check mr-2 text-forest" aria-hidden="true"></i>@lang('Fast and free shipping')</li>
            </ul>
        </section>

        <aside class="bg-surface h-fit rounded-3xl border border-line p-5">
            <p class="text-sm font-semibold text-forest"><i class="fa-solid fa-truck mr-2" aria-hidden="true"></i>@lang('At your door tomorrow')</p>
            <div class="my-5 border-t border-line"></div>
            <p class="text-xs text-muted">@lang('Seller')</p>
            <p class="mt-1 font-semibold">Nexora</p>
            <p class="mt-5 text-2xl font-bold">2.499 TL</p>
            <x-button :href="route('sepet')" size="lg" class="mt-4 w-full">@lang('Add to cart')</x-button>
            <x-button :href="route('favorites')" variant="secondary" size="lg" class="mt-2 w-full"><i class="fa-regular fa-heart" aria-hidden="true"></i>@lang('Add to favorites')</x-button>
            <p class="mt-4 text-center text-xs text-muted"><i class="fa-solid fa-lock mr-1" aria-hidden="true"></i>@lang('Secure shopping')</p>
        </aside>
    </div>

    <section class="bg-surface mt-6 rounded-3xl border border-line p-6 sm:p-8">
        <x-eyebrow class="text-clay">@lang('Get to know it')</x-eyebrow>
        <h2 class="mt-2 font-display text-2xl">@lang('Product description')</h2>
        <p class="mt-3 max-w-3xl text-sm leading-7 text-muted">@lang('Wireless headphones offering all-day comfort and an impressive audio experience. Focus on your music with active noise cancellation.')</p>
    </section>
@endsection
