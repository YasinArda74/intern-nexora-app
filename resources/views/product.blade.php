@extends('layouts.app')

@section('title', $product->name)

@section('content')
    @php
        $coverUrl = $product->getFirstMediaUrl('cover');
        $galleryImages = $product->getMedia('gallery');
        $formattedPrice = number_format((float) $product->price, 2, ',', '.').' TL';
    @endphp

    <nav class="mb-6 text-xs text-muted" aria-label="@lang('Breadcrumb')">
        <a href="{{ route('home') }}" class="hover:text-forest">@lang('Home')</a>
        @if ($product->categories->isNotEmpty())
            <span class="mx-2">/</span>
            <a href="{{ route('category.show', $product->categories->first()) }}" class="hover:text-forest">{{ $product->categories->first()->name }}</a>
        @endif
        <span class="mx-2">/</span>
        <span class="text-ink">{{ $product->name }}</span>
    </nav>

    <div class="grid gap-5 lg:grid-cols-[1.05fr_1fr_280px]">
        <div class="bg-surface rounded-3xl border border-line p-4 sm:p-6">
            <div class="aspect-4/5 overflow-hidden rounded-2xl bg-sage/60">
                @if ($coverUrl)
                    <img class="size-full object-cover" src="{{ $coverUrl }}" alt="{{ $product->name }}">
                @else
                    <span class="grid size-full place-items-center text-5xl text-forest/40">
                        <i class="fa-regular fa-image" aria-hidden="true"></i>
                        <span class="sr-only">@lang('No image')</span>
                    </span>
                @endif
            </div>

            @if ($galleryImages->isNotEmpty())
                <div class="mt-4 grid grid-cols-4 gap-3">
                    @foreach ($galleryImages as $image)
                        <a href="{{ $image->getUrl() }}" target="_blank" rel="noopener" class="block aspect-square overflow-hidden rounded-xl bg-sage/60">
                            <img class="size-full object-cover" src="{{ $image->getUrl('thumb') }}" alt="{{ $product->name }}" loading="lazy">
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <section class="bg-surface rounded-3xl border border-line p-6 sm:p-8">
            @if ($product->brand)
                <x-eyebrow class="text-clay">{{ $product->brand->name }}</x-eyebrow>
            @endif
            <h1 class="mt-3 font-display text-3xl leading-tight">{{ $product->name }}</h1>

            <div class="my-6 border-y border-line py-5">
                <p class="text-3xl font-bold">{{ $formattedPrice }}</p>
                @if ($product->stock > 0)
                    <p class="mt-2 text-xs font-semibold text-forest">@lang(':count in stock', ['count' => $product->stock])</p>
                @else
                    <p class="mt-2 text-xs font-semibold text-clay">@lang('Out of stock')</p>
                @endif
            </div>

            @if ($product->categories->isNotEmpty())
                <h2 class="font-semibold">@lang('Categories')</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($product->categories as $productCategory)
                        <a href="{{ route('category.show', $productCategory) }}" class="rounded-full bg-sage px-3 py-1 text-xs font-semibold text-forest hover:bg-forest hover:text-white">{{ $productCategory->name }}</a>
                    @endforeach
                </div>
            @endif
        </section>

        <aside class="bg-surface h-fit rounded-3xl border border-line p-5">
            <p class="text-2xl font-bold">{{ $formattedPrice }}</p>
            <x-button :href="route('sepet')" size="lg" class="mt-4 w-full">@lang('Add to cart')</x-button>

            @if ($isFavorited)
                <form method="POST" action="{{ route('favorites.destroy', $product) }}" class="mt-3">
                    @csrf
                    @method('DELETE')
                    <x-button type="submit" variant="secondary" size="lg" class="w-full">
                        <i class="fa-solid fa-heart text-clay" aria-hidden="true"></i>
                        @lang('Remove from favorites')
                    </x-button>
                </form>
            @else
                <form method="POST" action="{{ route('favorites.store', $product) }}" class="mt-3">
                    @csrf
                    <x-button type="submit" variant="secondary" size="lg" class="w-full">
                        <i class="fa-regular fa-heart" aria-hidden="true"></i>
                        @lang('Add to favorites')
                    </x-button>
                </form>
            @endif
            <p class="mt-4 text-center text-xs text-muted"><i class="fa-solid fa-lock mr-1" aria-hidden="true"></i>@lang('Secure shopping')</p>
        </aside>
    </div>

    @if ($product->description)
        <section class="bg-surface mt-6 rounded-3xl border border-line p-6 sm:p-8">
            <h2 class="font-display text-2xl">@lang('Product description')</h2>
            <p class="mt-3 max-w-3xl whitespace-pre-line text-sm leading-7 text-muted">{{ $product->description }}</p>
        </section>
    @endif

    @php
        $reviewCount = $product->reviews->count();
        $averageRating = $reviewCount > 0 ? round($product->reviews->avg('rating'), 1) : null;
    @endphp

    <section id="reviews" class="bg-surface mt-6 rounded-3xl border border-line p-6 sm:p-8" aria-labelledby="reviews-title">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h2 id="reviews-title" class="font-display text-2xl">@lang('Reviews')</h2>
            @if ($averageRating !== null)
                <p class="text-sm">
                    <i class="fa-solid fa-star text-clay" aria-hidden="true"></i>
                    <strong>{{ number_format($averageRating, 1, ',', '.') }}</strong>
                    <span class="text-muted">/ 5 · @lang(':count reviews', ['count' => $reviewCount])</span>
                </p>
            @endif
        </div>

        @if ($canReview)
            <form method="POST" action="{{ route('reviews.store', $product) }}" class="mt-5 flex max-w-xl flex-col gap-3 rounded-2xl bg-page p-4">
                @csrf
                <fieldset>
                    <legend class="text-sm font-semibold">{{ $ownReview ? trans('Update your review') : trans('Rate this product') }}</legend>
                    <div class="mt-2 flex gap-2">
                        @foreach (range(\App\Models\Review::MIN_RATING, \App\Models\Review::MAX_RATING) as $rating)
                            <label class="cursor-pointer">
                                <input type="radio" name="rating" value="{{ $rating }}" class="peer sr-only" required @checked((int) old('rating', $ownReview?->rating) === $rating)>
                                <span class="grid size-9 place-items-center rounded-full border border-line text-sm font-semibold text-muted transition peer-checked:border-clay peer-checked:bg-clay peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-clay">{{ $rating }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-form.error name="rating" />
                </fieldset>
                <label for="review-comment" class="text-sm font-semibold">@lang('Your comment')</label>
                <x-form.textarea id="review-comment" name="comment" class="min-h-24" maxlength="1000" required>{{ old('comment', $ownReview?->comment) }}</x-form.textarea>
                <x-form.error name="comment" />
                <x-button type="submit" class="self-start">@lang('Save review')</x-button>
            </form>
        @elseif (Auth::check())
            <p class="mt-4 text-xs text-muted">@lang('You can review this product after it is delivered to you.')</p>
        @endif

        <ul class="mt-6 flex flex-col divide-y divide-line">
            @forelse ($product->reviews as $review)
                <li class="py-4 first:pt-0">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-semibold text-clay" aria-label="@lang(':rating out of 5', ['rating' => $review->rating])">
                            @for ($star = 1; $star <= \App\Models\Review::MAX_RATING; $star++)
                                <i class="{{ $star <= $review->rating ? 'fa-solid' : 'fa-regular' }} fa-star" aria-hidden="true"></i>
                            @endfor
                        </span>
                        <strong>{{ $review->user->first_name }} {{ mb_substr($review->user->last_name, 0, 1) }}.</strong>
                        <span class="text-muted">· {{ $review->created_at->translatedFormat('d M Y') }}</span>
                        @role('admin')
                            <form
                                method="POST"
                                action="{{ route('management.reviews.destroy', $review) }}"
                                class="ml-auto"
                                data-confirm="@lang('Are you sure you want to delete this review?')"
                                data-confirm-title="@lang('Delete review')"
                                data-confirm-accept="@lang('Delete')"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-muted hover:text-danger" aria-label="@lang('Delete review')">
                                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                </button>
                            </form>
                        @endrole
                    </div>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-muted">{{ $review->comment }}</p>
                </li>
            @empty
                <li><x-empty-state>@lang('No reviews yet.')</x-empty-state></li>
            @endforelse
        </ul>
    </section>
@endsection
