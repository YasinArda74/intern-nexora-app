@extends('layouts.app')

@section('title', __('Order').' #'.$order->orderNumber())

@section('content')
    <x-admin.page-header
        :title="__('Order').' #'.$order->orderNumber()"
        :eyebrow="$order->created_at->format('d.m.Y H:i')"
        :breadcrumbs="[__('My Account') => route('profile')]"
    >
        <x-badge :variant="$order->status->badgeVariant()">{{ $order->status->label() }}</x-badge>
        @if ($order->status === \App\Enums\OrderStatusEnum::PENDING_PAYMENT)
            <form method="POST" action="{{ route('payments.pay', $order) }}">
                @csrf
                <x-button type="submit">
                    <i class="fa-solid fa-credit-card" aria-hidden="true"></i>
                    @lang('Complete payment')
                </x-button>
            </form>
        @endif
        @if ($order->status->isCancellableByCustomer())
            <form
                method="POST"
                action="{{ route('orders.cancel', $order) }}"
                data-confirm="@lang('Are you sure you want to cancel this order?')"
                data-confirm-title="@lang('Cancel order')"
                data-confirm-accept="@lang('Cancel order')"
            >
                @csrf
                @method('PATCH')
                <x-button type="submit" variant="secondary">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    @lang('Cancel order')
                </x-button>
            </form>
        @endif
    </x-admin.page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <section class="flex flex-col gap-3" aria-label="@lang('Order items')">
            @foreach ($order->items as $item)
                <article class="bg-surface flex flex-wrap items-center gap-4 rounded-2xl border border-line p-4">
                    <div class="min-w-36 flex-1">
                        <h2 class="font-semibold">{{ $item->product_name }}</h2>
                        <p class="mt-1 text-xs text-muted">{{ number_format($item->unit_price, 2, ',', '.') }} TL × {{ $item->quantity }}</p>
                    </div>
                    <strong>{{ number_format($item->lineTotal(), 2, ',', '.') }} TL</strong>
                </article>
            @endforeach
        </section>

        <aside class="bg-surface h-fit rounded-2xl border border-line p-5 sm:p-6">
            <h2 class="font-display text-xl">@lang('Delivery address')</h2>
            <p class="mt-3 text-sm font-semibold">{{ $order->address_title }}</p>
            <p class="mt-1 text-sm text-muted">{{ $order->address_line }}</p>
            <p class="mt-1 text-sm text-muted">{{ $order->address_district }} / {{ $order->address_city }}</p>
            <p class="mt-1 text-sm text-muted">{{ $order->address_phone }}</p>
            <div class="my-5 border-t border-line"></div>
            <div class="flex justify-between text-lg font-bold"><span>@lang('Total')</span><span>{{ number_format($order->total, 2, ',', '.') }} TL</span></div>
            @if ($order->status === \App\Enums\OrderStatusEnum::PENDING_PAYMENT)
                <p class="mt-3 text-xs text-muted">@lang('Products are reserved for 30 minutes. Orders that are not paid by then are cancelled.')</p>
            @endif
        </aside>
    </div>

    <div class="mt-6 max-w-xl">
        @include('partials.order-status-history', ['histories' => $order->statusHistories])
    </div>
@endsection
