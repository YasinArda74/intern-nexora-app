@extends('layouts.app')

@use('App\Enums\OrderStatusEnum')

@php
    $totalCount = $statusCounts->sum();
@endphp

@section('title', trans('Order management'))

@section('content')
    <x-admin.page-header
        :title="trans('Order management')"
        :eyebrow="trans('Marketplace')"
        :intro="trans('Follow orders and move them through preparation, shipping and delivery.')"
        :breadcrumbs="[trans('My Account') => route('profile'), trans('Management Panel') => route('management.index')]"
    />

    <nav class="mb-6 flex gap-2 overflow-x-auto pb-1" aria-label="@lang('Filter by status')">
        @foreach ([null, ...OrderStatusEnum::cases()] as $filter)
            @php
                $isActive = $currentStatus === $filter;
                $count = $filter ? ($statusCounts[$filter->value] ?? 0) : $totalCount;
            @endphp
            <a
                href="{{ route('management.orders.index', $filter ? ['status' => $filter->value] : []) }}"
                @class([
                    'flex shrink-0 items-center gap-2 rounded-full border px-3.5 py-2 text-xs font-semibold transition',
                    'border-forest bg-forest text-white dark:bg-[#93aa91] dark:text-ink' => $isActive,
                    'border-line bg-surface text-muted hover:border-forest hover:text-forest' => ! $isActive,
                ])
                @if ($isActive) aria-current="page" @endif
            >
                {{ $filter?->label() ?? trans('All') }}
                <span @class([
                    'rounded-full px-1.5 py-0.5 text-[10px]',
                    'bg-white/20' => $isActive,
                    'bg-page' => ! $isActive,
                ])>{{ $count }}</span>
            </a>
        @endforeach
    </nav>

    <x-admin.list-heading
        :title="$currentStatus ? $currentStatus->label() : trans('All orders')"
        :description="trans('Open an order to see the details and change its status.')"
    >
        <x-badge>@lang(':count orders', ['count' => $orders->total()])</x-badge>
    </x-admin.list-heading>

    <x-admin.list>
        @forelse ($orders as $order)
            <x-admin.list-row :title="'#'.$order->orderNumber()" icon="fa-receipt">
                <x-slot:subtitle>
                    {{ $order->user->first_name }} {{ $order->user->last_name }}
                    · @lang(':count items', ['count' => $order->items_count])
                    · <span class="font-semibold text-foreground">{{ number_format((float) $order->total, 2, ',', '.') }} TL</span>
                </x-slot:subtitle>

                <x-slot:meta>
                    <span class="hidden text-[11px] text-muted sm:inline">{{ $order->created_at->translatedFormat('d M Y H:i') }}</span>
                    <x-badge :variant="$order->status->badgeVariant()">{{ $order->status->label() }}</x-badge>
                </x-slot:meta>

                <x-slot:actions>
                    <x-icon-button :href="route('management.orders.show', $order)" icon="fa-eye" :label="trans('View order :number', ['number' => $order->orderNumber()])" />
                </x-slot:actions>
            </x-admin.list-row>
        @empty
            <x-empty-state class="rounded-none border-0">@lang('There are no orders in this list.')</x-empty-state>
        @endforelse
    </x-admin.list>

    {{ $orders->links('partials.pagination', ['summary' => trans(':count orders', ['count' => $orders->total()])]) }}
@endsection
