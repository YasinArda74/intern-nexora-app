@extends('layouts.app')

@section('title', isset($product) ? __('Edit product') : __('New product'))

@section('content')
    {{ $infoText ?? '' }}

    <x-admin.page-header
        :title="isset($product) ? __('Edit product') : __('New product')"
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
        :description="isset($product) ? __('Submit the form to save your changes.') : __('Submit the form to save the new product.')"
        :icon="isset($product) ? 'fa-pen' : 'fa-plus'"
    >
        <form action="{{ isset($product) ? route('management.products.update', $product) : route('management.products.store') }}" method="POST">
            @csrf

            @isset($product)
                @method('PUT')
            @endisset

            <div class="flex flex-col gap-4">
                <x-form.field :label="__('Product name')" for="product-name" name="name" :hint="trans('Slug: :slug', ['slug' => $product->slug ?? null])">
                    <x-form.input id="product-name" name="name" :value="old('name', $product->name ?? null)" maxlength="255" required />
                </x-form.field>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.field :label="__('Price (₺)')" for="product-price" name="price">
                        <x-form.input id="product-price" name="price" type="number" step="0.01" min="0.01" inputmode="decimal" :value="old('price', $product->price ?? null)" placeholder="0,00" required />
                    </x-form.field>

                    <x-form.field :label="__('Stock')" for="product-stock" name="stock">
                        <x-form.input id="product-stock" name="stock" type="number" step="1" min="0" inputmode="numeric" :value="old('stock', $product->stock ?? 0)" required />
                    </x-form.field>
                </div>

                <x-form.field :label="__('Categories')" for="product-categories" name="categories" :hint="__('Select at least one category. A product can belong to several categories.')">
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
                    <x-form.field :label="__('Brand')" for="product-brand" name="brand_id" optional>
                        <x-form.select id="product-brand" name="brand_id">
                            <option value="">@lang('No brand')</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" {{ isset($product) && $product->brand_id === $brand->id ? 'selected' : ''  }}>{{ $brand->name }}</option>
                            @endforeach
                        </x-form.select>
                    </x-form.field>

                    <x-form.field :label="__('Seller')" for="product-seller" name="seller_id" optional :hint="__('Only approved sellers are listed.')">
                        <x-form.select id="product-seller" name="seller_id">
                            <option value="">@lang('No seller')</option>
                            @foreach ($sellers as $seller)
                                <option value="{{ $seller->id }}" {{ isset($product) && $product->seller_id === $seller->id ? 'selected' : '' }}>{{ $seller->name }}</option>
                            @endforeach
                        </x-form.select>
                    </x-form.field>
                </div>

                <x-form.field :label="__('Tags')" for="product-tags" name="tags" optional>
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

                <x-form.field :label="__('Description')" for="product-description" name="description" optional>
                    <x-form.textarea id="product-description" name="description" :placeholder="__('Briefly describe the product.')">{{ old('description', $product->description ?? null) }}</x-form.textarea>
                </x-form.field>

                <x-form.toggle
                    id="product-is-active"
                    name="is_active"
                    :label="__('Active')"
                    :checked="old('is_active', isset($product) ? $product->is_active : true)"
                >
                    @lang('Passive products are kept in the catalog but hidden in the store.')
                </x-form.toggle>
            </div>

            <x-admin.form-actions
                :cancel="route('management.products.index')"
                :submit="isset($product) ? __('Save changes') : __('Create product')"
                :icon="isset($product) ? 'fa-check' : 'fa-plus'"
            />
        </form>
    </x-admin.form-panel>
@endsection
