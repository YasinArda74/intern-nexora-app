@extends('layouts.app')

@section('title', 'Yönetim Paneli')

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="İçerik yolu">
        <a href="{{ route('profile') }}">@lang('My Account')</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>@lang('Management Panel')</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">@lang('Store layout')</p>
            <h1>@lang('Management Panel')</h1>
            <p class="intro">@lang('Manage category and tag operations here.')</p>
        </div>
    </header>

    <div class="shortcut-grid">
        <a href="{{ route('management.categories.index') }}" class="shortcut-card">
            <i class="fa-solid fa-folder-tree shortcut-icon" aria-hidden="true"></i>
            <strong>@lang('Category management')</strong>
            <span>@lang('Add, edit, and import categories.')</span>
            <small>@lang('Manage') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
        </a>

        <a href="{{ route('management.tags.index') }}" class="shortcut-card">
            <i class="fa-solid fa-tags shortcut-icon" aria-hidden="true"></i>
            <strong>@lang('Tag management')</strong>
            <span>@lang('Create, edit, and delete labels.')</span>
            <small>@lang('Manage') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
        </a>

        <a href="{{ route('management.brands.index') }}" class="shortcut-card">
            <i class="fa-solid fa-copyright shortcut-icon" aria-hidden="true"></i>
            <strong>@lang('Brand management')</strong>
            <span>@lang('Add, edit, and import brands.')</span>
            <small>@lang('Manage') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
        </a>
    </div>
@endsection
