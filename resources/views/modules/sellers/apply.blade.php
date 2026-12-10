@extends('layouts.app')

@use('App\Enums\SellerStatusEnum')

@php
    $canSubmit = ! $seller->exists || $seller->status === SellerStatusEnum::REJECTED;
@endphp

@section('title', __('Become a seller'))

@section('content')
    <x-admin.page-header
        :title="__('Become a seller')"
        :eyebrow="__('Nexora marketplace')"
        :intro="__('Open your store and sell to thousands of customers. You keep shopping with the same account.')"
        :breadcrumbs="[__('My Account') => route('profile')]"
    />

    @if ($seller->exists)
        <section class="mx-auto mb-6 flex max-w-180 flex-col gap-4 rounded-[18px] border border-line bg-surface p-5.5 sm:flex-row sm:items-center">
            <span @class([
                'grid size-12 shrink-0 place-items-center rounded-xl text-lg',
                'bg-clay/15 text-clay' => $seller->status === SellerStatusEnum::PENDING,
                'bg-sage text-forest' => $seller->status === SellerStatusEnum::APPROVED,
                'bg-danger-light text-danger dark:bg-danger/20 dark:text-[#e59a96]' => in_array($seller->status, [SellerStatusEnum::REJECTED, SellerStatusEnum::SUSPENDED], true),
            ])>
                <i @class([
                    'fa-solid',
                    'fa-hourglass-half' => $seller->status === SellerStatusEnum::PENDING,
                    'fa-store' => $seller->status === SellerStatusEnum::APPROVED,
                    'fa-circle-xmark' => $seller->status === SellerStatusEnum::REJECTED,
                    'fa-ban' => $seller->status === SellerStatusEnum::SUSPENDED,
                ]) aria-hidden="true"></i>
            </span>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-bold">{{ $seller->name }}</h2>
                    <x-badge :variant="$seller->status->badgeVariant()">{{ $seller->status->label() }}</x-badge>
                </div>
                <p class="mt-1 text-xs leading-relaxed text-muted">
                    @switch($seller->status)
                        @case(SellerStatusEnum::PENDING)
                            @lang('Your application is being reviewed. We will notify you by email when it is finalized.')
                            @break
                        @case(SellerStatusEnum::APPROVED)
                            @lang('Your store is active. You can now start selling.')
                            @break
                        @case(SellerStatusEnum::REJECTED)
                            @lang('Your application was rejected. You can fix the information below and apply again.')
                            @break
                        @case(SellerStatusEnum::SUSPENDED)
                            @lang('Your store has been suspended. Please contact support.')
                            @break
                    @endswitch
                </p>
                @if ($latestReason && $seller->status->requiresReason())
                    <p class="mt-3 rounded-xl bg-page p-3 text-xs leading-relaxed">
                        <strong>@lang('Reason'):</strong> {{ $latestReason }}
                    </p>
                @endif
            </div>
        </section>
    @else
        <div class="mx-auto mb-6 grid max-w-180 gap-3 sm:grid-cols-3">
            <div class="rounded-[18px] border border-line bg-surface p-4">
                <i class="fa-solid fa-file-signature text-lg text-forest" aria-hidden="true"></i>
                <strong class="mt-3 block text-[13px]">@lang('1. Apply')</strong>
                <span class="mt-1 block text-[11px] leading-relaxed text-muted">@lang('Fill in your store and company details.')</span>
            </div>
            <div class="rounded-[18px] border border-line bg-surface p-4">
                <i class="fa-solid fa-user-check text-lg text-forest" aria-hidden="true"></i>
                <strong class="mt-3 block text-[13px]">@lang('2. Review')</strong>
                <span class="mt-1 block text-[11px] leading-relaxed text-muted">@lang('Our team reviews your application.')</span>
            </div>
            <div class="rounded-[18px] border border-line bg-surface p-4">
                <i class="fa-solid fa-store text-lg text-forest" aria-hidden="true"></i>
                <strong class="mt-3 block text-[13px]">@lang('3. Start selling')</strong>
                <span class="mt-1 block text-[11px] leading-relaxed text-muted">@lang('Once approved, your store goes live.')</span>
            </div>
        </div>
    @endif

    @if ($canSubmit)
        <x-admin.form-panel
            :title="__('Application form')"
            :description="__('Fields marked optional can be left empty. All other fields are required.')"
            icon="fa-store"
        >
            <form action="{{ route('seller-application.store') }}" method="POST" class="flex flex-col gap-7">
                @csrf

                <fieldset class="flex flex-col gap-4">
                    <legend class="mb-4 text-xs font-bold tracking-wider text-clay uppercase">@lang('Store')</legend>

                    <x-form.field :label="__('Store name')" for="seller-name" name="name" :hint="__('Shown to customers in the store.')">
                        <x-form.input id="seller-name" name="name" :value="old('name', $seller->name)" maxlength="100" required />
                    </x-form.field>

                    <x-form.field :label="__('Description')" for="seller-description" name="description" optional>
                        <x-form.textarea id="seller-description" name="description" maxlength="1000">{{ old('description', $seller->description) }}</x-form.textarea>
                    </x-form.field>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-form.field :label="__('Store email')" for="seller-email" name="email">
                            <x-form.input id="seller-email" name="email" type="email" :value="old('email', $seller->email)" maxlength="255" required />
                        </x-form.field>

                        <x-form.field :label="__('Phone')" for="seller-phone" name="phone">
                            <x-form.input id="seller-phone" name="phone" type="tel" :value="old('phone', $seller->phone)" maxlength="20" placeholder="0 (5xx) xxx xx xx" required />
                        </x-form.field>
                    </div>
                </fieldset>

                <fieldset class="flex flex-col gap-4">
                    <legend class="mb-4 text-xs font-bold tracking-wider text-clay uppercase">@lang('Company and billing')</legend>

                    <x-form.field :label="__('Company title')" for="seller-company-name" name="company_name" :hint="__('The official name on your tax certificate.')">
                        <x-form.input id="seller-company-name" name="company_name" :value="old('company_name', $seller->company_name)" maxlength="255" required />
                    </x-form.field>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-form.field :label="__('Tax number')" for="seller-tax-number" name="tax_number">
                            <x-form.input id="seller-tax-number" name="tax_number" inputmode="numeric" :value="old('tax_number', $seller->tax_number)" maxlength="11" required />
                        </x-form.field>

                        <x-form.field :label="__('Tax office')" for="seller-tax-office" name="tax_office">
                            <x-form.input id="seller-tax-office" name="tax_office" :value="old('tax_office', $seller->tax_office)" maxlength="100" required />
                        </x-form.field>
                    </div>

                    <x-form.field :label="__('IBAN')" for="seller-iban" name="iban" :hint="__('Your sales payments will be sent to this account.')">
                        <x-form.input id="seller-iban" name="iban" :value="old('iban', $seller->iban)" maxlength="32" placeholder="TR00 0000 0000 0000 0000 0000 00" required />
                    </x-form.field>
                </fieldset>

                <fieldset class="flex flex-col gap-4">
                    <legend class="mb-4 text-xs font-bold tracking-wider text-clay uppercase">@lang('Address')</legend>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-form.field :label="__('City')" for="seller-city" name="city">
                            <x-form.input id="seller-city" name="city" :value="old('city', $seller->city)" maxlength="100" required />
                        </x-form.field>

                        <x-form.field :label="__('District')" for="seller-district" name="district">
                            <x-form.input id="seller-district" name="district" :value="old('district', $seller->district)" maxlength="100" required />
                        </x-form.field>
                    </div>

                    <x-form.field :label="__('Address')" for="seller-address" name="address" :hint="__('Shipments and returns use this address.')">
                        <x-form.textarea id="seller-address" name="address" maxlength="1000" required>{{ old('address', $seller->address) }}</x-form.textarea>
                    </x-form.field>
                </fieldset>

                <x-admin.form-actions
                    class="mt-0"
                    :cancel="route('profile')"
                    :submit="$seller->exists ? __('Apply again') : __('Submit application')"
                    icon="fa-paper-plane"
                />
            </form>
        </x-admin.form-panel>
    @endif
@endsection
