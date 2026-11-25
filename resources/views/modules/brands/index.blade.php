@extends('layouts.app')

@section('title', __('Brand management'))

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="@lang('Breadcrumb')">
        <a href="{{ route('profile') }}">@lang('My Account')</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('management.index') }}">@lang('Management Panel')</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>@lang('Brand management')</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">@lang('Store layout')</p>
            <h1>@lang('Brand management')</h1>
        </div>
        <a href="{{ route('management.brands.create') }}" class="button">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            @lang('New brand')
        </a>
    </header>

    <section class="import-bar" aria-labelledby="import-brand-title">
        <div class="import-bar-intro">
            <span class="panel-icon"><i class="fa-solid fa-file-import" aria-hidden="true"></i></span>
            <div>
                <h2 id="import-brand-title">@lang('Import from Excel')</h2>
                <p>@lang('The name column is required; description and website are optional.')</p>
            </div>
        </div>

        <form class="import-bar-form" action="{{ route('management.brands.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <a href="{{ route('management.brands.download.sample_excel') }}" class="button button-secondary">
                <i class="fa-solid fa-download" aria-hidden="true"></i>
                @lang('Sample')
            </a>
            <div class="field">
                <label class="sr-only" for="brand-import-file">@lang('Excel file')</label>
                <input id="brand-import-file" name="file" type="file" accept=".xlsx,.xls" required>
            </div>
            <button type="submit" class="button">
                <i class="fa-solid fa-file-import" aria-hidden="true"></i>
                @lang('Import')
            </button>
        </form>
    </section>

    <div class="list-heading">
        <div>
            <h2>@lang('Brands')</h2>
            <p>@lang('Brands are shared by all sellers. Passive brands are hidden in the store.')</p>
        </div>
        <span class="count-badge">@lang(':count brands', ['count' => $brands->total()])</span>
    </div>

    <div class="category-tree">
        @forelse ($brands as $brand)
            <div class="category-branch">
                <div class="category-row" data-depth="0" style="--depth: 0">
                    <span class="category-toggle is-static" aria-hidden="true"></span>
                    <div class="category-row-main">
                        <span class="category-mark">
                            <i class="fa-solid fa-copyright" aria-hidden="true"></i>
                        </span>
                        <span class="category-summary">
                            <span class="category-name">{{ $brand->name }}</span>
                            <span class="category-parent">
                                {{ $brand->slug }}
                                @if ($brand->website)
                                    · <a href="{{ $brand->website }}" target="_blank" rel="noopener noreferrer" class="hover:text-forest">{{ parse_url($brand->website, PHP_URL_HOST) ?: $brand->website }}</a>
                                @endif
                            </span>
                        </span>
                    </div>
                    <span @class(['status-badge', 'is-passive' => ! $brand->is_active])>
                        {{ $brand->is_active ? __('Active') : __('Passive') }}
                    </span>
                    <div class="category-actions">
                        <a href="{{ route('management.brands.edit', $brand) }}" class="icon-button" aria-label="@lang('Edit :name', ['name' => $brand->name])">
                            <i class="fa-solid fa-pen" aria-hidden="true"></i>
                        </a>
                        <form
                            action="{{ route('management.brands.destroy', $brand) }}"
                            method="POST"
                            data-confirm="@lang('Are you sure you want to delete the :name brand?', ['name' => $brand->name])"
                            data-confirm-title="@lang('Delete brand')"
                            data-confirm-accept="@lang('Delete')"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-button danger" aria-label="@lang('Delete :name', ['name' => $brand->name])">
                                <i class="fa-solid fa-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="empty-state">@lang('No brands added yet. Use the New brand button to create the first one.')</p>
        @endforelse
    </div>

    {{ $brands->links('partials.tag-pagination') }}
@endsection
