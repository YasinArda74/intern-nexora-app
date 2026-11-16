@extends('layouts.app')

@section('title', 'Güzel seçimler burada')

@section('content')
    <section class="relative isolate overflow-hidden rounded-[2rem] bg-forest px-6 py-12 text-white sm:px-12 sm:py-16">
        <div class="absolute -right-20 -top-24 -z-10 size-80 rounded-full border border-white/10 sm:size-[30rem]"></div>
        <div class="absolute -right-8 top-10 -z-10 hidden size-64 items-center justify-center rounded-full bg-white/5 text-8xl text-sage/80 md:flex">
            <i class="fa-solid fa-headphones-simple" aria-hidden="true"></i>
        </div>
        <div class="max-w-xl">
            <span class="eyebrow text-sage">Nexora seçkisi</span>
            <h1 class="mt-5 font-display text-4xl leading-tight sm:text-6xl">Her güne iyi gelen <span class="text-sage">küçük keşifler.</span></h1>
            <p class="mt-5 max-w-md text-sm leading-7 text-white/75 sm:text-base">
                Yaşamına eşlik edecek özenle seçilmiş ürünleri keşfet. Aradığın güzellik, düşündüğünden yakın.
            </p>
            <a href="{{ route('category') }}" class="btn-primary mt-7 bg-sage text-forest hover:bg-white">
                Seçkiyi keşfet <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </section>

    <section class="mt-12 sm:mt-16">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <p class="eyebrow text-clay">Bir göz at</p>
                <h2 class="mt-2 font-display text-3xl">Bugün ne arıyorsun?</h2>
            </div>
            <a href="{{ route('category') }}" class="hidden text-sm font-semibold text-forest sm:inline-flex sm:items-center sm:gap-2">
                Tüm kategoriler <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7">
            @foreach ([
                ['Elektronik', 'fa-mobile-screen-button'],
                ['Moda', 'fa-shirt'],
                ['Ev & Yaşam', 'fa-house'],
                ['Kitap', 'fa-book-open'],
                ['Süpermarket', 'fa-basket-shopping'],
                ['Kozmetik', 'fa-heart-pulse'],
                ['Anne & Çocuk', 'fa-child'],
            ] as [$category, $icon])
                <a href="{{ route('category') }}" class="surface group rounded-2xl border border-soft p-4 text-center transition hover:-translate-y-1 hover:border-forest/30 sm:p-5">
                    <span class="mx-auto grid size-12 place-items-center rounded-full bg-sage text-forest transition group-hover:bg-forest group-hover:text-white">
                        <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                    </span>
                    <span class="mt-3 block text-xs font-semibold sm:text-sm">{{ $category }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-12 sm:mt-16">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <p class="eyebrow text-clay">Editörün seçtikleri</p>
                <h2 class="mt-2 font-display text-3xl">Sevilen ürünler</h2>
            </div>
            <a href="{{ route('category') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-forest">
                Hepsini gör <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Kablosuz Bluetooth Kulaklık', '2.499 TL', '4.8', '1505740420928-5e560c06d30e', 'Kablosuz kulaklık'],
                ['Akıllı Saat 44 mm', '1.899 TL', '4.7', '1523275335684-37898b6baf30', 'Akıllı saat'],
                ['Minimal Masa Lambası', '749 TL', '4.9', '1507473885765-e6ed057f782c', 'Masa lambası'],
                ['Günlük Sırt Çantası', '1.249 TL', '4.6', '1553062407-98eeb64c6a62', 'Sırt çantası'],
            ] as [$name, $price, $rating, $image, $alt])
                <article class="product-card surface rounded-2xl border border-soft p-3 sm:p-4">
                    <a href="{{ route('detay') }}" class="product-image relative block rounded-xl">
                        <img src="https://images.unsplash.com/photo-{{ $image }}?auto=format&fit=crop&w=600&q=80" alt="{{ $alt }}" loading="lazy">
                        <span class="absolute left-3 top-3 rounded-full bg-cream px-3 py-1 text-[10px] font-bold text-forest">Nexora seçimi</span>
                    </a>
                    <a href="{{ route('detay') }}" class="mt-4 block min-h-10 text-sm font-semibold leading-5 hover:text-forest">{{ $name }}</a>
                    <p class="mt-2 text-xs text-clay"><i class="fa-solid fa-star" aria-hidden="true"></i> {{ $rating }} <span class="text-muted">· müşteri favorisi</span></p>
                    <div class="mt-3 flex items-center justify-between gap-2">
                        <strong class="text-lg">{{ $price }}</strong>
                        <a href="{{ route('sepet') }}" class="grid size-10 place-items-center rounded-full bg-sage text-forest transition hover:bg-forest hover:text-white" aria-label="{{ $name }} ürününü sepete ekle">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mt-12 flex flex-col gap-5 rounded-3xl bg-sage p-6 sm:mt-16 sm:flex-row sm:items-center sm:justify-between sm:p-9">
        <div>
            <p class="eyebrow text-forest">İçinden güzel şeyler çıkar</p>
            <h2 class="mt-2 font-display text-2xl">Yeni keşiflerden haberdar ol.</h2>
            <p class="mt-2 text-sm text-muted">Nexora'nın seçtikleri, ara sıra gelen kutunda.</p>
        </div>
        <a href="{{ route('category') }}" class="btn-outline w-fit border-forest text-forest hover:bg-white">Keşfetmeye başla</a>
    </section>
@endsection
