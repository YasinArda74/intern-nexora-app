@extends('layouts.app')

@section('title', 'Kablosuz Bluetooth Kulaklık')

@section('content')
    <nav class="mb-6 text-xs text-muted" aria-label="İçerik yolu">
        <a href="{{ route('home') }}" class="hover:text-forest">Ana sayfa</a>
        <span class="mx-2">/</span>
        <a href="{{ route('category') }}" class="hover:text-forest">Elektronik</a>
        <span class="mx-2">/</span>
        <span class="text-ink">Kulaklık</span>
    </nav>

    <div class="grid gap-5 lg:grid-cols-[1.05fr_1fr_280px]">
        <div class="surface rounded-3xl border border-soft p-4 sm:p-6">
            <div class="product-image rounded-2xl">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=1000&q=85" alt="Kablosuz Bluetooth kulaklık">
            </div>
        </div>

        <section class="surface rounded-3xl border border-soft p-6 sm:p-8">
            <p class="eyebrow text-clay">Sony · Nexora seçimi</p>
            <h1 class="mt-3 font-display text-3xl leading-tight">Kablosuz Bluetooth Kulaklık, Aktif Gürültü Engelleme</h1>
            <p class="mt-4 text-sm text-clay"><i class="fa-solid fa-star" aria-hidden="true"></i> 4.8 <span class="text-muted">· 1.240 değerlendirme</span></p>
            <div class="my-6 border-y border-soft py-5">
                <p class="text-sm text-muted"><del>3.299 TL</del></p>
                <p class="mt-1 text-3xl font-bold">2.499 TL</p>
                <p class="mt-2 text-xs font-semibold text-forest">Sepette ekstra %10 indirim</p>
            </div>
            <h2 class="font-semibold">Ürün özellikleri</h2>
            <ul class="mt-3 flex flex-col gap-3 text-sm text-muted">
                <li><i class="fa-solid fa-check mr-2 text-forest" aria-hidden="true"></i>Aktif gürültü engelleme</li>
                <li><i class="fa-solid fa-check mr-2 text-forest" aria-hidden="true"></i>30 saate kadar pil ömrü</li>
                <li><i class="fa-solid fa-check mr-2 text-forest" aria-hidden="true"></i>Hızlı ve ücretsiz kargo</li>
            </ul>
        </section>

        <aside class="surface h-fit rounded-3xl border border-soft p-5">
            <p class="text-sm font-semibold text-forest"><i class="fa-solid fa-truck mr-2" aria-hidden="true"></i>Yarın kapında</p>
            <div class="my-5 border-t border-soft"></div>
            <p class="text-xs text-muted">Satıcı</p>
            <p class="mt-1 font-semibold">Nexora</p>
            <p class="mt-5 text-2xl font-bold">2.499 TL</p>
            <a href="{{ route('sepet') }}" class="btn-primary mt-4 w-full">Sepete ekle</a>
            <a href="{{ route('favorites') }}" class="btn-outline mt-2 w-full"><i class="fa-regular fa-heart" aria-hidden="true"></i>Favorilere ekle</a>
            <p class="mt-4 text-center text-xs text-muted"><i class="fa-solid fa-lock mr-1" aria-hidden="true"></i>Güvenli alışveriş</p>
        </aside>
    </div>

    <section class="surface mt-6 rounded-3xl border border-soft p-6 sm:p-8">
        <p class="eyebrow text-clay">Yakından tanı</p>
        <h2 class="mt-2 font-display text-2xl">Ürün açıklaması</h2>
        <p class="mt-3 max-w-3xl text-sm leading-7 text-muted">Gün boyu konfor ve etkileyici ses deneyimi sunan kablosuz kulaklık. Aktif gürültü engelleme özelliğiyle müziğine odaklan.</p>
    </section>
@endsection
