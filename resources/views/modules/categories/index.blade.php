@extends('layouts.app')

@section('title', trans('Category management'))

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="@lang('Breadcrumb')">
        <a href="{{route('profile')}}">@lang('My account')</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{route('management.index')}}">Yönetim Paneli</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>@lang('Category management')</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">@lang('Store organization')</p>
            <h1>@lang('Category management')</h1>
        </div>
    </header>

    <section class="import-bar" aria-labelledby="import-category-title">
        <div class="import-bar-intro">
            <span class="panel-icon"><i class="fa-solid fa-file-import" aria-hidden="true"></i></span>
            <div>
                <h2 id="import-category-title">@lang('Import from Excel')</h2>
                <p>@lang('The :name and :description columns are enough. The slug is generated from the name.', ['name' => 'name', 'description' => 'description'])</p>
            </div>
        </div>

        <form class="import-bar-form" action="{{ route('management.categories.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <a href="{{ route('management.categories.download.sample_excel') }}" class="button button-secondary">
                <i class="fa-solid fa-download" aria-hidden="true"></i>
                @lang('Sample')
            </a>
            <div class="field">
                <label class="sr-only" for="category-import-file">@lang('Excel file')</label>
                <input id="category-import-file" name="file" type="file" accept=".xlsx,.xls" required>
            </div>
            <button type="submit" class="button">
                <i class="fa-solid fa-file-import" aria-hidden="true"></i>
                @lang('Import')
            </button>
        </form>
    </section>

    <section aria-labelledby="category-list-title">
        <div class="list-heading">
            <div>
                <h2 id="category-list-title">@lang('Existing categories')</h2>
                <p>@lang('Rows with subcategories are collapsed. Expand a row to view them.')</p>
            </div>
            <a href="{{ route('management.categories.create') }}" class="button button-compact">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                @lang('New category')
            </a>
        </div>

        <div class="category-tree" id="category-list">
            @forelse ($categories as $category)
                @include('partials.category-branch', [
                    'category' => $category,
                    'lineage' => [],
                ])
            @empty
                @if ($categoryCount > 0)
                    <p class="empty-state">@lang('No root category was found because the categories form a cycle. Edit the parent category links.')</p>
                @else
                    <p class="empty-state">@lang('No categories have been added yet. Add your first one using the New category button.')</p>
                @endif
            @endforelse
        </div>

        {{ $categories->links('partials.category-pagination') }}
    </section>
@endsection
