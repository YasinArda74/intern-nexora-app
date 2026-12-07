@extends('layouts.app')

@section('title', trans('Good finds start here'))

@section('content')
    <section class="relative isolate overflow-hidden rounded-[2rem] bg-forest px-6 py-12 text-white sm:px-12 sm:py-16">
        <div class="absolute -right-20 -top-24 -z-10 size-80 rounded-full border border-white/10 sm:size-[30rem]"></div>
        <div class="absolute -right-8 top-10 -z-10 hidden size-64 items-center justify-center rounded-full bg-white/5 text-8xl text-sage/80 md:flex">
            <i class="fa-solid fa-headphones-simple" aria-hidden="true"></i>
        </div>
        <div class="max-w-xl">
            <x-eyebrow class="text-sage">@lang('The Nexora edit')</x-eyebrow>
            <h1 class="mt-5 font-display text-4xl leading-tight sm:text-6xl">@lang('Little discoveries for every day.')</h1>
            <p class="mt-5 max-w-md text-sm leading-7 text-white/75 sm:text-base">
                @lang('Discover thoughtfully selected products for your life. The things you are looking for are closer than you think.')
            </p>
            @if ($rootCategories->isNotEmpty())
                <x-button :href="route('category.show', $rootCategories->first())" variant="light" size="lg" class="mt-7">
                    @lang('Explore the collection') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </x-button>
            @endif
        </div>
    </section>

    <section id="categories" class="mt-12 scroll-mt-6 sm:mt-16">
        <div class="mb-6">
            <x-eyebrow class="text-clay">@lang('Take a look')</x-eyebrow>
            <h2 class="mt-2 font-display text-3xl">@lang('What are you looking for today?')</h2>
        </div>
        @if ($rootCategories->isEmpty())
            <x-empty-state>@lang('There are no categories yet.')</x-empty-state>
        @else
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7">
                @foreach ($rootCategories as $rootCategory)
                    <a href="{{ route('category.show', $rootCategory) }}" class="bg-surface group rounded-2xl border border-line p-4 text-center transition hover:-translate-y-1 hover:border-forest/30 sm:p-5">
                        <span class="mx-auto grid size-12 place-items-center rounded-full bg-sage font-display text-lg text-forest transition group-hover:bg-forest group-hover:text-white">
                            {{ mb_substr($rootCategory->name, 0, 1) }}
                        </span>
                        <span class="mt-3 block text-xs font-semibold sm:text-sm">{{ $rootCategory->name }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-12 sm:mt-16">
        <div class="mb-6">
            <x-eyebrow class="text-clay">@lang('New arrivals')</x-eyebrow>
            <h2 class="mt-2 font-display text-3xl">@lang('Popular products')</h2>
        </div>
        @if ($products->isEmpty())
            <x-empty-state>@lang('There are no products yet.')</x-empty-state>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" :is-favorited="$favoriteProductIds->contains($product->id)" />
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-12 flex flex-col gap-5 rounded-3xl bg-sage p-6 sm:mt-16 sm:flex-row sm:items-center sm:justify-between sm:p-9">
        <div>
            <x-eyebrow class="text-forest">@lang('Good things are inside')</x-eyebrow>
            <h2 class="mt-2 font-display text-2xl">@lang('Stay up to date with new discoveries.')</h2>
            <p class="mt-2 text-sm text-muted">@lang('Nexora picks, delivered to your inbox from time to time.')</p>
        </div>
        @if ($rootCategories->isNotEmpty())
            <x-button :href="route('category.show', $rootCategories->first())" variant="outline" size="lg" class="w-fit">@lang('Start exploring')</x-button>
        @endif
    </section>
@endsection
