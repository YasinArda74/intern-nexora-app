@extends('layouts.app')

@section('title', __('My addresses'))

@section('content')
    <x-admin.page-header
        :title="__('My addresses')"
        :eyebrow="__('Your personal space')"
        :breadcrumbs="[__('My Account') => route('profile')]"
    >
        <x-button :href="route('addresses.create')" class="w-full sm:w-auto">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            @lang('New address')
        </x-button>
    </x-admin.page-header>

    <x-admin.list>
        @forelse ($addresses as $address)
            <x-admin.list-row :title="$address->title" icon="fa-location-dot">
                <x-slot:subtitle>
                    {{ $address->address_line }} · {{ $address->district }} / {{ $address->city }} · {{ $address->phone }}
                </x-slot:subtitle>

                <x-slot:meta>
                    @if ($address->is_default)
                        <x-badge>@lang('Default')</x-badge>
                    @endif
                </x-slot:meta>

                <x-slot:actions>
                    <x-icon-button :href="route('addresses.edit', $address)" icon="fa-pen" :label="__('Edit :name', ['name' => $address->title])" />
                    <x-admin.delete-button
                        :action="route('addresses.destroy', $address)"
                        :label="__('Delete :name', ['name' => $address->title])"
                        :confirm="__('Are you sure you want to delete the :name address?', ['name' => $address->title])"
                        :confirm-title="__('Delete address')"
                    />
                </x-slot:actions>
            </x-admin.list-row>
        @empty
            <x-empty-state class="rounded-none border-0">@lang('No addresses added yet. Use the New address button to create the first one.')</x-empty-state>
        @endforelse
    </x-admin.list>
@endsection
