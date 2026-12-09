@extends('layouts.app')

@section('title', trans('My Cart'))

@section('content')
    <div class="mb-7">
        <x-eyebrow class="text-clay">@lang('Your shopping bag')</x-eyebrow>
        <h1 class="mt-2 font-display text-4xl">@lang('My Cart')</h1>
        <p class="mt-2 text-sm text-muted">@lang('Review the items in your cart.')</p>
    </div>

    @error('quantity')
        <p class="mb-4 rounded-2xl border border-clay/40 bg-clay/10 p-4 text-sm text-clay">{{ $message }}</p>
    @enderror

    @if ($cartItems->isEmpty())
        <x-empty-state>@lang('Your cart is empty.')</x-empty-state>
    @else
        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            <section class="flex flex-col gap-4" aria-label="@lang('Items in your cart')">
                @foreach ($cartItems as $cartItem)
                    @php
                        $product = $cartItem->product;
                        $unavailableReason = $cartItem->unavailableReason();
                        $coverUrl = $product->getFirstMediaUrl('cover');
                    @endphp
                    <article @class(['bg-surface flex flex-wrap items-center gap-4 rounded-2xl border border-line p-4 sm:p-5', 'opacity-60' => $unavailableReason])>
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="{{ $product->name }}" class="size-20 rounded-xl object-cover sm:size-24">
                        @else
                            <span class="grid size-20 place-items-center rounded-xl bg-sage/60 text-2xl text-forest/40 sm:size-24">
                                <i class="fa-regular fa-image" aria-hidden="true"></i>
                            </span>
                        @endif

                        <div class="min-w-36 flex-1">
                            @if ($product->is_active && ! $product->trashed())
                                <a href="{{ route('product.show', $product) }}" class="font-semibold hover:text-forest">{{ $product->name }}</a>
                            @else
                                <h2 class="font-semibold">{{ $product->name }}</h2>
                            @endif

                            @if ($unavailableReason)
                                <p class="mt-1 text-xs font-semibold text-clay">{{ $unavailableReason }}</p>
                            @endif

                            <form method="POST" action="{{ route('cart.destroy', $cartItem) }}" class="mt-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-muted hover:text-clay"><i class="fa-regular fa-trash-can mr-1" aria-hidden="true"></i>@lang('Remove from cart')</button>
                            </form>
                        </div>

                        @if ($product->is_active && ! $product->trashed() && $product->stock > 0)
                            <form method="POST" action="{{ route('cart.update', $cartItem) }}" class="flex items-center gap-3 rounded-full border border-line px-3 py-2 text-sm">
                                @csrf
                                @method('PUT')
                                <button type="submit" name="quantity" value="{{ $cartItem->quantity - 1 }}" class="px-1 disabled:cursor-not-allowed disabled:opacity-30" aria-label="@lang('Decrease quantity')" @disabled($cartItem->quantity <= 1)>−</button>
                                <span aria-label="@lang('Quantity')">{{ $cartItem->quantity }}</span>
                                <button type="submit" name="quantity" value="{{ $cartItem->quantity + 1 }}" class="px-1 disabled:cursor-not-allowed disabled:opacity-30" aria-label="@lang('Increase quantity')" @disabled($cartItem->quantity >= $product->stock)>+</button>
                            </form>
                        @else
                            <span class="text-sm text-muted">× {{ $cartItem->quantity }}</span>
                        @endif

                        <strong class="w-28 text-right">
                            @if ($unavailableReason)
                                <span class="text-muted line-through">{{ number_format($cartItem->lineTotal(), 2, ',', '.') }} TL</span>
                            @else
                                {{ number_format($cartItem->lineTotal(), 2, ',', '.') }} TL
                            @endif
                        </strong>
                    </article>
                @endforeach
            </section>

            <aside class="bg-surface h-fit rounded-2xl border border-line p-5 sm:p-6">
                <h2 class="font-display text-xl">@lang('Order summary')</h2>
                <div class="my-5 border-t border-line"></div>
                <div class="flex justify-between text-lg font-bold"><span>@lang('Subtotal')</span><span data-testid="cart-subtotal">{{ number_format($subtotal, 2, ',', '.') }} TL</span></div>
                <p class="mt-3 text-xs text-muted">@lang('Prices are calculated from current product prices.')</p>

                <div class="my-5 border-t border-line"></div>

                @if ($addresses->isEmpty())
                    <p class="text-xs text-muted">@lang('Add a delivery address to place your order.')</p>
                    <x-button :href="route('addresses.create')" class="mt-3 w-full">
                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                        @lang('Add address')
                    </x-button>
                @else
                    <form method="POST" action="{{ route('orders.store') }}" class="flex flex-col gap-3">
                        @csrf
                        <x-form.field :label="__('Delivery address')" for="order-address" name="address_id">
                            <x-form.select id="order-address" name="address_id" required>
                                @foreach ($addresses as $address)
                                    <option value="{{ $address->id }}" @selected(old('address_id', $addresses->firstWhere('is_default', true)?->id) == $address->id)>
                                        {{ $address->title }} · {{ $address->district }} / {{ $address->city }}
                                    </option>
                                @endforeach
                            </x-form.select>
                        </x-form.field>
                        <x-button type="submit" class="w-full" :disabled="$subtotal <= 0">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                            @lang('Place order')
                        </x-button>
                    </form>
                @endif
            </aside>
        </div>
    @endif
@endsection
