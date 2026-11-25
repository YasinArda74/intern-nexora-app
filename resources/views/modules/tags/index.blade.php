@extends('layouts.app')

@section('title', __('Tag management'))

@section('content')
    <x-admin.page-header
        :title="__('Tag management')"
        :eyebrow="__('Store layout')"
        :breadcrumbs="[__('My Account') => route('profile'), __('Management Panel') => route('management.index')]"
    >
        <x-button :href="route('management.tags.create')" class="w-full sm:w-auto">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            @lang('New tag')
        </x-button>
    </x-admin.page-header>

    <x-admin.import-bar
        :action="route('management.tags.import')"
        :template="route('management.tags.download.sample_excel')"
        input-id="tag-import-file"
    >
        @lang('Only the name column is needed in the Excel file.')
    </x-admin.import-bar>

    <x-admin.list-heading :title="__('Tags')" :description="__('Tag names are the same in Turkish and English.')">
        <x-badge>@lang(':count tags', ['count' => $tags->total()])</x-badge>
    </x-admin.list-heading>

    <x-admin.list>
        @forelse ($tags as $tag)
            <x-admin.list-row :title="$tag->name" icon="fa-hashtag">
                <x-slot:subtitle>{{ $tag->slug }}</x-slot:subtitle>

                <x-slot:actions>
                    <x-icon-button :href="route('management.tags.edit', $tag)" icon="fa-pen" :label="__('Edit :name', ['name' => $tag->name])" />
                    <x-admin.delete-button
                        :action="route('management.tags.destroy', $tag)"
                        :label="__('Delete :name', ['name' => $tag->name])"
                        :confirm="__('Are you sure you want to delete the :name tag?', ['name' => $tag->name])"
                        :confirm-title="__('Delete tag')"
                    />
                </x-slot:actions>
            </x-admin.list-row>
        @empty
            <x-empty-state class="rounded-none border-0">@lang('No tags added yet. Use the New tag button to create the first one.')</x-empty-state>
        @endforelse
    </x-admin.list>

    {{ $tags->links('partials.pagination', ['summary' => trans(':count tags', ['count' => $tags->total()])]) }}
@endsection
