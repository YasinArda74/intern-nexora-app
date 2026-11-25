@extends('layouts.app')

@php($pageTitle = $tag->exists ? __('Edit tag') : __('New tag'))

@section('title', $pageTitle)

@section('content')
    <x-admin.page-header
        :title="$pageTitle"
        :eyebrow="__('Tag management')"
        :intro="__('Tag names are the same in Turkish and English.')"
        :breadcrumbs="[
            __('My Account') => route('profile'),
            __('Management Panel') => route('management.index'),
            __('Tag management') => route('management.tags.index'),
        ]"
    />

    <x-admin.form-panel
        :title="__('Tag details')"
        :description="$tag->exists ? __('Submit the form to save your changes.') : __('Submit the form to save the new tag.')"
        :icon="$tag->exists ? 'fa-pen' : 'fa-plus'"
    >
        <form action="{{ $tag->exists ? route('management.tags.update', $tag) : route('management.tags.store') }}" method="POST">
            @csrf
            @if ($tag->exists)
                @method('PUT')
            @endif

            <x-form.field :label="__('Tag name')" for="tag-name" name="name">
                <x-form.input
                    id="tag-name"
                    name="name"
                    :value="old('name', $tag->exists ? ($tag->getTranslation('name', 'tr', false) ?: $tag->getTranslation('name', 'en', false)) : '')"
                    maxlength="100"
                    required
                />
            </x-form.field>

            <x-admin.form-actions
                :cancel="route('management.tags.index')"
                :submit="$tag->exists ? __('Save changes') : __('Create tag')"
                :icon="$tag->exists ? 'fa-check' : 'fa-plus'"
            />
        </form>
    </x-admin.form-panel>
@endsection
