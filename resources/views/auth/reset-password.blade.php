@extends('layouts.app')

@section('title', 'Yeni şifre belirle')

@section('content')
    <section class="mx-auto grid max-w-5xl overflow-hidden rounded-[2rem] border border-soft surface shadow-sm lg:grid-cols-[.9fr_1.1fr]">
        <div class="relative hidden min-h-[34rem] flex-col justify-between overflow-hidden bg-forest p-10 text-white lg:flex">
            <div class="absolute -right-20 -top-20 size-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-28 -left-20 size-80 rounded-full bg-white/5"></div>

            <a href="{{ route('home') }}" class="relative font-display text-3xl font-bold tracking-tight text-white">
                nexora<span class="text-sage">.</span>
            </a>

            <div class="relative max-w-sm">
                <p class="eyebrow text-sage">Güvenli hesap</p>
                <h1 class="mt-4 font-display text-4xl leading-tight">Yeni şifreni belirle.</h1>
                <p class="mt-4 text-sm leading-7 text-white/75">Hesabını korumak için tahmin edilmesi zor, sana özel bir şifre seç.</p>
            </div>

            <p class="relative text-xs text-white/60">İyi seçimler, güzel yaşamlar.</p>
        </div>

        <div class="flex items-center px-6 py-10 sm:px-12 lg:px-14">
            <div class="mx-auto w-full max-w-md">
                <span class="grid size-14 place-items-center rounded-2xl bg-sage text-xl text-forest">
                    <i class="fa-solid fa-key" aria-hidden="true"></i>
                </span>
                <p class="eyebrow mt-7 text-clay">Şifre yenileme</p>
                <h2 class="mt-3 font-display text-3xl sm:text-4xl">Yeni şifre oluştur</h2>
                <p class="mt-3 text-sm leading-6 text-muted">Devam etmek için e-posta adresini ve yeni şifreni gir.</p>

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
                        <label for="reset-email" class="text-sm font-semibold">E-posta</label>
                        <input id="reset-email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" placeholder="ornek@mail.com" class="form-field" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="reset-password" class="text-sm font-semibold">Yeni şifre</label>
                        <input id="reset-password" name="password" type="password" autocomplete="new-password" placeholder="En az 8 karakter" class="form-field" required>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="reset-password-confirmation" class="text-sm font-semibold">Yeni şifre tekrarı</label>
                        <input id="reset-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Yeni şifreni tekrar gir" class="form-field" required>
                    </div>

                    <button type="submit" class="btn-primary w-full">
                        Şifremi yenile
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-muted">
                    Şifreni hatırladın mı?
                    <a href="{{ route('login') }}" class="font-semibold text-forest underline decoration-forest/30 underline-offset-4 transition hover:text-clay">Giriş yap</a>
                </p>
            </div>
        </div>
    </section>
@endsection
