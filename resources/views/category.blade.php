@extends('layouts.app')

@section('title', 'Elektronik')

@section('content')
    <nav class="mb-6 text-xs text-muted" aria-label="İçerik yolu">
        <a href="{{ route('home') }}" class="hover:text-forest">Ana sayfa</a>
        <span class="mx-2">/</span>
        <span>Kategoriler</span>
        <span class="mx-2">/</span>
        <span class="text-ink">Elektronik</span>
    </nav>

    <section class="rounded-3xl bg-sage px-6 py-8 sm:px-10 sm:py-10">
        <p class="eyebrow text-forest">Teknoloji dünyası</p>
        <h1 class="mt-3 font-display text-4xl">Elektronik ürünleri</h1>
        <p class="mt-3 max-w-xl text-sm leading-6 text-muted">Günlük hayatını kolaylaştıracak, uzun süre keyifle kullanacağın teknolojileri keşfet.</p>
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-[230px_1fr]">
        <aside class="surface h-fit rounded-2xl border border-soft p-5">
            <h2 class="font-semibold">Kategoriler</h2>
            <nav class="mt-4 flex flex-col gap-3 text-sm text-muted" aria-label="Elektronik alt kategorileri">
                <a href="{{ route('category') }}" class="hover:text-forest">Telefon & Aksesuar</a>
                <a href="{{ route('category') }}" class="hover:text-forest">Bilgisayar</a>
                <a href="{{ route('category') }}" class="hover:text-forest">Kulaklık</a>
                <a href="{{ route('category') }}" class="hover:text-forest">Akıllı Saat</a>
                <a href="{{ route('category') }}" class="hover:text-forest">Ev Elektroniği</a>
            </nav>
            <div class="my-5 border-t border-soft"></div>
            <h2 class="font-semibold">Fiyat aralığı</h2>
            <div class="mt-3 flex gap-2">
                <input class="form-field min-w-0 px-3 py-2 text-xs" type="number" aria-label="En düşük fiyat" placeholder="En az">
                <input class="form-field min-w-0 px-3 py-2 text-xs" type="number" aria-label="En yüksek fiyat" placeholder="En çok">
            </div>
            <button type="button" class="btn-primary mt-3 w-full py-2.5 text-xs">Filtrele</button>
        </aside>

        <section>
            <div class="surface mb-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-soft p-4">
                <p class="text-sm font-semibold">Öne çıkan ürünler <span class="font-normal text-muted">· 248 ürün</span></p>
                <label class="sr-only" for="sort-products">Ürünleri sırala</label>
                <select id="sort-products" class="form-field w-auto px-3 py-2 text-sm">
                    <option>Önerilen sıralama</option>
                    <option>En düşük fiyat</option>
                    <option>En yüksek puan</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['Kablosuz Bluetooth Kulaklık', '2.499 TL', '4.8', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', 'Kablosuz kulaklık'],
                    ['Akıllı Saat 44 mm', '1.899 TL', '4.7', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', 'Akıllı saat'],
                    ['Minimal Masa Lambası', '749 TL', '4.9', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', 'Masa lambası'],
                    ['Günlük Sırt Çantası', '1.249 TL', '4.6', 'image/Gemini_Generated_Image_yimu00yimu00yimu.jfif', 'Sırt çantası'],
                ] as [$name, $price, $rating, $image, $alt])
                    <article class="product-card surface rounded-2xl border border-soft p-3">
                        <a href="{{ route('detay') }}" class="product-image block rounded-xl">
                            <img src="{{ $image }}" alt="{{ $alt }}" loading="lazy">
                        </a>
                        <a href="{{ route('detay') }}" class="mt-3 block min-h-10 text-sm font-semibold leading-5 hover:text-forest">{{ $name }}</a>
                        <p class="mt-2 text-xs text-clay"><i class="fa-solid fa-star" aria-hidden="true"></i> {{ $rating }}</p>
                        <p class="mt-3 text-lg font-bold">{{ $price }}</p>
                        <a href="{{ route('sepet') }}" class="btn-outline mt-3 w-full py-2 text-xs">Sepete ekle</a>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection
