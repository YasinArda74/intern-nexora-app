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

class ProductController extends Controller
{
    public function index(): View
    {
        return view('modules.products.index', [
            'products' => Product::query()->orderByDesc('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('modules.products.form', $this->formData(new Product));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $product = Product::query()->create($request->safe()->except(['categories', 'tags']));

            $this->syncRelations($product, $request);
        });

        return redirect()
            ->route('management.products.index')
            ->with('status', trans('Product has been created!'));
    }

    public function edit(Product $product): View
    {
        return view('modules.products.form', $this->formData($product->load(['categories', 'tags'])));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product): void {
            $product->update($request->safe()->except(['categories', 'tags']));

            $this->syncRelations($product, $request);
        });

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

    private function syncRelations(Product $product, ProductRequest $request): void
    {
        $product->categories()->sync($request->validated('categories'));
        $product->tags()->sync($request->validated('tags', []));
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
            'brands' => Brand::query()->where('is_active', true)->orderBy('name')->get(),
            'sellers' => Seller::query()->where('status', SellerStatusEnum::APPROVED)->orderBy('name')->get(),
            'tags' => Tag::query()->get(),
        ];
    }
}
