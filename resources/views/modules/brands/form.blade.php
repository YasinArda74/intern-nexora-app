@extends('layouts.app')

@section('title', $brand->exists ? __('Edit brand') : __('New brand'))

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="@lang('Breadcrumb')">
        <a href="{{ route('profile') }}">@lang('My Account')</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('management.index') }}">@lang('Management Panel')</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('management.brands.index') }}">@lang('Brand management')</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>{{ $brand->exists ? __('Edit brand') : __('New brand') }}</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">@lang('Brand management')</p>
            <h1>{{ $brand->exists ? __('Edit brand') : __('New brand') }}</h1>
            <p class="intro">@lang('Brands are shared by all sellers. The slug is generated automatically from the name.')</p>
        </div>
    </header>

    <section class="panel edit-panel" aria-labelledby="edit-brand-title">
        <div class="panel-heading">
            <span class="panel-icon"><i class="fa-solid {{ $brand->exists ? 'fa-pen' : 'fa-plus' }}" aria-hidden="true"></i></span>
            <div>
                <h2 id="edit-brand-title">@lang('Brand details')</h2>
                <p>{{ $brand->exists ? __('Submit the form to save your changes.') : __('Submit the form to save the new brand.') }}</p>
            </div>
        </div>

        <form action="{{ $brand->exists ? route('management.brands.update', $brand) : route('management.brands.store') }}" method="POST">
            @csrf
            @if ($brand->exists)
                @method('PUT')
            @endif

            <div class="form-fields">
                <div class="field">
                    <label for="brand-name">@lang('Brand name')</label>
                    <input id="brand-name" name="name" type="text" value="{{ old('name', $brand->name) }}" maxlength="100" required>
                    @if ($brand->exists)
                        <p class="field-hint">@lang('Slug'): {{ $brand->slug }}</p>
                    @endif
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="brand-website">@lang('Website') <span class="text-muted">(@lang('optional'))</span></label>
                    <input id="brand-website" name="website" type="url" value="{{ old('website', $brand->website) }}" maxlength="255" placeholder="https://www.example.com">
                    @error('website')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="brand-description">@lang('Description') <span class="text-muted">(@lang('optional'))</span></label>
                    <textarea id="brand-description" name="description" maxlength="255">{{ old('description', $brand->description) }}</textarea>
                    @error('description')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="check-field">
                    <input type="hidden" name="is_active" value="0">
                    <input id="brand-is-active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $brand->exists ? $brand->is_active : true))>
                    <label for="brand-is-active">
                        <strong>@lang('Active')</strong>
                        <span>@lang('Passive brands are hidden in the store and cannot be selected for new products.')</span>
                    </label>
                </div>
            </div>

            <div class="edit-actions">
                <a href="{{ route('management.brands.index') }}" class="button button-secondary">@lang('Cancel')</a>
                <button type="submit" class="button">
                    <i class="fa-solid {{ $brand->exists ? 'fa-check' : 'fa-plus' }}" aria-hidden="true"></i>
                    {{ $brand->exists ? __('Save changes') : __('Create brand') }}
                </button>
            </div>
        </form>
    </section>
@endsection
