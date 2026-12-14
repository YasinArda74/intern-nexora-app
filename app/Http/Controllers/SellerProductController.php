<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Tag;
use Closure;
use Illuminate\Contracts\View\View;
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
     * Only the owner of an approved store can reach this panel. Everyone else goes back to the application page.
     *
     * @return list<Closure>
     */
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next): Response {
                $seller = $request->user()->ownedSeller();

                if ($seller === null) {
                    return redirect()
                        ->route('seller-application.create')
                        ->with('warning', trans('You need an approved store to manage products.'));
                }

                if (! $seller->isApproved()) {
                    return redirect()
                        ->route('seller-application.create')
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
        $store = $this->currentStore();

        return view('modules.products.index', [
            'store' => $store,
            'products' => $store->products()->with('media')->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        $store = $this->currentStore();

        $categories = Category::query()->orderBy('name')->get();

        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        $tags = Tag::query()->get();

        return view('modules.products.form', compact('store', 'categories', 'brands', 'tags'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        try {
            // seller_id formdan alınmaz, her zaman oturumdaki kullanıcının mağazası yazılır
            $inputs = [...$request->validated(), 'seller_id' => $this->currentStore()->id];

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
        $store = $this->currentStore();

        if ($product->seller_id !== $store->id) {
            return $this->redirectForeignProduct();
        }

        $product->load(['categories', 'tags']);

        $categories = Category::query()->orderBy('name')->get();

        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        $tags = Tag::query()->get();

        return view('modules.products.form', compact('store', 'categories', 'brands', 'tags', 'product'));
    }

    public function update(Product $product, ProductRequest $request): RedirectResponse
    {
        $store = $this->currentStore();

        if ($product->seller_id !== $store->id) {
            return $this->redirectForeignProduct();
        }

        try {
            $inputs = [...$request->validated(), 'seller_id' => $store->id];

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
        if ($product->seller_id !== $this->currentStore()->id) {
            return $this->redirectForeignProduct();
        }

        $product->delete();

        return redirect()
            ->route('my-store.products.index')
            ->with('status', trans('Product has been deleted!'));
    }

    public function destroyMedia(Product $product, Media $media): RedirectResponse
    {
        if ($product->seller_id !== $this->currentStore()->id) {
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
     * The approved store of the signed-in owner. The middleware guarantees it exists.
     */
    private function currentStore(): Seller
    {
        return Auth::user()->ownedSeller();
    }

    private function redirectForeignProduct(): RedirectResponse
    {
        return redirect()
            ->route('my-store.products.index')
            ->with('warning', trans('This product does not belong to your store.'));
    }
}
