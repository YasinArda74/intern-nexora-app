@extends('layouts.app')

@section('title', trans('Store staff'))

@section('content')
    <x-admin.page-header
        :title="trans('Store staff')"
        :eyebrow="$store->name"
        :intro="trans('Staff members can add, edit and delete the products of your store.')"
        :breadcrumbs="[trans('My Account') => route('profile'), trans('My store') => route('my-store.products.index')]"
    />

    <x-admin.form-panel
        :title="trans('Add staff')"
        :description="trans('The person must already have a Nexora account.')"
        icon="fa-user-plus"
        class="mb-6"
    >
        <form action="{{ route('my-store.staff.store') }}" method="POST" class="flex flex-col gap-4 sm:flex-row sm:items-start">
            @csrf

            <x-form.field :label="trans('Email')" for="staff-email" name="email" class="flex-1">
                <x-form.input id="staff-email" name="email" type="email" :value="old('email')" maxlength="255" required />
            </x-form.field>

            <x-button type="submit" class="sm:mt-7">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                @lang('Add')
            </x-button>
        </form>
    </x-admin.form-panel>

    <x-admin.list-heading :title="trans('Staff')">
        <x-badge>@lang(':count staff', ['count' => $staff->count()])</x-badge>
    </x-admin.list-heading>

    <x-admin.list>
        @forelse ($staff as $member)
            <x-admin.list-row :title="$member->first_name.' '.$member->last_name" icon="fa-user">
                <x-slot:subtitle>{{ $member->email }}</x-slot:subtitle>

                <x-slot:actions>
                    <x-admin.delete-button
                        :action="route('my-store.staff.destroy', $member)"
                        :label="trans('Remove :name', ['name' => $member->first_name])"
                        :confirm="trans('Are you sure you want to remove :name from your store?', ['name' => $member->first_name])"
                        :confirm-title="trans('Remove staff')"
                    />
                </x-slot:actions>
            </x-admin.list-row>
        @empty
            <x-empty-state class="rounded-none border-0">@lang('No staff added yet.')</x-empty-state>
        @endforelse
    </x-admin.list>
@endsection
