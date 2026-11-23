@extends('layouts.app')

@section('title', trans('Reset your password'))

@section('content')
    <section class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] border border-soft surface shadow-sm lg:grid-cols-[.9fr_1.1fr]">
        <div class="relative hidden min-h-[34rem] flex-col justify-between overflow-hidden bg-forest p-10 text-white lg:flex">
            <div class="absolute -right-20 -top-20 size-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-28 -left-20 size-80 rounded-full bg-white/5"></div>

            <a href="{{ route('home') }}" class="relative font-display text-3xl font-bold tracking-tight text-white">
                nexora<span class="text-sage">.</span>
            </a>

            <div class="relative max-w-sm">
                <p class="eyebrow text-sage">@lang('Your account is secure')</p>
                <h1 class="mt-4 font-display text-4xl leading-tight">@lang('Let us help you get back into your account.')</h1>
                <p class="mt-4 text-sm leading-7 text-white/75">@lang('Use your email address to receive password reset instructions.')</p>
            </div>

            <p class="relative text-xs text-white/60">@lang('Good choices, better living.')</p>
        </div>

        <div class="flex items-center px-6 py-10 sm:px-12 lg:px-14">
            <div class="mx-auto w-full max-w-md">
                <span class="grid size-14 place-items-center rounded-2xl bg-sage text-xl text-forest">
                    <i class="fa-solid fa-lock" aria-hidden="true"></i>
                </span>
                <p class="eyebrow mt-7 text-clay">@lang('Account recovery')</p>
                <h2 class="mt-3 font-display text-3xl sm:text-4xl">@lang('Forgot your password?')</h2>
                <p class="mt-3 text-sm leading-6 text-muted">@lang('Enter the email address linked to your account. We will send you the steps to reset your password.')</p>

                <form class="mt-8 flex flex-col gap-5" action="{{ route('password.email') }}" method="POST">
                    @csrf
                    <div class="flex flex-col gap-2">
                        <label for="reset-email" class="text-sm font-semibold">@lang('Email')</label>
                        <input id="reset-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="ornek@mail.com" class="form-field" required>
                        @error('email')
                            <p role="alert" class="text-sm text-clay">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full">
                        @lang('Send reset link')
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <a href="{{ route('login') }}" class="btn-outline mt-4 w-full border-soft text-ink">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    @lang('Back to sign in')
                </a>
            </div>
        </div>
    </section>
@endsection
