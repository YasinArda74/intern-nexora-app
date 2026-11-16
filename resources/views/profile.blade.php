@php use Illuminate\Support\Facades\Auth; @endphp
@extends('layouts.app')

@section('title', 'Hesabım')

@section('content')
    <div class="mb-7">
        <p class="eyebrow text-clay">Kişisel alanın</p>
        <h1 class="mt-2 font-display text-4xl">Hesabım</h1>
        <p class="mt-2 text-sm text-muted">Hesap bilgilerini, siparişlerini ve tercihlerini kolayca yönet.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-[250px_1fr]">
        <aside class="surface h-fit rounded-2xl border border-soft p-4">
            <div class="mb-4 flex items-center gap-3 border-b border-soft pb-4">
                <span class="grid size-12 place-items-center rounded-full bg-sage font-semibold text-forest">AY</span>
                <div>
                    <p class="font-semibold">Merhaba, {{Auth::user()->first_name}}</p>
                    <p class="text-xs text-muted">Üyeliğin aktif</p>
                </div>
            </div>
            <nav class="flex flex-col gap-1 text-sm" aria-label="Hesap menüsü">
                <a href="{{ route('profile') }}" class="rounded-xl bg-sage px-3 py-3 font-semibold text-forest"><i
                        class="fa-solid fa-box mr-3" aria-hidden="true"></i>Siparişlerim</a>
                <a href="{{ route('profile') }}" class="rounded-xl px-3 py-3 text-muted hover:bg-[var(--page)]"><i
                        class="fa-solid fa-user mr-3" aria-hidden="true"></i>Kişisel bilgilerim</a>
                <a href="{{ route('profile') }}" class="rounded-xl px-3 py-3 text-muted hover:bg-[var(--page)]"><i
                        class="fa-solid fa-location-dot mr-3" aria-hidden="true"></i>Adreslerim</a>
                <a href="{{ route('profile') }}" class="rounded-xl px-3 py-3 text-muted hover:bg-[var(--page)]"><i
                        class="fa-solid fa-credit-card mr-3" aria-hidden="true"></i>Ödeme yöntemlerim</a>
                <a href="{{ route('favorites') }}" class="rounded-xl px-3 py-3 text-muted hover:bg-[var(--page)]"><i
                        class="fa-regular fa-heart mr-3" aria-hidden="true"></i>Favorilerim</a>
                <a href="{{ route('logout') }}" class="rounded-xl px-3 py-3 text-muted hover:bg-[var(--page)]"><i
                        class="fa-regular fa-heart mr-3" aria-hidden="true"></i>LogOut</a>

            </nav>
        </aside>

        <section>
            <div class="grid gap-4 sm:grid-cols-3">
                @foreach ([
                    ['Siparişlerim', 'Son siparişlerini görüntüle', 'fa-box'],
                    ['Adreslerim', 'Teslimat adreslerini yönet', 'fa-location-dot'],
                    ['Kişisel bilgiler', 'Hesap bilgilerini güncelle', 'fa-user-pen'],
                ] as [$title, $description, $icon])
                    <a href="{{ route('profile') }}"
                       class="surface rounded-2xl border border-soft p-5 transition hover:-translate-y-1 hover:border-forest/30">
                        <i class="fa-solid {{ $icon }} text-xl text-forest" aria-hidden="true"></i>
                        <h2 class="mt-4 font-semibold">{{ $title }}</h2>
                        <p class="mt-1 text-xs text-muted">{{ $description }}</p>
                        <span class="mt-4 block text-xs font-semibold text-forest">Görüntüle <i
                                class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i></span>
                    </a>
                @endforeach
            </div>
            <div class="surface mt-5 rounded-2xl border border-soft p-5">
                <h2 class="font-display text-xl">Son siparişin</h2>
                <div
                    class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-[var(--page)] p-4 text-sm">
                    <div>
                        <p class="font-semibold">#NX-2026-01482</p>
                        <p class="mt-1 text-xs text-muted">Kablosuz Bluetooth Kulaklık · 2.499 TL</p>
                    </div>
                    <span class="rounded-full bg-sage px-3 py-1 text-xs font-semibold text-forest">Teslim edildi</span>
                </div>
            </div>
        </section>
    </div>
@endsection
