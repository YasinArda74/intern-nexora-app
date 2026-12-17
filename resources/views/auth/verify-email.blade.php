@extends('layouts.app')

@section('title', trans('Verify your email'))

@section('content')
    <section class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] border border-line bg-surface shadow-sm lg:grid-cols-[.9fr_1.1fr]">
        <div class="relative hidden min-h-[34rem] flex-col justify-between overflow-hidden bg-forest p-10 text-white lg:flex">
            <div class="absolute -right-20 -top-20 size-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-28 -left-20 size-80 rounded-full bg-white/5"></div>

            <a href="{{ route('home') }}" class="relative font-display text-3xl font-bold tracking-tight text-white">
                nexora<span class="text-sage">.</span>
            </a>

            <div class="relative max-w-sm">
                <x-eyebrow class="text-sage">@lang('Your account is secure')</x-eyebrow>
                <h1 class="mt-4 font-display text-4xl leading-tight">@lang('One last step to complete your membership.')</h1>
                <p class="mt-4 text-sm leading-7 text-white/75">@lang('You can browse the store freely. Your cart, orders and seller application open after verification.')</p>
            </div>

            <p class="relative text-xs text-white/60">@lang('Good choices, better living.')</p>
        </div>

        <div class="flex items-center px-6 py-10 sm:px-12 lg:px-14">
            <div class="mx-auto w-full max-w-md">
                <span class="grid size-14 place-items-center rounded-2xl bg-sage text-xl text-forest">
                    <i class="fa-solid fa-envelope-circle-check" aria-hidden="true"></i>
                </span>
                <x-eyebrow class="mt-7 text-clay">@lang('Email verification')</x-eyebrow>
                <h2 class="mt-3 font-display text-3xl sm:text-4xl">@lang('Check your inbox')</h2>
                <p class="mt-3 text-sm leading-6 text-muted">@lang('We sent a verification link to :email. Click the link to verify your account.', ['email' => Auth::user()->email])</p>

                <form class="mt-8" action="{{ route('verification.send') }}" method="POST">
                    @csrf
                    <x-button type="submit" size="lg" class="w-full">
                        @lang('Resend verification email')
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </x-button>
                </form>

                <x-button :href="route('home')" variant="secondary" size="lg" class="mt-4 w-full">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    @lang('Continue shopping')
                </x-button>
            </div>
        </div>
    </section>
@endsection
