@extends('layouts.app')

@section('title', trans('Store orders'))

@section('content')
    <x-admin.page-header
        :title="trans('Store orders')"
        :eyebrow="trans('My store')"
        :intro="trans('Orders that contain products from your store.')"
        :breadcrumbs="[trans('My Account') => route('profile'), trans('My store') => route('my-store.products.index')]"
    />

    <x-admin.list-heading :title="trans('Orders')" :description="trans('Only the lines of your store and their total are shown.')">
        <x-badge>@lang(':count orders', ['count' => $orders->total()])</x-badge>
    </x-admin.list-heading>

    <x-admin.list>
        @forelse ($orders as $order)
            <x-admin.list-row :title="'#'.$order->orderNumber()" icon="fa-receipt">
                <x-slot:subtitle>
                    @lang(':count items', ['count' => $order->items->sum('quantity')])
                    · <span class="font-semibold text-foreground">{{ number_format($order->items->sum(fn ($item) => $item->lineTotal()), 2, ',', '.') }} TL</span>
                </x-slot:subtitle>

                <x-slot:meta>
                    <span class="hidden text-[11px] text-muted sm:inline">{{ $order->created_at->translatedFormat('d M Y H:i') }}</span>
                    <x-badge :variant="$order->status->badgeVariant()">{{ $order->status->label() }}</x-badge>
                </x-slot:meta>

                <x-slot:actions>
                    <x-icon-button :href="route('my-store.orders.show', $order)" icon="fa-eye" :label="trans('View order :number', ['number' => $order->orderNumber()])" />
                </x-slot:actions>
            </x-admin.list-row>
        @empty
            <x-empty-state class="rounded-none border-0">@lang('Your store has no orders yet.')</x-empty-state>
        @endforelse
    </x-admin.list>

    {{ $orders->links('partials.pagination', ['summary' => trans(':count orders', ['count' => $orders->total()])]) }}
@endsection
