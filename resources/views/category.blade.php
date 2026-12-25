@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <nav class="mb-6 text-xs text-muted" aria-label="@lang('Breadcrumb')">
        <a href="{{ route('home') }}" class="hover:text-forest">@lang('Home')</a>
        <span class="mx-2">/</span>
        <span class="text-ink">{{ $category->name }}</span>
    </nav>

    <section class="rounded-3xl bg-sage px-6 py-8 sm:px-10 sm:py-10">
        <h1 class="font-display text-4xl">{{ $category->name }}</h1>
        @if ($category->description)
            <p class="mt-3 max-w-xl text-sm leading-6 text-muted">{{ $category->description }}</p>
        @endif
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-[250px_1fr]">
        <aside class="flex h-fit flex-col gap-4">
            @if ($category->children->isNotEmpty())
                <div class="bg-surface rounded-2xl border border-line p-5">
                    <h2 class="font-semibold">{{$category->name}}</h2>
                    <nav class="mt-4 flex flex-col gap-3 text-sm text-muted" aria-label="@lang('Subcategories')">
                        @foreach ($category->children as $child)
                            <a href="{{ route('category.show', $child) }}" class="hover:text-forest">{{ $child->name }}</a>
                        @endforeach
                    </nav>
                </div>
            @endif

            @include('partials.product-filters')
        </aside>

        <section>
            <div class="bg-surface mb-4 rounded-2xl border border-line p-4">
                <p class="text-sm font-semibold">@lang('Products') <span class="font-normal text-muted">· @lang(':count products', ['count' => $products->total()])</span></p>
            </div>

            @if ($products->isEmpty())
                <x-empty-state>@lang('There are no products in this category yet.')</x-empty-state>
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
@endsection
