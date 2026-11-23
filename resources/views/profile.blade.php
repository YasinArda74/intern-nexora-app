@extends('layouts.app')

@section('title', 'Hesabım')

@section('body-class', 'min-h-screen account-page')

@section('content')
    <header class="profile-heading">
        <div>
            <p class="eyebrow">Kişisel alanın</p>
            <h1>Hesabım</h1>
            <p class="intro">Hesap bilgilerini, siparişlerini ve tercihlerini kolayca yönet.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            @role('admin')
                <a href="{{ route('profile.categories.index') }}" class="button">
                    <i class="fa-solid fa-tags" aria-hidden="true"></i>
                    Kategorileri yönet
                </a>
            @endrole
            <a href="{{ route('logout') }}" class="button button-secondary">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                Çıkış yap
            </a>
        </div>
    </header>

    <div class="profile-grid">
        <aside class="profile-sidebar">
            <div class="profile-user">
                <span class="avatar">AY</span>
                <span>
                    <strong>Merhaba! {{ Auth::user()->first_name }}</strong>
                    <small>Üyeliğin aktif</small>
                </span>
            </div>
            <nav class="account-nav" aria-label="Hesap menüsü">
                <a href="/profile" class="active"><i class="fa-solid fa-box" aria-hidden="true"></i>Siparişlerim</a>
                <a href="/profile"><i class="fa-solid fa-user" aria-hidden="true"></i>Kişisel bilgilerim</a>
                <a href="/profile"><i class="fa-solid fa-location-dot" aria-hidden="true"></i>Adreslerim</a>
                <a href="#"><i class="fa-solid fa-credit-card" aria-hidden="true"></i>Ödeme yöntemlerim</a>
                <a href="{{ route('favorites') }}"><i class="fa-regular fa-heart" aria-hidden="true"></i>Favorilerim</a>
                @role('admin')
                    <a href="{{ route('profile.categories.index') }}"><i class="fa-solid fa-tags" aria-hidden="true"></i>Kategori yönetimi</a>
                @endrole
            </nav>
        </aside>

        <section class="profile-content" aria-label="Hesap özeti">
            <div class="shortcut-grid">
                <a href="/profile" class="shortcut-card">
                    <i class="fa-solid fa-box shortcut-icon" aria-hidden="true"></i>
                    <strong>Siparişlerim</strong>
                    <span>Son siparişlerini görüntüle</span>
                    <small>Görüntüle <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
                </a>
                <a href="/profile" class="shortcut-card">
                    <i class="fa-solid fa-location-dot shortcut-icon" aria-hidden="true"></i>
                    <strong>Adreslerim</strong>
                    <span>Teslimat adreslerini yönet</span>
                    <small>Görüntüle <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
                </a>
                <a href="/profile" class="shortcut-card">
                    <i class="fa-solid fa-user-pen shortcut-icon" aria-hidden="true"></i>
                    <strong>Kişisel bilgiler</strong>
                    <span>Hesap bilgilerini güncelle</span>
                    <small>Görüntüle <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
                </a>
                @role('admin')
                    <a href="{{ route('profile.categories.index') }}" class="shortcut-card">
                        <i class="fa-solid fa-tags shortcut-icon" aria-hidden="true"></i>
                        <strong>Kategori yönetimi</strong>
                        <span>Kategorileri ekle ve düzenle</span>
                        <small>Görüntüle <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
                    </a>
                @endrole
            </div>

            <section class="last-order">
                <h2>Son siparişin</h2>
                <div class="order-summary">
                    <div>
                        <strong>#NX-2026-01482</strong>
                        <p>Kablosuz Bluetooth Kulaklık · 2.499 TL</p>
                    </div>
                    <span class="order-status">Teslim edildi</span>
                </div>
            </section>
        </section>
    </div>
@endsection
