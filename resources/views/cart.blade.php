@extends('layouts.app')

@section('title', trans('My Cart'))

@section('content')
    <div class="mb-7">
        <x-eyebrow class="text-clay">@lang('Your shopping bag')</x-eyebrow>
        <h1 class="mt-2 font-display text-4xl">@lang('My Cart')</h1>
        <p class="mt-2 text-sm text-muted">@lang('Review the items in your cart and complete your purchase.')</p>
    </div>
    @php
    $image = 'Gemini_Generated_Image_yimu00yimu00yimu.jfif'
 @endphp
    <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <section class="flex flex-col gap-4" aria-label="@lang('Items in your cart')">
            @foreach ([
                [trans('Wireless Bluetooth Headphones'), '2.499 TL', trans('Wireless headphones')],
                [trans('Smart Watch 44 mm'), '1.899 TL', trans('Smart watch')],
            ] as [$name, $price, $alt])
                <article class="bg-surface flex flex-wrap items-center gap-4 rounded-2xl border border-line p-4 sm:p-5">
                    <img src="{{asset('image/'.$image) }}" alt="{{ $alt }}" class="size-20 rounded-xl object-cover sm:size-24">
                    <div class="min-w-36 flex-1">
                        <h2 class="font-semibold">{{ $name }}</h2>
                        <p class="mt-1 text-xs text-forest">@lang('Ships tomorrow')</p>
                        <button type="button" class="mt-3 text-xs text-muted hover:text-clay"><i class="fa-regular fa-trash-can mr-1" aria-hidden="true"></i>@lang('Remove from cart')</button>
                    </div>
                    <div class="flex items-center gap-3 rounded-full border border-line px-3 py-2 text-sm">
                        <button type="button" aria-label="@lang('Decrease quantity')">−</button>
                        <span>1</span>
                        <button type="button" aria-label="@lang('Increase quantity')">+</button>
                    </div>
                    <strong class="w-24 text-right">{{ $price }}</strong>
                </article>
            @endforeach
        </section>

        <aside class="bg-surface h-fit rounded-2xl border border-line p-5 sm:p-6">
            <h2 class="font-display text-xl">@lang('Order summary')</h2>
            <div class="mt-5 flex justify-between text-sm text-muted"><span>@lang('Subtotal')</span><span>4.398 TL</span></div>
            <div class="mt-3 flex justify-between text-sm text-forest"><span>@lang('Shipping')</span><span>@lang('Free')</span></div>
            <div class="my-5 border-t border-line"></div>
            <div class="flex justify-between text-lg font-bold"><span>@lang('Total')</span><span>4.398 TL</span></div>
            <x-button :href="route('profile')" size="lg" class="mt-5 w-full">@lang('Complete purchase')</x-button>
            <p class="mt-3 text-center text-xs text-muted"><i class="fa-solid fa-lock mr-1" aria-hidden="true"></i>@lang('Secure payment')</p>
        </aside>
    </div>
@endsection
