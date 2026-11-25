@extends('layouts.app')

@section('title', __('Brand management'))

@section('content')
    <x-admin.page-header
        :title="__('Brand management')"
        :eyebrow="__('Store layout')"
        :breadcrumbs="[__('My Account') => route('profile'), __('Management Panel') => route('management.index')]"
    >
        <x-button :href="route('management.brands.create')" class="w-full sm:w-auto">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            @lang('New brand')
        </x-button>
    </x-admin.page-header>

    <x-admin.import-bar
        :action="route('management.brands.import')"
        :template="route('management.brands.download.sample_excel')"
        input-id="brand-import-file"
    >
        @lang('The name column is required; description and website are optional.')
    </x-admin.import-bar>

    <x-admin.list-heading :title="__('Brands')" :description="__('Brands are shared by all sellers. Passive brands are hidden in the store.')">
        <x-badge>@lang(':count brands', ['count' => $brands->total()])</x-badge>
    </x-admin.list-heading>

    <x-admin.list>
        @forelse ($brands as $brand)
            <x-admin.list-row :title="$brand->name" icon="fa-copyright">
                <x-slot:subtitle>
                    {{ $brand->slug }}
                    @if ($brand->website)
                        · <a href="{{ $brand->website }}" target="_blank" rel="noopener noreferrer" class="hover:text-forest">{{ parse_url($brand->website, PHP_URL_HOST) ?: $brand->website }}</a>
                    @endif
                </x-slot:subtitle>

                <x-slot:meta>
                    <x-badge :variant="$brand->is_active ? 'success' : 'muted'">
                        {{ $brand->is_active ? __('Active') : __('Passive') }}
                    </x-badge>
                </x-slot:meta>

                <x-slot:actions>
                    <x-icon-button :href="route('management.brands.edit', $brand)" icon="fa-pen" :label="__('Edit :name', ['name' => $brand->name])" />
                    <x-admin.delete-button
                        :action="route('management.brands.destroy', $brand)"
                        :label="__('Delete :name', ['name' => $brand->name])"
                        :confirm="__('Are you sure you want to delete the :name brand?', ['name' => $brand->name])"
                        :confirm-title="__('Delete brand')"
                    />
                </x-slot:actions>
            </x-admin.list-row>
        @empty
            <x-empty-state class="rounded-none border-0">@lang('No brands added yet. Use the New brand button to create the first one.')</x-empty-state>
        @endforelse
    </x-admin.list>

    {{ $brands->links('partials.pagination', ['summary' => trans(':count brands', ['count' => $brands->total()])]) }}
@endsection
