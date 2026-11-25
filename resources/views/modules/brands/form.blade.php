@extends('layouts.app')

@php($pageTitle = $brand->exists ? __('Edit brand') : __('New brand'))

@section('title', $pageTitle)

@section('content')
    <x-admin.page-header
        :title="$pageTitle"
        :eyebrow="__('Brand management')"
        :intro="__('Brands are shared by all sellers. The slug is generated automatically from the name.')"
        :breadcrumbs="[
            __('My Account') => route('profile'),
            __('Management Panel') => route('management.index'),
            __('Brand management') => route('management.brands.index'),
        ]"
    />

    <x-admin.form-panel
        :title="__('Brand details')"
        :description="$brand->exists ? __('Submit the form to save your changes.') : __('Submit the form to save the new brand.')"
        :icon="$brand->exists ? 'fa-pen' : 'fa-plus'"
    >
        <form action="{{ $brand->exists ? route('management.brands.update', $brand) : route('management.brands.store') }}" method="POST">
            @csrf
            @if ($brand->exists)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-4">
                <x-form.field :label="__('Brand name')" for="brand-name" name="name" :hint="$brand->exists ? __('Slug').': '.$brand->slug : null">
                    <x-form.input id="brand-name" name="name" :value="old('name', $brand->name)" maxlength="100" required />
                </x-form.field>

                <x-form.field :label="__('Website')" for="brand-website" name="website" optional>
                    <x-form.input id="brand-website" name="website" type="url" :value="old('website', $brand->website)" maxlength="255" placeholder="https://www.example.com" />
                </x-form.field>

                <x-form.field :label="__('Description')" for="brand-description" name="description" optional>
                    <x-form.textarea id="brand-description" name="description" maxlength="255">{{ old('description', $brand->description) }}</x-form.textarea>
                </x-form.field>

                <x-form.toggle
                    id="brand-is-active"
                    name="is_active"
                    :label="__('Active')"
                    :checked="old('is_active', $brand->exists ? $brand->is_active : true)"
                >
                    @lang('Passive brands are hidden in the store and cannot be selected for new products.')
                </x-form.toggle>
            </div>

            <x-admin.form-actions
                :cancel="route('management.brands.index')"
                :submit="$brand->exists ? __('Save changes') : __('Create brand')"
                :icon="$brand->exists ? 'fa-check' : 'fa-plus'"
            />
        </form>
    </x-admin.form-panel>
@endsection
