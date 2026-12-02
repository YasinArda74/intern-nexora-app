<?php

namespace App\Http\Controllers;

use App\Enums\SellerStatusEnum;
use App\Http\Requests\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('modules.products.index', [
            'products' => Product::query()->with('media')->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        $sellers = Seller::query()->where('status', SellerStatusEnum::APPROVED)->orderBy('name')->get();

        $tags = Tag::query()->get();

        return view(
            'modules.products.form',
            compact('categories', 'brands', 'sellers', 'tags')
        );
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        try {
            $inputs = $request->validated();

            DB::transaction(function () use ($inputs) {
                $product = Product::query()->create($inputs);

                // Kategoriler ve tagler product modeline sync edilir
                $product->categories()->sync($inputs['categories']);

                $product->tags()->sync($inputs['tags'] ?? []);

                $product->addMedia($inputs['cover'])->toMediaCollection('cover');
                foreach ($inputs['gallery'] ?? [] as $image) {
                    $product->addMedia($image)->toMediaCollection('gallery');
                }
            });

            return redirect()
                ->route('management.products.index')
                ->with('status', trans('Product has been created!'));
        } catch (Throwable $exception) {
            Log::critical('Product Create Error: '.$exception->getMessage());

            return redirect()
                ->back()
                ->with('warning', trans('Product could not be created!'));
        }
    }

    public function edit(Product $product): View
    {
        $product->load([
            'categories',
            'tags'
        ]);

        $categories = Category::query()->orderBy('name')->get();

        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        $sellers = Seller::query()->where('status', SellerStatusEnum::APPROVED)->orderBy('name')->get();

        $tags = Tag::query()->get();

        return view('modules.products.form', compact('categories', 'brands', 'sellers', 'tags', 'product'));
    }

    public function update(Product $product, ProductRequest $request): RedirectResponse
    {
        try {
            $inputs = $request->validated();

            DB::transaction(function () use ($inputs, $product): void {
                $product->update($inputs);

                // Kategoriler ve tagler product modeline sync edilir
                $product->categories()->sync($inputs['categories']);
                $product->tags()->sync($inputs['tags'] ?? []);

                // Yeni kapak gelirse singleFile sayesinde eskisinin yerine geçer
                if (isset($inputs['cover'])) {
                    $product->addMedia($inputs['cover'])->toMediaCollection('cover');
                }

                foreach ($inputs['gallery'] ?? [] as $image) {
                    $product->addMedia($image)->toMediaCollection('gallery');
                }
            });
        } catch (Throwable $exception) {
            Log::critical('Product Update Error: '.$exception->getMessage());

            return redirect()
                ->back()
                ->with('warning', trans('Product could not be updated!'));
        }

        return redirect()
            ->route('management.products.index')
            ->with('status', trans('Product has been updated!'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('management.products.index')
            ->with('status', trans('Product has been deleted!'));
    }

    public function destroyMedia(Product $product, Media $media): RedirectResponse
    {
        // Sadece bu ürünün galerisindeki görsel silinebilir
        abort_unless(
            $media->model_type === $product->getMorphClass()
                && $media->model_id === $product->id
                && $media->collection_name === 'gallery',
            404
        );

        $media->delete();

        return redirect()
            ->route('management.products.edit', $product)
            ->with('status', trans('Image has been deleted!'));
    }
}
