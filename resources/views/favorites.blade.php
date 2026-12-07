@extends('layouts.app')

@section('title', trans('My favorites'))

@section('content')
    <div class="mb-7">
        <x-eyebrow class="text-clay">@lang('Your favorites in one place')</x-eyebrow>
        <h1 class="mt-2 font-display text-4xl">@lang('My favorites')</h1>
        <p class="mt-2 text-sm text-muted">@lang('Find the products you want to explore later here.')</p>
    </div>

    <div class="bg-surface mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line p-4">
        <span class="text-sm font-semibold">@lang('Saved products') <span class="font-normal text-muted">· @lang(':count products', ['count' => $products->total()])</span></span>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-forest hover:text-clay">@lang('Continue shopping') <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i></a>
    </div>

    @if ($products->isEmpty())
        <x-empty-state>@lang('You have no favorite products yet.')</x-empty-state>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" :is-favorited="true" />
            @endforeach
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif
@endsection
