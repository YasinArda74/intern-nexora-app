@extends('layouts.app')

@section('title', trans('Order').' #'.$order->orderNumber())

@section('content')
    <x-admin.page-header
        :title="trans('Order').' #'.$order->orderNumber()"
        :eyebrow="$order->created_at->translatedFormat('d M Y H:i')"
        :breadcrumbs="[
            trans('My Account') => route('profile'),
            trans('My store') => route('my-store.products.index'),
            trans('Store orders') => route('my-store.orders.index'),
        ]"
    >
        <x-badge :variant="$order->status->badgeVariant()">{{ $order->status->label() }}</x-badge>
    </x-admin.page-header>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <section class="rounded-[18px] border border-line bg-surface p-5">
            <h2 class="text-base font-bold">@lang('Your products in this order')</h2>
            <ul class="mt-4 divide-y divide-line">
                @foreach ($order->items as $item)
                    <li class="flex flex-wrap items-center gap-3 py-3 first:pt-0 last:pb-0">
                        <span class="min-w-0 flex-1">
                            <strong class="block text-[13px]">{{ $item->product_name }}</strong>
                            <span class="block text-[11px] text-muted">
                                {{ number_format((float) $item->unit_price, 2, ',', '.') }} TL × {{ $item->quantity }} · {{ $item->seller?->name }}
                            </span>
                        </span>
                        <strong class="text-[13px]">{{ number_format($item->lineTotal(), 2, ',', '.') }} TL</strong>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 flex justify-between border-t border-line pt-4 text-base font-bold">
                <span>@lang('Your total')</span>
                <span>{{ number_format($order->items->sum(fn ($item) => $item->lineTotal()), 2, ',', '.') }} TL</span>
            </div>

            <h2 class="mt-6 text-base font-bold">@lang('Delivery address')</h2>
            <p class="mt-2 text-[13px]">{{ $order->address_title }}</p>
            <p class="mt-1 text-[13px] text-muted">{{ $order->address_line }} {{ $order->address_district }} / {{ $order->address_city }}</p>
        </section>

        <aside class="flex flex-col gap-4 lg:sticky lg:top-6">
            @include('partials.order-status-history', ['histories' => $order->statusHistories])
        </aside>
    </div>
@endsection
