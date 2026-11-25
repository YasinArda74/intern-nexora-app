@extends('layouts.app')

@php
    $pageTitle = $category->exists ? trans('Edit category') : trans('New category');
@endphp

@section('title', $pageTitle)

@section('content')
    <x-admin.page-header
        :title="$pageTitle"
        :eyebrow="__('Category management')"
        :intro="$category->exists
            ? __('Update the details for the :category category.', ['category' => $category->name])
            : __('Enter the category details. The URL is generated automatically from its name.')"
        :breadcrumbs="[
            __('My account') => route('profile'),
            __('Management Panel') => route('management.index'),
            __('Category management') => route('management.categories.index'),
        ]"
    >
        @if ($category->exists)
            <x-slot:details>
                <p class="mt-1 text-[11px] text-muted">@lang('The URL is generated automatically from the category name:') {{ $category->slug }}</p>
            </x-slot:details>
        @endif
    </x-admin.page-header>

    @php
        $selectedParentSlugs = session()->hasOldInput()
            ? array_values(array_filter((array) old('parent_slugs', []), fn (mixed $slug): bool => is_string($slug)))
            : ($category->exists ? $category->parents->pluck('slug')->all() : []);
    @endphp

    <x-admin.form-panel
        :title="__('Category details')"
        :description="$category->exists ? __('Submit the form to save your changes.') : __('Submit the form to save the new category.')"
        :icon="$category->exists ? 'fa-pen' : 'fa-plus'"
    >
        <form action="{{ $category->exists ? route('management.categories.update', $category) : route('management.categories.create') }}" method="POST">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-4">
                <x-form.field :label="__('Category name')" for="category-name" name="name">
                    <x-form.input id="category-name" name="name" :value="old('name', $category->name)" :placeholder="__('e.g. Home & Living')" />
                    <x-form.error name="slug" />
                </x-form.field>

                <x-form.field
                    :label="__('Parent categories')"
                    for="category-parents"
                    name="parent_slugs"
                    :hint="__('Matching categories appear as you type. If none are selected, this will be a root category.')"
                >
                    @if ($parentCategories->isEmpty())
                        <p class="rounded-xl border border-line bg-surface p-3 text-[13px] text-muted">@lang('There are no other categories to select.')</p>
                    @else
                        <select id="category-parents" name="parent_slugs[]" multiple data-tom-select='{"searchAsYouType":true}' placeholder="@lang('Search parent categories')">
                            @foreach ($parentCategories as $parentCategory)
                                <option value="{{ $parentCategory->slug }}" @selected(in_array($parentCategory->slug, $selectedParentSlugs, true))>
                                    {{ $parentCategory->name }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                    <x-form.error name="parent_slugs.*" />
                </x-form.field>

                <x-form.field :label="__('Description')" for="category-description" name="description">
                    <x-form.textarea id="category-description" name="description" :placeholder="__('Briefly describe the products in this category.')">{{ old('description', $category->description) }}</x-form.textarea>
                </x-form.field>
            </div>

            <x-admin.form-actions
                :cancel="route('management.categories.index')"
                :submit="$category->exists ? __('Save changes') : __('Add category')"
                :icon="$category->exists ? 'fa-check' : 'fa-plus'"
            />
        </form>
    </x-admin.form-panel>
@endsection
