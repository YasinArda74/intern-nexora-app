@extends('layouts.app')

@section('title', trans('My account'))

@section('content')
    <x-admin.page-header
        :title="trans('My account')"
        :eyebrow="trans('Your personal space')"
        :intro="trans('Easily manage your account details, orders, and preferences.')"
    >
        @role('admin')
            <x-button :href="route('management.index')">
                <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                @lang('Management Panel')
            </x-button>
        @endrole
        @php
            $store = Auth::user()->sellers()->first();
        @endphp
        {{-- Başvurusu olan herkes panele gider; mağaza onaylı değilse panel başvuru sayfasına geri yönlendirir --}}
        <x-button :href="$store ? route('my-store.products.index') : route('seller-application.create')" :variant="$store ? 'secondary' : 'outline'">
            <i class="fa-solid fa-store" aria-hidden="true"></i>
            {{ $store ? trans('My store') : trans('Become a seller') }}
        </x-button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-button type="submit" variant="secondary">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                @lang('Sign out')
            </x-button>
        </form>
    </x-admin.page-header>

    <div class="grid items-start gap-6 md:grid-cols-[250px_minmax(0,1fr)]">
        <aside class="order-2 rounded-[18px] border border-line bg-surface p-4 md:order-none">
            <div class="flex items-center gap-3 border-b border-line pb-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-full bg-sage font-bold text-forest">{{ mb_strtoupper(mb_substr(Auth::user()->first_name, 0, 1).mb_substr(Auth::user()->last_name, 0, 1)) }}</span>
                <span>
                    <strong class="block text-[13px]">@lang('Hello!') {{ Auth::user()->first_name }}</strong>
                    <small class="mt-1 block text-[11px] text-muted">@lang('Your membership is active')</small>
                </span>
            </div>
            <nav class="flex flex-col gap-1 pt-3" aria-label="@lang('Account menu')">
                <a href="{{ route('profile') }}#orders" class="flex items-center gap-3 rounded-[11px] bg-sage px-2.5 py-3 text-xs font-bold text-forest transition hover:bg-sage hover:text-forest" aria-current="page">
                    <i class="fa-solid fa-box w-4 text-center" aria-hidden="true"></i>
                    @lang('My orders')
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-[11px] px-2.5 py-3 text-xs text-muted transition hover:bg-sage hover:text-forest">
                    <i class="fa-solid fa-user w-4 text-center" aria-hidden="true"></i>
                    @lang('My personal information')
                </a>
                <a href="{{ route('addresses.index') }}" class="flex items-center gap-3 rounded-[11px] px-2.5 py-3 text-xs text-muted transition hover:bg-sage hover:text-forest">
                    <i class="fa-solid fa-location-dot w-4 text-center" aria-hidden="true"></i>
                    @lang('My addresses')
                </a>
                <a href="#" class="flex items-center gap-3 rounded-[11px] px-2.5 py-3 text-xs text-muted transition hover:bg-sage hover:text-forest">
                    <i class="fa-solid fa-credit-card w-4 text-center" aria-hidden="true"></i>
                    @lang('My payment methods')
                </a>
                <a href="{{ route('favorites.index') }}" class="flex items-center gap-3 rounded-[11px] px-2.5 py-3 text-xs text-muted transition hover:bg-sage hover:text-forest">
                    <i class="fa-regular fa-heart w-4 text-center" aria-hidden="true"></i>
                    @lang('My favorites')
                </a>
            </nav>
        </aside>

        <section class="min-w-0" aria-label="@lang('Account overview')">
            @unless (Auth::user()->hasVerifiedEmail())
                <div class="mb-4 flex flex-col items-start justify-between gap-3 rounded-[18px] border border-clay/30 bg-surface p-5 sm:flex-row sm:items-center">
                    <div>
                        <strong class="block text-sm">@lang('Your email address is not verified yet.')</strong>
                        <p class="mt-1 text-xs text-muted">@lang('Verify your email to use your cart, place orders and apply as a seller.')</p>
                    </div>
                    <form action="{{ route('verification.send') }}" method="POST">
                        @csrf
                        <x-button type="submit" variant="outline">
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                            @lang('Resend verification email')
                        </x-button>
                    </form>
                </div>
            @endunless

            <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,190px),1fr))] gap-3.5">
                <x-shortcut-card href="#orders" icon="fa-box" :title="trans('My orders')" :action="trans('View')">
                    @lang('View your recent orders')
                </x-shortcut-card>
                <x-shortcut-card :href="route('addresses.index')" icon="fa-location-dot" :title="trans('My addresses')" :action="trans('View')">
                    @lang('Manage your delivery addresses')
                </x-shortcut-card>
                <x-shortcut-card :href="route('profile.edit')" icon="fa-user-pen" :title="trans('Personal information')" :action="trans('View')">
                    @lang('Update your account information')
                </x-shortcut-card>
            </div>

            <section id="orders" class="mt-4.5 rounded-[18px] border border-line bg-surface p-5">
                <h2 class="font-display text-xl font-medium">@lang('My orders')</h2>
                <div class="mt-4 flex flex-col gap-2.5">
                    @forelse ($orders as $order)
                        <a href="{{ route('orders.show', $order) }}" class="flex flex-col items-start justify-between gap-3.5 rounded-xl bg-page p-4 text-xs transition hover:bg-sage sm:flex-row sm:items-center">
                            <div>
                                <strong>#{{ $order->orderNumber() }}</strong>
                                <p class="mt-1 text-[11px] text-muted">
                                    {{ $order->created_at->format('d.m.Y') }} · @lang(':count items', ['count' => $order->items_count]) · {{ number_format($order->total, 2, ',', '.') }} TL
                                </p>
                            </div>
                            <x-badge :variant="$order->status->badgeVariant()">{{ $order->status->label() }}</x-badge>
                        </a>
                    @empty
                        <x-empty-state>@lang('You have no orders yet.')</x-empty-state>
                    @endforelse
                </div>
            </section>
        </section>
    </div>
@endsection
