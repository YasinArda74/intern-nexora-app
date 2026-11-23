@extends('layouts.app')

@section('title', trans('My account'))

@section('body-class', 'min-h-screen account-page')

@section('content')
    <header class="profile-heading">
        <div>
            <p class="eyebrow">@lang('Your personal space')</p>
            <h1>@lang('My account')</h1>
            <p class="intro">@lang('Easily manage your account details, orders, and preferences.')</p>
        </div>
        <div class="flex flex-wrap gap-3">
            @role('admin')
                <a href="{{ route('profile.management.index') }}" class="button">
                    <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                    Yönetim Paneli
                </a>
            @endrole
            <a href="{{ route('logout') }}" class="button button-secondary">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                @lang('Sign out')
            </a>
        </div>
    </header>

    <div class="profile-grid">
        <aside class="profile-sidebar">
            <div class="profile-user">
                <span class="avatar">AY</span>
                <span>
                    <strong>@lang('Hello!') {{ Auth::user()->first_name }}</strong>
                    <small>@lang('Your membership is active')</small>
                </span>
            </div>
            <nav class="account-nav" aria-label="Hesap menüsü">
                <a href="/profile" class="active"><i class="fa-solid fa-box" aria-hidden="true"></i>Siparişlerim</a>
                <a href="/profile"><i class="fa-solid fa-user" aria-hidden="true"></i>Kişisel bilgilerim</a>
                <a href="/profile"><i class="fa-solid fa-location-dot" aria-hidden="true"></i>Adreslerim</a>
                <a href="#"><i class="fa-solid fa-credit-card" aria-hidden="true"></i>Ödeme yöntemlerim</a>
                <a href="{{ route('favorites') }}"><i class="fa-regular fa-heart" aria-hidden="true"></i>Favorilerim</a>
            </nav>
        </aside>

        <section class="profile-content" aria-label="@lang('Account overview')">
            <div class="shortcut-grid">
                <a href="/profile" class="shortcut-card">
                    <i class="fa-solid fa-box shortcut-icon" aria-hidden="true"></i>
                    <strong>@lang('My orders')</strong>
                    <span>@lang('View your recent orders')</span>
                    <small>@lang('View') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
                </a>
                <a href="/profile" class="shortcut-card">
                    <i class="fa-solid fa-location-dot shortcut-icon" aria-hidden="true"></i>
                    <strong>@lang('My addresses')</strong>
                    <span>@lang('Manage your delivery addresses')</span>
                    <small>@lang('View') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
                </a>
                <a href="/profile" class="shortcut-card">
                    <i class="fa-solid fa-user-pen shortcut-icon" aria-hidden="true"></i>
                    <strong>@lang('Personal information')</strong>
                    <span>@lang('Update your account information')</span>
                    <small>@lang('View') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
                </a>
            </div>

            <section class="last-order">
                <h2>@lang('Your latest order')</h2>
                <div class="order-summary">
                    <div>
                        <strong>#NX-2026-01482</strong>
                        <p>{{ trans('Wireless Bluetooth Headphones') }} · 2.499 TL</p>
                    </div>
                    <span class="order-status">@lang('Delivered')</span>
                </div>
            </section>
        </section>
    </div>
@endsection
