@php use App\Enums\GenderEnum; @endphp
@extends('layouts.app')

@section('title', trans('My personal information'))

@php
    $initials = mb_strtoupper(mb_substr($user->first_name, 0, 1).mb_substr($user->last_name, 0, 1));
    $selectedGender = old('gender', $user->gender->value);
@endphp

@section('content')
    <x-admin.page-header
        :title="trans('My personal information')"
        :eyebrow="trans('Your personal space')"
        :intro="trans('Update your name, gender and sign-in details here.')"
        :breadcrumbs="[trans('My Account') => route('profile')]"
    />

    <div class="grid items-start gap-6 lg:grid-cols-[320px_minmax(0,1fr)]">
        <aside class="relative overflow-hidden rounded-[22px] bg-forest p-6 text-white lg:sticky lg:top-6"
               aria-label="@lang('Account summary')">
            <div class="absolute -right-16 -top-16 size-52 rounded-full border border-white/10"
                 aria-hidden="true"></div>
            <div class="absolute -bottom-24 -left-16 size-60 rounded-full bg-white/5" aria-hidden="true"></div>

            <div class="relative">
                <span
                    class="grid size-20 place-items-center rounded-full bg-sage font-display text-3xl font-semibold text-forest">{{ $initials }}</span>

                <p class="mt-5 font-display text-2xl leading-tight break-words">{{ $user->first_name }} {{ $user->last_name }}</p>
                <p class="mt-1 text-sm text-sage break-all">&#64;{{ $user->username }}</p>

                <dl class="mt-6 flex flex-col gap-3 border-t border-white/15 pt-5 text-sm">
                    <div class="flex items-center gap-3">
                        <dt><i class="fa-regular fa-envelope w-4 text-center text-sage" aria-hidden="true"></i><span
                                class="sr-only">@lang('Email')</span></dt>
                        <dd class="min-w-0 break-all text-white/85">{{ $user->email }}</dd>
                    </div>
                    <div class="flex items-center gap-3">
                        <dt><i class="fa-regular fa-user w-4 text-center text-sage" aria-hidden="true"></i><span
                                class="sr-only">@lang('Gender')</span></dt>
                        <dd class="text-white/85">{{ $user->gender->label() }}</dd>
                    </div>
                    <div class="flex items-center gap-3">
                        <dt><i class="fa-regular fa-calendar w-4 text-center text-sage" aria-hidden="true"></i><span
                                class="sr-only">@lang('Member since')</span></dt>
                        <dd class="text-white/85">@lang('Member since :date', ['date' => $user->created_at->translatedFormat('F Y')])</dd>
                    </div>
                </dl>
            </div>
        </aside>

        <form action="{{ route('profile.update') }}" method="POST"
              class="rounded-[18px] border border-line bg-surface p-5.5 sm:p-7">
            @csrf
            @method('PUT')

            <section aria-labelledby="profile-about-title">
                <h2 id="profile-about-title" class="text-base font-bold">@lang('How should we address you?')</h2>
                <p class="mt-1 text-xs text-muted">@lang('Your name appears on your orders and invoices.')</p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <x-form.field :label="trans('First name')" for="profile-first-name" name="first_name">
                        <x-form.input id="profile-first-name" name="first_name"
                                      :value="old('first_name', $user->first_name)" maxlength="255"
                                      autocomplete="given-name" required/>
                    </x-form.field>

                    <x-form.field :label="trans('Last name')" for="profile-last-name" name="last_name">
                        <x-form.input id="profile-last-name" name="last_name"
                                      :value="old('last_name', $user->last_name)" maxlength="255"
                                      autocomplete="family-name" required/>
                    </x-form.field>
                </div>

                <fieldset class="mt-4">
                    <legend class="text-sm font-semibold">@lang('Gender')</legend>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach (GenderEnum::options() as $value => $label)
                            <label
                                class="cursor-pointer rounded-full border border-line px-4 py-2 text-[13px] font-semibold text-muted transition hover:border-forest hover:text-forest has-checked:border-forest has-checked:bg-forest has-checked:text-white has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-forest dark:has-checked:bg-[#93aa91] dark:has-checked:text-ink">
                                <input type="radio" name="gender" value="{{ $value }}" class="sr-only"
                                       @checked($selectedGender === $value) required>
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    <x-form.error name="gender" class="mt-2"/>
                </fieldset>
            </section>

            <section class="mt-8 border-t border-line pt-7" aria-labelledby="profile-sign-in-title">
                <h2 id="profile-sign-in-title" class="text-base font-bold">@lang('Sign-in details')</h2>
                <p class="mt-1 text-xs text-muted">@lang('You sign in with your username, and order updates go to your email.')</p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <x-form.field :label="trans('Username')" for="profile-username" name="username">
                        <div class="relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-sm text-muted"
                                aria-hidden="true">&#64;</span>
                            <x-form.input id="profile-username" name="username" class="pl-8"
                                          :value="old('username', $user->username)" maxlength="255"
                                          autocomplete="username" required/>
                        </div>
                    </x-form.field>

                    <x-form.field :label="trans('Email')" for="profile-email" name="email">
                        <x-form.input id="profile-email" name="email" type="email" :value="old('email', $user->email)"
                                      maxlength="255" autocomplete="email" required/>
                    </x-form.field>
                </div>

                <div class="mt-5 flex gap-3 rounded-2xl border border-clay/40 bg-clay/8 p-4">
                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-clay/15 text-clay">
                        <i class="fa-solid fa-lock text-sm" aria-hidden="true"></i>
                    </span>
                    <x-form.field class="min-w-0 flex-1" :label="trans('Current password')"
                                  for="profile-current-password" name="current_password"
                                  :hint="trans('Only needed if you change your username or email.')" optional>
                        <x-form.input id="profile-current-password" name="current_password" type="password"
                                      autocomplete="current-password"/>
                    </x-form.field>
                </div>
            </section>

            <x-admin.form-actions class="mt-8" :cancel="route('profile')" :submit="trans('Save changes')"/>
        </form>
    </div>
@endsection
