@props(['product', 'isFavorited' => false])

@php($coverUrl = $product->getFirstMediaUrl('cover'))

<article {{ $attributes->class('group bg-surface rounded-2xl border border-line p-3 sm:p-4') }}>
    <div class="relative">
        <a href="{{ route('product.show', $product) }}" class="block aspect-4/5 overflow-hidden rounded-xl bg-sage/60">
            @if ($coverUrl)
                <img class="size-full object-cover transition duration-500 group-hover:scale-[1.045]" src="{{ $coverUrl }}" alt="{{ $product->name }}" loading="lazy">
            @else
                <span class="grid size-full place-items-center text-3xl text-forest/40">
                    <i class="fa-regular fa-image" aria-hidden="true"></i>
                    <span class="sr-only">@lang('No image')</span>
                </span>
            @endif
        </a>

        @if ($isFavorited)
            <form method="POST" action="{{ route('favorites.destroy', $product) }}" class="absolute right-3 top-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="grid size-9 cursor-pointer place-items-center rounded-full bg-cream text-clay transition hover:scale-110" aria-label="{{ trans('Remove from favorites') }}">
                    <i class="fa-solid fa-heart" aria-hidden="true"></i>
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('favorites.store', $product) }}" class="absolute right-3 top-3">
                @csrf
                <button type="submit" class="grid size-9 cursor-pointer place-items-center rounded-full bg-cream text-forest transition hover:scale-110 hover:text-clay" aria-label="{{ trans('Add to favorites') }}">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                </button>
            </form>
        @endif
    </div>
    <a href="{{ route('product.show', $product) }}" class="mt-4 block min-h-10 text-sm font-semibold leading-5 hover:text-forest">{{ $product->name }}</a>
    @if (($product->reviews_count ?? 0) > 0)
        <p class="mt-1 text-xs text-muted">
            <i class="fa-solid fa-star text-clay" aria-hidden="true"></i>
            <span class="sr-only">@lang('Rating')</span>
            {{ number_format((float) $product->reviews_avg_rating, 1, ',', '.') }} ({{ $product->reviews_count }})
        </p>
    @endif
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
