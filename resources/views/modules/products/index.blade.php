@extends('layouts.app')

@section('title', __('Product management'))

@section('content')
    <x-admin.page-header
        :title="__('Product management')"
        :eyebrow="__('Store layout')"
        :breadcrumbs="[__('My Account') => route('profile'), __('Management Panel') => route('management.index')]"
    >
        <x-button :href="route('management.products.create')" class="w-full sm:w-auto">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            @lang('New product')
        </x-button>
    </x-admin.page-header>

    <x-admin.list-heading :title="__('Products')" :description="__('Passive products are kept in the catalog but hidden in the store.')">
        <x-badge>@lang(':count products', ['count' => $products->total()])</x-badge>
    </x-admin.list-heading>

    <x-admin.list>
        @forelse ($products as $product)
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
                        {{ $product->is_active ? __('Active') : __('Passive') }}
                    </x-badge>
                </x-slot:meta>

                <x-slot:actions>
                    <x-icon-button :href="route('management.products.edit', $product)" icon="fa-pen" :label="__('Edit :name', ['name' => $product->name])" />
                    <x-admin.delete-button
                        :action="route('management.products.destroy', $product)"
                        :label="__('Delete :name', ['name' => $product->name])"
                        :confirm="__('Are you sure you want to delete the :name product?', ['name' => $product->name])"
                        :confirm-title="__('Delete product')"
                    />
                </x-slot:actions>
            </x-admin.list-row>
        @empty
            <x-empty-state class="rounded-none border-0">@lang('No products added yet. Use the New product button to create the first one.')</x-empty-state>
        @endforelse
    </x-admin.list>

    {{ $products->links('partials.pagination', ['summary' => trans(':count products', ['count' => $products->total()])]) }}
@endsection
