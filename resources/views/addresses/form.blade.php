@extends('layouts.app')

@php($pageTitle = $address->exists ? __('Edit address') : __('New address'))

@section('title', $pageTitle)

@section('content')
    <x-admin.page-header
        :title="$pageTitle"
        :eyebrow="__('Your personal space')"
        :breadcrumbs="[
            __('My Account') => route('profile'),
            __('My addresses') => route('addresses.index'),
        ]"
    />

    <x-admin.form-panel
        :title="__('Address details')"
        :description="$address->exists ? __('Submit the form to save your changes.') : __('Submit the form to save the new address.')"
        :icon="$address->exists ? 'fa-pen' : 'fa-plus'"
    >
        <form action="{{ $address->exists ? route('addresses.update', $address) : route('addresses.store') }}" method="POST">
            @csrf
            @if ($address->exists)
                @method('PUT')
            @endif

            <div class="flex flex-col gap-4">
                <x-form.field :label="__('Address title')" for="address-title" name="title">
                    <x-form.input id="address-title" name="title" :value="old('title', $address->title)" maxlength="50" :placeholder="__('Home, Work...')" required />
                </x-form.field>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.field :label="__('City')" for="address-city" name="city">
                        <x-form.input id="address-city" name="city" :value="old('city', $address->city)" maxlength="50" required />
                    </x-form.field>

                    <x-form.field :label="__('District')" for="address-district" name="district">
                        <x-form.input id="address-district" name="district" :value="old('district', $address->district)" maxlength="50" required />
                    </x-form.field>
                </div>

                <x-form.field :label="__('Full address')" for="address-line" name="address_line">
                    <x-form.textarea id="address-line" name="address_line" maxlength="500" required>{{ old('address_line', $address->address_line) }}</x-form.textarea>
                </x-form.field>

                <x-form.field :label="__('Phone')" for="address-phone" name="phone">
                    <x-form.input id="address-phone" name="phone" type="tel" :value="old('phone', $address->phone)" maxlength="20" placeholder="05xx xxx xx xx" required />
                </x-form.field>

                <x-form.toggle
                    id="address-is-default"
                    name="is_default"
                    :label="__('Default address')"
                    :checked="old('is_default', $address->is_default)"
                >
                    @lang('The default address is selected automatically when you place an order.')
                </x-form.toggle>
            </div>

            <x-admin.form-actions
                :cancel="route('addresses.index')"
                :submit="$address->exists ? __('Save changes') : __('Create address')"
                :icon="$address->exists ? 'fa-check' : 'fa-plus'"
            />
        </form>
    </x-admin.form-panel>
@endsection
