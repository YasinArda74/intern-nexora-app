<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductFilterRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->with('media')
            ->latest()
            ->limit(8)
            ->get();

        $rootCategories = Category::query()
            ->whereDoesntHave('parents')
            ->orderBy('name')
            ->get();

        return view('home', [
            'products' => $products,
            'rootCategories' => $rootCategories,
            'favoriteProductIds' => $this->favoriteProductIds(),
        ]);
    }

    public function category(ProductFilterRequest $request, Category $category): View
    {
        $categoryIds = $category->descendantAndSelfIds();

        $products = $this->filteredProducts($request)
            ->whereHas('categories', fn ($query) => $query->whereIn('categories.id', $categoryIds))
            ->paginate(24)
            ->withQueryString();

        return view('category', [
            'category' => $category,
            'products' => $products,
            'favoriteProductIds' => $this->favoriteProductIds(),
            ...$this->filterOptions(),
        ]);
    }

    public function product(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['brand', 'categories', 'media', 'reviews' => fn ($query) => $query->with('user')->latest()]);

        $isFavorited = Auth::check()
            && Auth::user()->favorites()->where('products.id', $product->id)->exists();

        return view('product', [
            'product' => $product,
            'isFavorited' => $isFavorited,
            'canReview' => Auth::check() && Auth::user()->canReview($product),
            'ownReview' => Auth::check() ? $product->reviews->firstWhere('user_id', Auth::id()) : null,
        ]);
    }

    public function search(ProductFilterRequest $request): View
    {
        $searchTerm = trim((string) $request->validated('q', ''));
        $products = null;

        if ($searchTerm !== '') {
            $products = $this->filteredProducts($request)
                ->where(function ($query) use ($searchTerm) {
                    $query->whereLike('name', "%{$searchTerm}%")
                        ->orWhereLike('description', "%{$searchTerm}%");
                })
                ->paginate(24)
                ->withQueryString();
        }

        return view('search', [
            'searchTerm' => $searchTerm,
            'products' => $products,
            'favoriteProductIds' => $this->favoriteProductIds(),
            ...$this->filterOptions(),
        ]);
    }

    /**
     * Active products with the brand, tag, price filters and the sort order from the query string applied.
     *
     * @return Builder<Product>
     */
    private function filteredProducts(ProductFilterRequest $request): Builder
    {
        $brandIds = $request->validated('brands', []);
        $tagIds = $request->validated('tags', []);
        $minPrice = $request->validated('min_price');
        $maxPrice = $request->validated('max_price');

        $query = Product::query()
            ->where('is_active', true)
            ->with('media')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($brandIds !== [], fn ($query) => $query->whereIn('brand_id', $brandIds))
            ->when($tagIds !== [], fn ($query) => $query->whereHas('tags', fn ($tagQuery) => $tagQuery->whereIn('tags.id', $tagIds)))
            ->when($minPrice !== null, fn ($query) => $query->where('price', '>=', $minPrice))
            ->when($maxPrice !== null, fn ($query) => $query->where('price', '<=', $maxPrice));

        return match ($request->validated('sort')) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'top_rated' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            default => $query->latest(),
        };
    }

    /**
     * @return array{filterBrands: \Illuminate\Database\Eloquent\Collection<int, Brand>, filterTags: \Illuminate\Database\Eloquent\Collection<int, Tag>}
     */
    private function filterOptions(): array
    {
        return [
            'filterBrands' => Brand::query()->where('is_active', true)->orderBy('name')->get(),
            'filterTags' => Tag::query()->whereHas('products')->orderBy('id')->get(),
        ];
    }

    /**
     * Product ids the logged-in user has favorited, fetched with a single query.
     *
     * @return Collection<int, int>
     */
    private function favoriteProductIds(): Collection
    {
        if (! Auth::check()) {
            return collect();
        }

        return Auth::user()->favorites()->pluck('products.id');
    }
}
