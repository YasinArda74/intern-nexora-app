<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Save the customer's review. A second submit updates the same review instead of adding another one.
     */
    public function store(ReviewRequest $request, Product $product): RedirectResponse
    {
        if (! Auth::user()->canReview($product)) {
            return redirect()
                ->route('product.show', $product)
                ->with('warning', trans('You can review a product after it is delivered to you.'));
        }

        Review::query()->updateOrCreate(
            ['product_id' => $product->id, 'user_id' => Auth::id()],
            $request->validated(),
        );

        return redirect()
            ->to(route('product.show', $product).'#reviews')
            ->with('status', trans('Thank you! Your review has been saved.'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        $product = $review->product;

        $review->delete();

        return redirect()
            ->to(route('product.show', $product).'#reviews')
            ->with('status', trans('The review has been deleted.'));
    }
}
