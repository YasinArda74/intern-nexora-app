@extends('layouts.app')

@section('title', trans('Category management'))

@section('content')
    <x-admin.page-header
        :title="__('Category management')"
        :eyebrow="__('Store organization')"
        :breadcrumbs="[__('My account') => route('profile'), __('Management Panel') => route('management.index')]"
    />

    <x-admin.import-bar
        :action="route('management.categories.import')"
        :template="route('management.categories.download.sample_excel')"
        input-id="category-import-file"
    >
        @lang('The :name and :description columns are enough. The slug is generated from the name.', ['name' => 'name', 'description' => 'description'])
    </x-admin.import-bar>

    <section aria-labelledby="category-list-title">
        <x-admin.list-heading
            :title="__('Existing categories')"
            :description="__('Rows with subcategories are collapsed. Expand a row to view them.')"
            title-id="category-list-title"
        >
            <x-button :href="route('management.categories.create')" size="sm">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                @lang('New category')
            </x-button>
        </x-admin.list-heading>

        <x-admin.list id="category-list">
            @forelse ($categories as $category)
                @include('partials.category-branch', [
                    'category' => $category,
                    'lineage' => [],
                ])
            @empty
                <x-empty-state class="rounded-none border-0">
                    @if ($categoryCount > 0)
                        @lang('No root category was found because the categories form a cycle. Edit the parent category links.')
                    @else
                        @lang('No categories have been added yet. Add your first one using the New category button.')
                    @endif
                </x-empty-state>
            @endforelse
        </x-admin.list>

        {{ $categories->links('partials.pagination', ['summary' => trans(':count root categories', ['count' => $categories->total()])]) }}
    </section>
@endsection
