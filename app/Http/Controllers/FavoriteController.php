<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(): View
    {
        $products = Auth::user()->favorites()
            ->where('is_active', true)
            ->with('media')
            ->latest('favorite_product.created_at')
            ->paginate(24);

        return view('favorites', [
            'products' => $products,
        ]);
    }

    public function store(Product $product): RedirectResponse
    {
        if (! $product->is_active) {
            return redirect()
                ->back()
                ->with('warning', trans('This product is not available.'));
        }

        Auth::user()->favorites()->syncWithoutDetaching([$product->id]);

        return redirect()
            ->back()
            ->with('status', trans('Product has been added to favorites!'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        Auth::user()->favorites()->detach($product->id);

        return redirect()
            ->back()
            ->with('status', trans('Product has been removed from favorites!'));
    }
}
