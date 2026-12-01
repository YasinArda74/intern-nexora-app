@extends('layouts.app')

@php($pageTitle = $product->exists ? __('Edit product') : __('New product'))
@php($selectedCategoryIds = array_map('intval', (array) old('categories', $product->categories->pluck('id')->all())))
@php($selectedTagIds = array_map('intval', (array) old('tags', $product->tags->pluck('id')->all())))

@section('title', $pageTitle)

@section('content')
    <x-admin.page-header
        :title="$pageTitle"
        :eyebrow="__('Product management')"
        :intro="__('Products are listed under at least one category. The slug is generated automatically from the name.')"
        :breadcrumbs="[
            __('My Account') => route('profile'),
            __('Management Panel') => route('management.index'),
            __('Product management') => route('management.products.index'),
        ]"
    />

    <x-admin.form-panel
        :title="__('Product details')"
        :description="$product->exists ? __('Submit the form to save your changes.') : __('Submit the form to save the new product.')"
        :icon="$product->exists ? 'fa-pen' : 'fa-plus'"
    >
        <form action="{{ $product->exists ? route('management.products.update', $product) : route('management.products.store') }}" method="POST">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-4">
                <x-form.field :label="__('Product name')" for="product-name" name="name" :hint="$product->exists ? __('Slug').': '.$product->slug : null">
                    <x-form.input id="product-name" name="name" :value="old('name', $product->name)" maxlength="255" required />
                </x-form.field>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.field :label="__('Price (₺)')" for="product-price" name="price">
                        <x-form.input id="product-price" name="price" type="number" step="0.01" min="0.01" inputmode="decimal" :value="old('price', $product->price)" placeholder="0,00" required />
                    </x-form.field>

                    <x-form.field :label="__('Stock')" for="product-stock" name="stock">
                        <x-form.input id="product-stock" name="stock" type="number" step="1" min="0" inputmode="numeric" :value="old('stock', $product->stock ?? 0)" required />
                    </x-form.field>
                </div>

                <x-form.field :label="__('Categories')" for="product-categories" name="categories" :hint="__('Select at least one category. A product can belong to several categories.')">
                    @if ($categories->isEmpty())
                        <p class="rounded-xl border border-line bg-surface p-3 text-[13px] text-muted">@lang('There are no categories yet. Create a category first.')</p>
                    @else
                        <select id="product-categories" name="categories[]" multiple required data-tom-select='{"searchAsYouType":true}' placeholder="@lang('Search categories')">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(in_array($category->id, $selectedCategoryIds, true))>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <x-form.error name="categories.*" />
                </x-form.field>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.field :label="__('Brand')" for="product-brand" name="brand_id" optional>
                        <x-form.select id="product-brand" name="brand_id">
                            <option value="">@lang('No brand')</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" @selected((int) old('brand_id', $product->brand_id) === $brand->id)>{{ $brand->name }}</option>
                            @endforeach
                        </x-form.select>
                    </x-form.field>

                    <x-form.field :label="__('Seller')" for="product-seller" name="seller_id" optional :hint="__('Only approved sellers are listed.')">
                        <x-form.select id="product-seller" name="seller_id">
                            <option value="">@lang('No seller')</option>
                            @foreach ($sellers as $seller)
                                <option value="{{ $seller->id }}" @selected((int) old('seller_id', $product->seller_id) === $seller->id)>{{ $seller->name }}</option>
                            @endforeach
                        </x-form.select>
                    </x-form.field>
                </div>

                <x-form.field :label="__('Tags')" for="product-tags" name="tags" optional>
                    @if ($tags->isEmpty())
                        <p class="rounded-xl border border-line bg-surface p-3 text-[13px] text-muted">@lang('There are no tags to select.')</p>
                    @else
                        <select id="product-tags" name="tags[]" multiple data-tom-select='{"searchAsYouType":true}' placeholder="@lang('Search tags')">
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->id }}" @selected(in_array($tag->id, $selectedTagIds, true))>{{ $tag->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <x-form.error name="tags.*" />
                </x-form.field>

                <x-form.field :label="__('Description')" for="product-description" name="description" optional>
                    <x-form.textarea id="product-description" name="description" :placeholder="__('Briefly describe the product.')">{{ old('description', $product->description) }}</x-form.textarea>
                </x-form.field>

                <x-form.toggle
                    id="product-is-active"
                    name="is_active"
                    :label="__('Active')"
                    :checked="old('is_active', $product->exists ? $product->is_active : true)"
                >
                    @lang('Passive products are kept in the catalog but hidden in the store.')
                </x-form.toggle>
            </div>

            <x-admin.form-actions
                :cancel="route('management.products.index')"
                :submit="$product->exists ? __('Save changes') : __('Create product')"
                :icon="$product->exists ? 'fa-check' : 'fa-plus'"
            />
        </form>
    </x-admin.form-panel>
@endsection
