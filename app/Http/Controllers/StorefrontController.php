<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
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

    public function category(Category $category): View
    {
        $categoryIds = $category->descendantAndSelfIds();

        $products = Product::query()
            ->where('is_active', true)
            ->whereHas('categories', fn ($query) => $query->whereIn('categories.id', $categoryIds))
            ->with('media')
            ->latest()
            ->paginate(24);

        return view('category', [
            'category' => $category,
            'products' => $products,
            'favoriteProductIds' => $this->favoriteProductIds(),
        ]);
    }

    public function product(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['brand', 'categories', 'media']);

        $isFavorited = Auth::check()
            && Auth::user()->favorites()->where('products.id', $product->id)->exists();

        return view('product', [
            'product' => $product,
            'isFavorited' => $isFavorited,
        ]);
    }

    public function search(Request $request): View
    {
        $searchTerm = trim((string) $request->query('q', ''));
        $products = null;
        if ($searchTerm !== '') {
            $products = Product::query()
                ->where('is_active', true)
                ->where(function ($query) use ($searchTerm) {
                    $query->whereLike('name', "%{$searchTerm}%")
                        ->orWhereLike('description', "%{$searchTerm}%");
                })
                ->with('media')
                ->latest()
                ->paginate(24)
                ->withQueryString();
        }

        return view('search', [
            'searchTerm' => $searchTerm,
            'products' => $products,
            'favoriteProductIds' => $this->favoriteProductIds(),
        ]);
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
