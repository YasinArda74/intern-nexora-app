<?php

namespace App\Http\Controllers;

use App\Enums\SellerStatusEnum;
use App\Http\Requests\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Tag;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class SellerProductController extends Controller implements HasMiddleware
{
    /**
     * Only users with at least one approved store (as owner or staff) can reach this panel. Everyone else goes back to the application page.
     *
     * @return list<Closure>
     */
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next): Response {
                $ownedSeller = $request->user()->ownedSeller();
                $seller = $ownedSeller ?? $request->user()->sellers()->first();

                if ($seller === null) {
                    return redirect()
                        ->route('seller-application.create')
                        ->with('warning', trans('You need an approved store to manage products.'));
                }

                if (! $request->user()->sellers()->where('status', SellerStatusEnum::APPROVED->value)->exists()) {
                    return redirect()
                        ->route($ownedSeller ? 'seller-application.create' : 'profile')
                        ->with('warning', trans('Your store is :status. You can manage products once it is approved.', [
                            'status' => $seller->status->label(),
                        ]));
                }

                return $next($request);
            },
        ];
    }

    public function index(): View
    {
        $stores = $this->approvedStores();

        return view('modules.products.index', [
            'stores' => $stores,
            'isOwner' => Auth::user()->ownedSeller() !== null,
            'products' => Product::query()
                ->whereIn('seller_id', $stores->pluck('id'))
                ->with(['media', 'seller'])
                ->orderBy('seller_id')
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        $stores = $this->approvedStores();

        $categories = Category::query()->orderBy('name')->get();

        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        $tags = Tag::query()->get();

        return view('modules.products.form', compact('stores', 'categories', 'brands', 'tags'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        try {
            $inputs = $request->validated();

            DB::transaction(function () use ($inputs): void {
                $product = Product::query()->create($inputs);

                $product->categories()->sync($inputs['categories']);
                $product->tags()->sync($inputs['tags'] ?? []);

                $product->addMedia($inputs['cover'])->toMediaCollection('cover');
                foreach ($inputs['gallery'] ?? [] as $image) {
                    $product->addMedia($image)->toMediaCollection('gallery');
                }
            });
        } catch (Throwable $exception) {
            Log::critical('Seller Product Create Error: '.$exception->getMessage());

            return redirect()
                ->back()
                ->with('warning', trans('Product could not be created!'));
        }

        return redirect()
            ->route('my-store.products.index')
            ->with('status', trans('Product has been created!'));
    }

    public function edit(Product $product): View|RedirectResponse
    {
        $stores = $this->approvedStores();

        if (! $stores->contains('id', $product->seller_id)) {
            return $this->redirectForeignProduct();
        }

        $product->load(['categories', 'tags']);

        $categories = Category::query()->orderBy('name')->get();

        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        $tags = Tag::query()->get();

        return view('modules.products.form', compact('stores', 'categories', 'brands', 'tags', 'product'));
    }

    public function update(Product $product, ProductRequest $request): RedirectResponse
    {
        if (! $this->approvedStores()->contains('id', $product->seller_id)) {
            return $this->redirectForeignProduct();
        }

        try {
            $inputs = $request->validated();

            DB::transaction(function () use ($inputs, $product): void {
                $product->update($inputs);

                $product->categories()->sync($inputs['categories']);
                $product->tags()->sync($inputs['tags'] ?? []);

                if (isset($inputs['cover'])) {
                    $product->addMedia($inputs['cover'])->toMediaCollection('cover');
                }

                foreach ($inputs['gallery'] ?? [] as $image) {
                    $product->addMedia($image)->toMediaCollection('gallery');
                }
            });
        } catch (Throwable $exception) {
            Log::critical('Seller Product Update Error: '.$exception->getMessage());

            return redirect()
                ->back()
                ->with('warning', trans('Product could not be updated!'));
        }

        return redirect()
            ->route('my-store.products.index')
            ->with('status', trans('Product has been updated!'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (! $this->approvedStores()->contains('id', $product->seller_id)) {
            return $this->redirectForeignProduct();
        }

        $product->delete();

        return redirect()
            ->route('my-store.products.index')
            ->with('status', trans('Product has been deleted!'));
    }

    public function destroyMedia(Product $product, Media $media): RedirectResponse
    {
        if (! $this->approvedStores()->contains('id', $product->seller_id)) {
            return $this->redirectForeignProduct();
        }

        $belongsToGallery = $media->model_type === $product->getMorphClass()
            && $media->model_id === $product->id
            && $media->collection_name === 'gallery';

        if (! $belongsToGallery) {
            return redirect()
                ->route('my-store.products.edit', $product)
                ->with('warning', trans('Image could not be found!'));
        }

        $media->delete();

        return redirect()
            ->route('my-store.products.edit', $product)
            ->with('status', trans('Image has been deleted!'));
    }

    /**
     * Approved stores the signed-in user works at as owner or staff. The middleware guarantees at least one.
     *
     * @return Collection<int, Seller>
     */
    private function approvedStores(): Collection
    {
        return Auth::user()->sellers()->where('status', SellerStatusEnum::APPROVED->value)->get();
    }

    private function redirectForeignProduct(): RedirectResponse
    {
        return redirect()
            ->route('my-store.products.index')
            ->with('warning', trans('This product does not belong to your store.'));
    }
}
