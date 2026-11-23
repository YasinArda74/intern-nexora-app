@extends('layouts.app')

@section('title', trans('Sign in'))

@section('content')
    <section class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] border border-soft surface shadow-sm lg:grid-cols-[.9fr_1.1fr]">
        <div class="relative hidden min-h-[34rem] flex-col justify-between overflow-hidden bg-forest p-10 text-white lg:flex">
            <div class="absolute -right-20 -top-20 size-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-28 -left-20 size-80 rounded-full bg-white/5"></div>

            <a href="{{ route('home') }}" class="relative font-display text-3xl font-bold tracking-tight text-white">
                nexora<span class="text-sage">.</span>
            </a>

            <div class="relative max-w-sm">
                <p class="eyebrow text-sage">@lang('Welcome back')</p>
                <h1 class="mt-4 font-display text-4xl leading-tight">@lang('Pick up where you left off with great finds.')</h1>
                <p class="mt-4 text-sm leading-7 text-white/75">@lang('Your personalized picks and favorites are just a click away.')</p>
            </div>

            <p class="relative text-xs text-white/60">@lang('Good choices, better living.')</p>
        </div>

        <div class="flex items-center px-6 py-10 sm:px-12 lg:px-14">
            <div class="mx-auto w-full max-w-md">
                <p class="eyebrow text-clay">@lang('Access your account')</p>
                <h2 class="mt-3 font-display text-3xl sm:text-4xl">@lang('Sign in')</h2>
                <p class="mt-3 text-sm leading-6 text-muted">@lang('Enter your details to continue your Nexora experience.')</p>

                <form class="mt-8 flex flex-col gap-5" action="{{route('login')}}" method="POST">
                    @csrf
                    <div class="flex flex-col gap-2">
                        <label for="username" class="text-sm font-semibold">@lang('Username')</label>
                        <input id="username" name="username" autocomplete="username" placeholder="@lang('example:ahmet31')" class="form-field" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-3">
                            <label for="password" class="text-sm font-semibold">@lang('Password')</label>
                            <a href="{{ route('password.request') }}" class="text-xs font-medium text-muted transition hover:text-forest">@lang('Forgot your password?')</a>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="@lang('Enter your password')" class="form-field" required>
                    </div>

                    <label class="flex items-center gap-2.5 text-sm text-muted">
                        <input type="checkbox" name="remember" class="size-4 accent-forest">
                        @lang('Remember me')
                    </label>

                    <button type="submit" class="btn-primary w-full">@lang('Sign in') <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                </form>

                <p class="mt-7 text-center text-sm text-muted">
                    @lang('New to Nexora?')
                    <a href="{{ route('register') }}" class="font-semibold text-forest underline decoration-forest/30 underline-offset-4 transition hover:text-clay">@lang('Sign up')</a>
                </p>
            </div>
        </div>
    </section>
@endsection
