@extends('layouts.app')

{{-- Admin kataloğu ve satıcının "Mağazam" paneli aynı formu kullanır; $stores yalnızca satıcı panelinde gelir --}}
@php
    $routePrefix = isset($stores) ? 'my-store.products' : 'management.products';
@endphp

@section('title', isset($product) ? trans('Edit product') : trans('New product'))

@section('content')
    {{ $infoText ?? '' }}

    <x-admin.page-header
        :title="isset($product) ? trans('Edit product') : trans('New product')"
        :eyebrow="isset($stores) ? trans('My store') : trans('Product management')"
        :intro="trans('Products are listed under at least one category. The slug is generated automatically from the name.')"
        :breadcrumbs="isset($stores)
            ? [trans('My Account') => route('profile'), trans('My store') => route($routePrefix.'.index')]
            : [
                trans('My Account') => route('profile'),
                trans('Management Panel') => route('management.index'),
                trans('Product management') => route($routePrefix.'.index'),
            ]"
    />

    <x-admin.form-panel
        :title="trans('Product details')"
        :description="isset($product) ? trans('Submit the form to save your changes.') : trans('Submit the form to save the new product.')"
        :icon="isset($product) ? 'fa-pen' : 'fa-plus'"
    >
        <form action="{{ isset($product) ? route($routePrefix.'.update', $product) : route($routePrefix.'.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @isset($product)
                @method('PUT')
            @endisset

            <div class="flex flex-col gap-4">
                <x-form.field :label="trans('Product name')" for="product-name" name="name" :hint="trans('Slug: :slug', ['slug' => $product->slug ?? null])">
                    <x-form.input id="product-name" name="name" :value="old('name', $product->name ?? null)" maxlength="255" required />
                </x-form.field>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.field :label="trans('Price (₺)')" for="product-price" name="price">
                        <x-form.input id="product-price" name="price" type="number" step="0.01" min="0.01" inputmode="decimal" :value="old('price', $product->price ?? null)" placeholder="0,00" required />
                    </x-form.field>

                    <x-form.field :label="trans('Stock')" for="product-stock" name="stock">
                        <x-form.input id="product-stock" name="stock" type="number" step="1" min="0" inputmode="numeric" :value="old('stock', $product->stock ?? 0)" required />
                    </x-form.field>
                </div>

                <x-form.field :label="trans('Categories')" for="product-categories" name="categories" :hint="trans('Select at least one category. A product can belong to several categories.')">
                    @if ($categories->isEmpty())
                        <p class="rounded-xl border border-line bg-surface p-3 text-[13px] text-muted">@lang('There are no categories yet. Create a category first.')</p>
                    @else
                        @php $selectedCategoryIds = isset($product?->categories) ? $product->categories->pluck('id')->toArray() : []  @endphp
                        <select id="product-categories" name="categories[]" multiple required data-tom-select='{"searchAsYouType":true}' placeholder="@lang('Search categories')">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(in_array($category->id, $selectedCategoryIds, true))>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <x-form.error name="categories.*" />
                </x-form.field>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.field :label="trans('Brand')" for="product-brand" name="brand_id" optional>
                        <x-form.select id="product-brand" name="brand_id">
                            <option value="">@lang('No brand')</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" {{ isset($product) && $product->brand_id === $brand->id ? 'selected' : ''  }}>{{ $brand->name }}</option>
                            @endforeach
                        </x-form.select>
                    </x-form.field>

                    @isset($stores)
                        @unless (isset($product))
                            <x-form.field :label="trans('Store')" for="product-store" name="seller_id">
                                <x-form.select id="product-store" name="seller_id" required>
                                    @foreach ($stores as $store)
                                        <option value="{{ $store->id }}" @selected((int) old('seller_id') === $store->id)>{{ $store->name }}</option>
                                    @endforeach
                                </x-form.select>
                            </x-form.field>
                        @endunless
                    @else
                        <x-form.field :label="trans('Seller')" for="product-seller" name="seller_id" optional :hint="trans('Only approved sellers are listed.')">
                            <x-form.select id="product-seller" name="seller_id">
                                <option value="">@lang('No seller')</option>
                                @foreach ($sellers as $seller)
                                    <option value="{{ $seller->id }}" {{ isset($product) && $product->seller_id === $seller->id ? 'selected' : '' }}>{{ $seller->name }}</option>
                                @endforeach
                            </x-form.select>
                        </x-form.field>
                    @endisset
                </div>

                <x-form.field :label="trans('Tags')" for="product-tags" name="tags" optional>
                    @if ($tags->isEmpty())
                        <p class="rounded-xl border border-line bg-surface p-3 text-[13px] text-muted">@lang('There are no tags to select.')</p>
                    @else
                        @php $selectedTagIds = isset($product?->categories) ? $product->tags->pluck('id')->toArray() : []  @endphp

                        <select id="product-tags" name="tags[]" multiple data-tom-select='{"searchAsYouType":true}' placeholder="@lang('Search tags')">
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->id }}" @selected(in_array($tag->id, $selectedTagIds, true))>{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <x-form.error name="tags.*" />
                </x-form.field>

                <x-form.field :label="trans('Cover image')" for="product-cover" name="cover" :hint="trans('JPEG, PNG or WEBP. Max 2 MB.')">
                    @if (isset($product) && $product->hasMedia('cover'))
                        <img src="{{ $product->getFirstMediaUrl('cover', 'thumb') }}" alt="{{ $product->name }}" class="size-20 rounded-xl border border-line object-cover">
                    @endif

                    <x-form.input id="product-cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" :required="! isset($product) || ! $product->hasMedia('cover')" />
                </x-form.field>

                <x-form.field :label="trans('Gallery images')" for="product-gallery" name="gallery" optional :hint="trans('JPEG, PNG or WEBP. Max 2 MB.')">
                    <x-form.input id="product-gallery" name="gallery[]" type="file" multiple accept="image/jpeg,image/png,image/webp" />
                    <x-form.error name="gallery.*" />
                </x-form.field>

                <x-form.field :label="trans('Description')" for="product-description" name="description" optional>
                    <x-form.textarea id="product-description" name="description" :placeholder="trans('Briefly describe the product.')">{{ old('description', $product->description ?? null) }}</x-form.textarea>
                </x-form.field>

                <x-form.toggle
                    id="product-is-active"
                    name="is_active"
                    :label="trans('Active')"
                    :checked="old('is_active', isset($product) ? $product->is_active : true)"
                >
                    @lang('Passive products are kept in the catalog but hidden in the store.')
                </x-form.toggle>
            </div>

            <x-admin.form-actions
                :cancel="route($routePrefix.'.index')"
                :submit="isset($product) ? trans('Save changes') : trans('Create product')"
                :icon="isset($product) ? 'fa-check' : 'fa-plus'"
            />
        </form>
    </x-admin.form-panel>

    {{-- Silme butonları kendi formunu bastığı için ana formun dışında --}}
    @if (isset($product) && $product->getMedia('gallery')->isNotEmpty())
        <x-admin.form-panel :title="trans('Gallery')" :description="trans('Remove images one by one.')" icon="fa-images" class="mt-4">
            <div class="grid grid-cols-3 gap-3 sm:grid-cols-5">
                @foreach ($product->getMedia('gallery') as $image)
                    <div class="flex flex-col items-center gap-2">
                        <img src="{{ $image->getUrl('thumb') }}" alt="{{ $product->name }}" class="aspect-square w-full rounded-xl border border-line object-cover">
                        <x-admin.delete-button
                            :action="route($routePrefix.'.media.destroy', [$product, $image])"
                            :label="trans('Delete image')"
                            :confirm="trans('Are you sure you want to delete this image?')"
                            :confirm-title="trans('Delete image')"
                        />
                    </div>
                @endforeach
            </div>
        </x-admin.form-panel>
    @endif
@endsection
