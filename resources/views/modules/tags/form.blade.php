@extends('layouts.app')

@section('title', $tag->exists ? 'Etiket düzenle' : 'Yeni etiket')

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="İçerik yolu">
        <a href="{{ route('profile') }}">Hesabım</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('management.index') }}">Yönetim Paneli</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('management.tags.index') }}">Etiket yönetimi</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>{{ $tag->exists ? 'Etiket düzenle' : 'Yeni etiket' }}</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">Etiket yönetimi</p>
            <h1>{{ $tag->exists ? 'Etiketi düzenle' : 'Yeni etiket' }}</h1>
            <p class="intro">Etiket adı Türkçe ve İngilizce görünümde aynı kullanılır.</p>
        </div>
    </header>

    <section class="panel edit-panel" aria-labelledby="edit-tag-title">
        <div class="panel-heading">
            <span class="panel-icon"><i class="fa-solid {{ $tag->exists ? 'fa-pen' : 'fa-plus' }}" aria-hidden="true"></i></span>
            <div>
                <h2 id="edit-tag-title">Etiket bilgileri</h2>
                <p>{{ $tag->exists ? 'Değişiklikleri kaydetmek için formu gönder.' : 'Yeni etiketi kaydetmek için formu gönder.' }}</p>
            </div>
        </div>

        <form action="{{ $tag->exists ? route('management.tags.update', $tag) : route('management.tags.store') }}" method="POST">
            @csrf
            @if ($tag->exists)
                @method('PUT')
            @endif

            <div class="form-fields">
                <div class="field">
                    <label for="tag-name">Etiket adı</label>
                    <input
                        id="tag-name"
                        name="name"
                        type="text"
                        value="{{ old('name', $tag->exists ? ($tag->getTranslation('name', 'tr', false) ?: $tag->getTranslation('name', 'en', false)) : '') }}"
                        maxlength="100"
                        required
                    >
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="edit-actions">
                <a href="{{ route('management.tags.index') }}" class="button button-secondary">Vazgeç</a>
                <button type="submit" class="button">
                    <i class="fa-solid {{ $tag->exists ? 'fa-check' : 'fa-plus' }}" aria-hidden="true"></i>
                    {{ $tag->exists ? 'Değişiklikleri kaydet' : 'Etiket oluştur' }}
                </button>
            </div>
        </form>
    </section>
@endsection
