@extends('layouts.app')

@use('App\Enums\SellerStatusEnum')

@php
    $totalCount = $statusCounts->sum();
@endphp

@section('title', __('Seller management'))

@section('content')
    <x-admin.page-header
        :title="__('Seller management')"
        :eyebrow="__('Marketplace')"
        :intro="__('Review seller applications and manage store statuses.')"
        :breadcrumbs="[__('My Account') => route('profile'), __('Management Panel') => route('management.index')]"
    />

    <nav class="mb-6 flex gap-2 overflow-x-auto pb-1" aria-label="@lang('Filter by status')">
        @foreach ([null, ...SellerStatusEnum::cases()] as $filter)
            @php
                $isActive = $currentStatus === $filter;
                $count = $filter ? ($statusCounts[$filter->value] ?? 0) : $totalCount;
            @endphp
            <a
                href="{{ route('management.sellers.index', $filter ? ['status' => $filter->value] : []) }}"
                @class([
                    'flex shrink-0 items-center gap-2 rounded-full border px-3.5 py-2 text-xs font-semibold transition',
                    'border-forest bg-forest text-white dark:bg-[#93aa91] dark:text-ink' => $isActive,
                    'border-line bg-surface text-muted hover:border-forest hover:text-forest' => ! $isActive,
                ])
                @if ($isActive) aria-current="page" @endif
            >
                {{ $filter?->label() ?? __('All') }}
                <span @class([
                    'rounded-full px-1.5 py-0.5 text-[10px]',
                    'bg-white/20' => $isActive,
                    'bg-page' => ! $isActive,
                ])>{{ $count }}</span>
            </a>
        @endforeach
    </nav>

    <x-admin.list-heading
        :title="$currentStatus ? __(':status applications', ['status' => $currentStatus->label()]) : __('All sellers')"
        :description="__('Open a seller to see the details and change its status.')"
    >
        <x-badge>@lang(':count sellers', ['count' => $sellers->total()])</x-badge>
    </x-admin.list-heading>

    <x-admin.list>
        @forelse ($sellers as $seller)
            <x-admin.list-row :title="$seller->name" icon="fa-store">
                <x-slot:subtitle>
                    {{ $seller->company_name }} · {{ $seller->city }}
                    @if ($owner = $seller->owners->first())
                        · {{ $owner->first_name }} {{ $owner->last_name }}
                    @endif
                </x-slot:subtitle>

                <x-slot:meta>
                    <span class="hidden text-[11px] text-muted sm:inline">{{ $seller->created_at->translatedFormat('d M Y') }}</span>
                    <x-badge :variant="$seller->status->badgeVariant()">{{ $seller->status->label() }}</x-badge>
                </x-slot:meta>

                <x-slot:actions>
                    <x-icon-button :href="route('management.sellers.show', $seller)" icon="fa-eye" :label="__('Review :name', ['name' => $seller->name])" />
                </x-slot:actions>
            </x-admin.list-row>
        @empty
            <x-empty-state class="rounded-none border-0">@lang('There are no sellers in this list.')</x-empty-state>
        @endforelse
    </x-admin.list>

    {{ $sellers->links('partials.pagination', ['summary' => trans(':count sellers', ['count' => $sellers->total()])]) }}
@endsection
