@extends('layouts.app')

{{-- Admin kataloğu ve satıcının "Mağazam" paneli aynı listeyi kullanır; $stores yalnızca satıcı panelinde gelir --}}
@php
    $routePrefix = isset($stores) ? 'my-store.products' : 'management.products';
@endphp

@section('title', isset($stores) ? trans('My store') : trans('Product management'))

@section('content')
    <x-admin.page-header
        :title="isset($stores) ? trans('My store') : trans('Product management')"
        :eyebrow="isset($stores) ? $stores->pluck('name')->join(', ') : trans('Store layout')"
        :intro="isset($stores) ? trans('Add, edit and delete the products of your store.') : null"
        :breadcrumbs="isset($stores)
            ? [trans('My Account') => route('profile')]
            : [trans('My Account') => route('profile'), trans('Management Panel') => route('management.index')]"
    >
        @if (isset($stores))
            <x-button :href="route('my-store.orders.index')" variant="secondary" class="w-full sm:w-auto">
                <i class="fa-solid fa-receipt" aria-hidden="true"></i>
                @lang('Store orders')
            </x-button>
        @endif
        @if (isset($stores) && $isOwner)
            <x-button :href="route('my-store.staff.index')" variant="secondary" class="w-full sm:w-auto">
                <i class="fa-solid fa-users" aria-hidden="true"></i>
                @lang('Store staff')
            </x-button>
        @endif
        <x-button :href="route($routePrefix.'.create')" class="w-full sm:w-auto">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            @lang('New product')
        </x-button>
    </x-admin.page-header>

    <x-admin.list-heading :title="trans('Products')" :description="trans('Passive products are kept in the catalog but hidden in the store.')">
        <x-badge>@lang(':count products', ['count' => $products->total()])</x-badge>
    </x-admin.list-heading>

    <x-admin.list>
        @forelse ($products as $product)
            @if (isset($stores) && ($loop->first || $products[$loop->index - 1]->seller_id !== $product->seller_id))
                <h3 class="bg-page px-3.5 py-2.5 text-xs font-bold">{{ $product->seller->name }}</h3>
            @endif
            <x-admin.list-row :title="$product->name" icon="fa-box">
                <x-slot:leading>
                    @if ($product->hasMedia('cover'))
                        <img src="{{ $product->getFirstMediaUrl('cover', 'thumb') }}" alt="{{ $product->name }}" class="size-10 shrink-0 rounded-lg border border-line object-cover">
                    @else
                        <x-empty-state class="shrink-0 rounded-lg p-1.5 text-[10px]">@lang('No image')</x-empty-state>
                    @endif
                </x-slot:leading>

                <x-slot:subtitle>
                    <span class="font-semibold text-foreground">{{ number_format((float) $product->price, 2, ',', '.') }} ₺</span>
                    · @lang('Stock: :count', ['count' => $product->stock])
                </x-slot:subtitle>

                <x-slot:meta>
                    @if ($product->stock === 0)
                        <x-badge variant="warning">@lang('Out of stock')</x-badge>
                    @endif
                    <x-badge :variant="$product->is_active ? 'success' : 'muted'">
                        {{ $product->is_active ? trans('Active') : trans('Passive') }}
                    </x-badge>
                </x-slot:meta>

                <x-slot:actions>
                    <x-icon-button :href="route($routePrefix.'.edit', $product)" icon="fa-pen" :label="trans('Edit :name', ['name' => $product->name])" />
                    <x-admin.delete-button
                        :action="route($routePrefix.'.destroy', $product)"
                        :label="trans('Delete :name', ['name' => $product->name])"
                        :confirm="trans('Are you sure you want to delete the :name product?', ['name' => $product->name])"
                        :confirm-title="trans('Delete product')"
                    />
                </x-slot:actions>
            </x-admin.list-row>
        @empty
            <x-empty-state class="rounded-none border-0">@lang('No products added yet. Use the New product button to create the first one.')</x-empty-state>
        @endforelse
    </x-admin.list>

    {{ $products->links('partials.pagination', ['summary' => trans(':count products', ['count' => $products->total()])]) }}
@endsection
