@props(['product'])

@php($coverUrl = $product->getFirstMediaUrl('cover'))

<article {{ $attributes->class('group bg-surface rounded-2xl border border-line p-3 sm:p-4') }}>
    <a href="{{ route('product.show', $product) }}" class="relative block aspect-4/5 overflow-hidden rounded-xl bg-sage/60">
        @if ($coverUrl)
            <img class="size-full object-cover transition duration-500 group-hover:scale-[1.045]" src="{{ $coverUrl }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <span class="grid size-full place-items-center text-3xl text-forest/40">
                <i class="fa-regular fa-image" aria-hidden="true"></i>
                <span class="sr-only">@lang('No image')</span>
            </span>
        @endif
    </a>
    <a href="{{ route('product.show', $product) }}" class="mt-4 block min-h-10 text-sm font-semibold leading-5 hover:text-forest">{{ $product->name }}</a>
    <div class="mt-3 flex items-center justify-between gap-2">
        <strong class="text-lg">{{ number_format((float) $product->price, 2, ',', '.') }} TL</strong>
        @if ($product->stock > 0)
            <form method="POST" action="{{ route('cart.store', $product) }}">
                @csrf
                <button type="submit" class="grid size-10 place-items-center rounded-full bg-sage text-forest transition hover:bg-forest hover:text-white" aria-label="{{ trans('Add :product to cart', ['product' => $product->name]) }}">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i>
                </button>
            </form>
        @endif
    </div>
</article>
