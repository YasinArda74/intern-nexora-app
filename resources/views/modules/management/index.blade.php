@extends('layouts.app')

@section('title', trans('Management Panel'))

@section('content')
    <x-admin.page-header
        :title="__('Management Panel')"
        :eyebrow="__('Store layout')"
        :intro="__('Manage category and tag operations here.')"
        :breadcrumbs="[__('My Account') => route('profile')]"
    />

    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,190px),1fr))] gap-3.5">
        <x-shortcut-card :href="route('management.categories.index')" icon="fa-folder-tree" :title="__('Category management')">
            @lang('Add, edit, and import categories.')
        </x-shortcut-card>

        <x-shortcut-card :href="route('management.tags.index')" icon="fa-tags" :title="__('Tag management')">
            @lang('Create, edit, and delete labels.')
        </x-shortcut-card>

        <x-shortcut-card :href="route('management.brands.index')" icon="fa-copyright" :title="__('Brand management')">
            @lang('Add, edit, and import brands.')
        </x-shortcut-card>
    </div>
@endsection
