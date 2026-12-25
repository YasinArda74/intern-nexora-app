@extends('layouts.app')

@section('title', __('Search'))

@section('content')
    <nav class="mb-6 text-xs text-muted" aria-label="@lang('Breadcrumb')">
        <a href="{{ route('home') }}" class="hover:text-forest">@lang('Home')</a>
        <span class="mx-2">/</span>
        <span class="text-ink">@lang('Search')</span>
    </nav>

    @if ($products === null)
        <x-empty-state>@lang('Type something in the search bar to find products.')</x-empty-state>
    @else
        <div class="grid gap-6 lg:grid-cols-[250px_1fr]">
        <aside class="h-fit">
            @include('partials.product-filters')
        </aside>

        <section>
        <div class="bg-surface mb-4 rounded-2xl border border-line p-4">
            <p class="text-sm font-semibold">
                “{{ $searchTerm }}”
                <span class="font-normal text-muted">· @lang(':count results found', ['count' => $products->total()])</span>
            </p>
        </div>

        @if ($products->isEmpty())
            <x-empty-state>@lang('No products matched your search.')</x-empty-state>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($products as $product)
                    <x-product-card :product="$product" :is-favorited="$favoriteProductIds->contains($product->id)" />
                @endforeach
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
        @endif
        </section>
        </div>
    @endif
@endsection
