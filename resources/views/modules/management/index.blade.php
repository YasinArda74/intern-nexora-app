@extends('layouts.app')

@section('title', trans('Management Panel'))

@section('content')
    <x-admin.page-header
        :title="__('Management Panel')"
        :eyebrow="__('Store layout')"
        :intro="__('Manage category and tag operations here.')"
        :breadcrumbs="[__('My Account') => route('profile')]"
    />

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,190px),1fr))] gap-3.5">
        <x-shortcut-card :href="route('management.categories.index')" icon="fa-folder-tree" :title="__('Category management')">
            @lang('Add, edit, and import categories.')
        </x-shortcut-card>

        <x-shortcut-card :href="route('management.tags.index')" icon="fa-tags" :title="__('Tag management')">
            @lang('Create, edit, and delete labels.')
        </x-shortcut-card>

        <x-shortcut-card :href="route('management.brands.index')" icon="fa-copyright" :title="__('Brand management')">
            @lang('Add, edit, and import brands.')
        </x-shortcut-card>

        <x-shortcut-card :href="route('management.products.index')" icon="fa-box" :title="__('Product management')">
            @lang('Add, edit, and delete products.')
        </x-shortcut-card>

        @php($placedOrderCount = \App\Models\Order::query()->where('status', \App\Enums\OrderStatusEnum::PLACED)->count())
        <x-shortcut-card :href="route('management.orders.index', ['status' => \App\Enums\OrderStatusEnum::PLACED->value])" icon="fa-receipt" :title="__('Order management')">
            @lang(':count orders are waiting to be prepared.', ['count' => $placedOrderCount])
        </x-shortcut-card>

        @php($pendingSellerCount = \App\Models\Seller::query()->where('status', \App\Enums\SellerStatusEnum::PENDING)->count())
        <x-shortcut-card :href="route('management.sellers.index', ['status' => \App\Enums\SellerStatusEnum::PENDING->value])" icon="fa-store" :title="__('Seller management')">
            @lang(':count applications are waiting for review.', ['count' => $pendingSellerCount])
        </x-shortcut-card>
    </div>
@endsection
