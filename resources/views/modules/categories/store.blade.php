@extends('layouts.app')

@section('title', $category->exists ? trans('Edit category') : trans('New category'))

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="@lang('Breadcrumb')">
        <a href="/profile">@lang('My account')</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('management.categories.index') }}">@lang('Category management')</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>{{ $category->exists ? trans('Edit category') : trans('New category') }}</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">@lang('Category management')</p>
            <h1>{{ $category->exists ? trans('Edit category') : trans('New category') }}</h1>
            @if ($category->exists)
                <p class="intro">@lang('Update the details for the :category category.', ['category' => $category->name])</p>
                <p class="category-parent">@lang('The URL is generated automatically from the category name:') {{ $category->slug }}</p>
            @else
                <p class="intro">@lang('Enter the category details. The URL is generated automatically from its name.')</p>
            @endif
        </div>
    </header>

    <section class="panel edit-panel" aria-labelledby="edit-category-title">
        <div class="panel-heading">
            <span class="panel-icon"><i class="fa-solid {{ $category->exists ? 'fa-pen' : 'fa-plus' }}" aria-hidden="true"></i></span>
            <div>
                <h2 id="edit-category-title">@lang('Category details')</h2>
                <p>{{ $category->exists ? trans('Submit the form to save your changes.') : trans('Submit the form to save the new category.') }}</p>
            </div>
        </div>

        <form action="{{ $category->exists ? route('management.categories.update', $category) : route('management.categories.create') }}" method="POST">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <div class="form-fields">
                <div class="field">
                    <label for="category-name">@lang('Category name')</label>
                    <input id="category-name" name="name" type="text" value="{{ old('name', $category->name) }}" placeholder="@lang('e.g. Home & Living')">
                    @error('name')
                    <span class="field-error">{{ $message }}</span>
                    @enderror
                    @error('slug')
                    <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                @php
                    $selectedParentSlugs = session()->hasOldInput()
                        ? array_values(array_filter((array) old('parent_slugs', []), fn (mixed $slug): bool => is_string($slug)))
                        : ($category->exists ? $category->parents->pluck('slug')->all() : []);
                @endphp

                <div class="field">
                    <label for="category-parents">@lang('Parent categories')</label>
                    <p class="field-hint">@lang('Matching categories appear as you type. If none are selected, this will be a root category.')</p>
                    @if ($parentCategories->isEmpty())
                        <p class="parent-options-empty">@lang('There are no other categories to select.')</p>
                    @else
                        <select id="category-parents" name="parent_slugs[]" multiple data-tom-select='{"searchAsYouType":true}' placeholder="@lang('Search parent categories')">
                            @foreach ($parentCategories as $parentCategory)
                                <option value="{{ $parentCategory->slug }}" @selected(in_array($parentCategory->slug, $selectedParentSlugs, true))>
                                    {{ $parentCategory->name }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                    @error('parent_slugs')
                    <span class="field-error">{{ $message }}</span>
                    @enderror
                    @foreach ($errors->get('parent_slugs.*') as $messages)
                        @foreach ($messages as $message)
                            <span class="field-error">{{ $message }}</span>
                        @endforeach
                    @endforeach
                </div>

                <div class="field">
                    <label for="category-description">@lang('Description')</label>
                    <textarea id="category-description" name="description" placeholder="@lang('Briefly describe the products in this category.')">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                    <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="edit-actions">
                <a href="{{ route('management.categories.index') }}" class="button button-secondary">@lang('Cancel')</a>
                <button type="submit" class="button">
                    <i class="fa-solid {{ $category->exists ? 'fa-check' : 'fa-plus' }}" aria-hidden="true"></i>
                    {{ $category->exists ? trans('Save changes') : trans('Add category') }}
                </button>
            </div>
        </form>
    </section>
@endsection
