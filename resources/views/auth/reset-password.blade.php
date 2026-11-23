@extends('layouts.app')

@section('title', trans('Set a new password'))

@section('content')
    <section class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] border border-soft surface shadow-sm lg:grid-cols-[.9fr_1.1fr]">
        <div class="relative hidden min-h-[34rem] flex-col justify-between overflow-hidden bg-forest p-10 text-white lg:flex">
            <div class="absolute -right-20 -top-20 size-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-28 -left-20 size-80 rounded-full bg-white/5"></div>

            <a href="{{ route('home') }}" class="relative font-display text-3xl font-bold tracking-tight text-white">
                nexora<span class="text-sage">.</span>
            </a>

            <div class="relative max-w-sm">
                <p class="eyebrow text-sage">@lang('Secure account')</p>
                <h1 class="mt-4 font-display text-4xl leading-tight">@lang('Set your new password.')</h1>
                <p class="mt-4 text-sm leading-7 text-white/75">@lang('Choose a unique, hard-to-guess password to protect your account.')</p>
            </div>

            <p class="relative text-xs text-white/60">@lang('Good choices, better living.')</p>
        </div>

        <div class="flex items-center px-6 py-10 sm:px-12 lg:px-14">
            <div class="mx-auto w-full max-w-md">
                <span class="grid size-14 place-items-center rounded-2xl bg-sage text-xl text-forest">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                </span>
                <p class="eyebrow mt-7 text-clay">@lang('Password reset')</p>
                <h2 class="mt-3 font-display text-3xl sm:text-4xl">@lang('Create a new password')</h2>
                <p class="mt-3 text-sm leading-6 text-muted">@lang('Enter your email address and new password to continue.')</p>

                @if ($errors->any())
                    <div role="alert" class="mt-5 rounded-xl border border-clay/30 bg-clay/10 px-4 py-3 text-sm text-clay">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form class="mt-8 flex flex-col gap-5" action="{{ route('password.update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="flex flex-col gap-2">
                        <label for="reset-email" class="text-sm font-semibold">@lang('Email')</label>
                        <input id="reset-email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" placeholder="ornek@mail.com" class="form-field" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="reset-password" class="text-sm font-semibold">@lang('New password')</label>
                        <input id="reset-password" name="password" type="password" autocomplete="new-password" placeholder="@lang('At least 8 characters')" class="form-field" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="reset-password-confirmation" class="text-sm font-semibold">@lang('Confirm new password')</label>
                        <input id="reset-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="@lang('Enter your new password again')" class="form-field" required>
                    </div>

                    <button type="submit" class="btn-primary w-full">
                        @lang('Reset password')
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-muted">
                    @lang('Remember your password?')
                    <a href="{{ route('login') }}" class="font-semibold text-forest underline decoration-forest/30 underline-offset-4 transition hover:text-clay">@lang('Sign in')</a>
                </p>
            </div>
        </div>
    </section>
@endsection
