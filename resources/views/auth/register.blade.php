@extends('layouts.app')

@section('title', trans('Sign up'))

@section('content')
    <section class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] border border-line bg-surface shadow-sm lg:grid-cols-[.85fr_1.15fr]">
        <div class="relative hidden min-h-[42rem] flex-col justify-between overflow-hidden bg-forest p-10 text-white lg:flex">
            <div class="absolute -right-20 -top-20 size-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-28 -left-20 size-80 rounded-full bg-white/5"></div>

            <a href="{{ route('home') }}" class="relative font-display text-3xl font-bold tracking-tight text-white">
                {{ config('app.name') }}<span class="text-sage">.</span>
            </a>

            <div class="relative max-w-sm">
                <x-eyebrow class="text-sage">@lang('Join Nexora')</x-eyebrow>
                <h1 class="mt-4 font-display text-4xl leading-tight">@lang('Discoveries that make you feel good start here.')</h1>
                <p class="mt-4 text-sm leading-7 text-white/75">@lang('Little discoveries, carefully selected products, and a lovely shopping experience.')</p>
            </div>

            <p class="relative text-xs text-white/60">@lang('Good choices, better living.')</p>
        </div>

        <div class="flex items-center px-6 py-10 sm:px-12 lg:px-14">
            <div class="mx-auto w-full max-w-md">
                <x-eyebrow class="text-clay">@lang('Create a new account')</x-eyebrow>
                <h2 class="mt-3 font-display text-3xl sm:text-4xl">@lang('Join us')</h2>
                <p class="mt-3 text-sm leading-6 text-muted">@lang('Share your details for a personalized Nexora experience.')</p>

                <form class="mt-8 flex flex-col gap-4" action="{{route('register')}}" method="POST">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <label for="first_name" class="text-sm font-semibold">@lang('First name')</label>
                            <x-form.input id="first_name" name="first_name" type="text" autocomplete="given-name" :placeholder="__('Your first name')" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="last_name" class="text-sm font-semibold">@lang('Last name')</label>
                            <x-form.input id="last_name" name="last_name" type="text" autocomplete="family-name" :placeholder="__('Your last name')" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="username" class="text-sm font-semibold">@lang('Username')</label>
                        <x-form.input id="username" name="username" type="text" autocomplete="username" :placeholder="__('Your username')" />
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-sm font-semibold">@lang('Email')</label>
                        <x-form.input id="email" name="email" type="email" autocomplete="email" placeholder="ornek@mail.com" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <label for="password" class="text-sm font-semibold">@lang('Password')</label>
                            <x-form.input id="password" name="password" type="password" :placeholder="__('Create your password')" />
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="password_confirmation" class="text-sm font-semibold">@lang('Confirm password')</label>
                            <x-form.input id="password_confirmation" name="password_confirmation" type="password" :placeholder="__('Confirm your password')" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="gender" class="text-sm font-semibold">@lang('Gender')</label>
                        <x-form.select id="gender" name="gender">
                            <option value="" selected disabled>@lang('Select')</option>

                            @foreach(\App\Enums\GenderEnum::options() as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </x-form.select>
                    </div>

                    <x-button type="submit" size="lg" class="mt-2 w-full">@lang('Sign up') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></x-button>
                </form>

                <p class="mt-7 text-center text-sm text-muted">
                    @lang('Already have an account?')
                    <a href="{{ route('login') }}" class="font-semibold text-forest underline decoration-forest/30 underline-offset-4 transition hover:text-clay">@lang('Sign in')</a>
                </p>
            </div>
        </div>
    </section>
@endsection
