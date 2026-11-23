@extends('layouts.app')

@section('title', trans('Sign up'))

@section('content')
    <section class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] border border-soft surface shadow-sm lg:grid-cols-[.85fr_1.15fr]">
        <div class="relative hidden min-h-[42rem] flex-col justify-between overflow-hidden bg-forest p-10 text-white lg:flex">
            <div class="absolute -right-20 -top-20 size-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-28 -left-20 size-80 rounded-full bg-white/5"></div>

            <a href="{{ route('home') }}" class="relative font-display text-3xl font-bold tracking-tight text-white">
                {{ config('app.name') }}<span class="text-sage">.</span>
            </a>

            <div class="relative max-w-sm">
                <p class="eyebrow text-sage">@lang('Join Nexora')</p>
                <h1 class="mt-4 font-display text-4xl leading-tight">@lang('Discoveries that make you feel good start here.')</h1>
                <p class="mt-4 text-sm leading-7 text-white/75">@lang('Little discoveries, carefully selected products, and a lovely shopping experience.')</p>
            </div>

            <p class="relative text-xs text-white/60">@lang('Good choices, better living.')</p>
        </div>

        <div class="flex items-center px-6 py-10 sm:px-12 lg:px-14">
            <div class="mx-auto w-full max-w-md">
                <p class="eyebrow text-clay">@lang('Create a new account')</p>
                <h2 class="mt-3 font-display text-3xl sm:text-4xl">@lang('Join us')</h2>
                <p class="mt-3 text-sm leading-6 text-muted">@lang('Share your details for a personalized Nexora experience.')</p>

                <form class="mt-8 flex flex-col gap-4" action="{{route('register')}}" method="POST">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <label for="register-first-name" class="text-sm font-semibold">@lang('First name')</label>
                            <input id="first_name" name="first_name" type="text" autocomplete="given-name" placeholder="@lang('Your first name')" class="form-field">
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="register-last-name" class="text-sm font-semibold">@lang('Last name')</label>
                            <input id="last_name" name="last_name" type="text" autocomplete="family-name" placeholder="@lang('Your last name')" class="form-field">
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="register-username" class="text-sm font-semibold">@lang('Username')</label>
                        <input id="username" name="username" type="text" autocomplete="username" placeholder="@lang('Your username')" class="form-field">
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="register-email" class="text-sm font-semibold">@lang('Email')</label>
                        <input id="email" name="email" type="email" autocomplete="email" placeholder="ornek@mail.com" class="form-field">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <label for="register-password" class="text-sm font-semibold">@lang('Password')</label>
                            <input id="password" name="password" type="password" placeholder="@lang('Create your password')" class="form-field">
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="register-password-repeat" class="text-sm font-semibold">@lang('Confirm password')</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="@lang('Confirm your password')" class="form-field">
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="register-gender" class="text-sm font-semibold">@lang('Gender')</label>
                        <select id="gender" name="gender" class="form-field">
                            <option value="" selected disabled>@lang('Select')</option>

                            @foreach(\App\Enums\GenderEnum::options() as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn-primary mt-2 w-full">@lang('Sign up') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                </form>

                <p class="mt-7 text-center text-sm text-muted">
                    @lang('Already have an account?')
                    <a href="{{ route('login') }}" class="font-semibold text-forest underline decoration-forest/30 underline-offset-4 transition hover:text-clay">@lang('Sign in')</a>
                </p>
            </div>
        </div>
    </section>
@endsection
