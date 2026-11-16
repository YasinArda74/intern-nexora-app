@extends('layouts.app')

@section('title', 'Sepetim')

@section('content')
    <div class="mb-7">
        <p class="eyebrow text-clay">Alışveriş çantan</p>
        <h1 class="mt-2 font-display text-4xl">Sepetim</h1>
        <p class="mt-2 text-sm text-muted">Sepetindeki ürünleri kontrol et ve alışverişini tamamla.</p>
    </div>
    @php
    $image = 'Gemini_Generated_Image_yimu00yimu00yimu.jfif'
 @endphp
    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <section class="flex flex-col gap-4" aria-label="Sepetindeki ürünler">
            @foreach ([
                ['Kablosuz Bluetooth Kulaklık', '2.499 TL',  'Kablosuz kulaklık'],
                ['Akıllı Saat 44 mm', '1.899 TL', 'Akıllı saat'],
            ] as [$name, $price, $alt])
                <article class="surface flex flex-wrap items-center gap-4 rounded-2xl border border-soft p-4 sm:p-5">
                    <img src="{{asset('image/'.$image) }}" alt="{{ $alt }}" class="size-20 rounded-xl object-cover sm:size-24">
                    <div class="min-w-36 flex-1">
                        <h2 class="font-semibold">{{ $name }}</h2>
                        <p class="mt-1 text-xs text-forest">Yarın kargoda</p>
                        <button type="button" class="mt-3 text-xs text-muted hover:text-clay"><i class="fa-regular fa-trash-can mr-1" aria-hidden="true"></i>Sepetten çıkar</button>
                    </div>
                    <div class="flex items-center gap-3 rounded-full border border-soft px-3 py-2 text-sm">
                        <button type="button" aria-label="Adedi azalt">−</button>
                        <span>1</span>
                        <button type="button" aria-label="Adedi artır">+</button>
                    </div>
                    <strong class="w-24 text-right">{{ $price }}</strong>
                </article>
            @endforeach
        </section>

        <aside class="surface h-fit rounded-2xl border border-soft p-5 sm:p-6">
            <h2 class="font-display text-xl">Sipariş özeti</h2>
            <div class="mt-5 flex justify-between text-sm text-muted"><span>Ürünler toplamı</span><span>4.398 TL</span></div>
            <div class="mt-3 flex justify-between text-sm text-forest"><span>Kargo</span><span>Ücretsiz</span></div>
            <div class="my-5 border-t border-soft"></div>
            <div class="flex justify-between text-lg font-bold"><span>Toplam</span><span>4.398 TL</span></div>
            <a href="{{ route('profile') }}" class="btn-primary mt-5 w-full">Alışverişi tamamla</a>
            <p class="mt-3 text-center text-xs text-muted"><i class="fa-solid fa-lock mr-1" aria-hidden="true"></i>Güvenli ödeme</p>
        </aside>
    </div>
@endsection
