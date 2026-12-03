<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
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
        ]);
    }

    public function product(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['brand', 'categories', 'media']);

        return view('product', [
            'product' => $product,
        ]);
    }
}
