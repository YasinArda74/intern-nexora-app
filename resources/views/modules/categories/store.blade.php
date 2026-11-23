@extends('layouts.app')

@section('title', $category->exists ? 'Kategori düzenle' : 'Yeni kategori')

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="İçerik yolu">
        <a href="/profile">Hesabım</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('profile.categories.index') }}">Kategori yönetimi</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>{{ $category->exists ? 'Kategori düzenle' : 'Yeni kategori' }}</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">Kategori yönetimi</p>
            <h1>{{ $category->exists ? 'Kategoriyi düzenle' : 'Yeni kategori' }}</h1>
            @if ($category->exists)
                <p class="intro">{{ $category->name }} kategorisinin bilgilerini güncelle.</p>
                <p class="category-parent">URL adresi kategori adından otomatik oluşturulur: {{ $category->slug }}</p>
            @else
                <p class="intro">Kategori bilgilerini doldur. URL adresi adından otomatik oluşur.</p>
            @endif
        </div>
    </header>

    <section class="panel edit-panel" aria-labelledby="edit-category-title">
        <div class="panel-heading">
            <span class="panel-icon"><i class="fa-solid {{ $category->exists ? 'fa-pen' : 'fa-plus' }}" aria-hidden="true"></i></span>
            <div>
                <h2 id="edit-category-title">Kategori bilgileri</h2>
                <p>{{ $category->exists ? 'Değişikliklerini kaydetmek için formu gönder.' : 'Yeni kategoriyi kaydetmek için formu gönder.' }}</p>
            </div>
        </div>

        <form action="{{ $category->exists ? route('profile.categories.update', $category) : route('profile.categories.index') }}" method="POST">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <div class="form-fields">
                <div class="field">
                    <label for="category-name">Kategori adı</label>
                    <input id="category-name" name="name" type="text" value="{{ old('name', $category->name) }}" placeholder="Örn. Ev &amp; Yaşam">
                    @error('name')
                    <span class="field-error">{{ $message }}</span>
                    @enderror
                    @error('slug')
                    <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                @php
                    $selectedParentSlugs = session()->hasOldInput()
                        ? array_values(array_filter((array) old('parent_slugs', []), fn (mixed $slug): bool => is_string($slug)))
                        : ($category->exists ? $category->parents->pluck('slug')->all() : []);
                @endphp

                <div class="field">
                    <label for="category-parents">Üst kategoriler</label>
                    <p class="field-hint">Yazdıkça eşleşen kategoriler listelenir. Hiçbiri seçilmezse bu kayıt ana kategori olur.</p>
                    @if ($parentCategories->isEmpty())
                        <p class="parent-options-empty">Seçilebilecek başka kategori yok.</p>
                    @else
                        <select id="category-parents" name="parent_slugs[]" multiple data-tom-select='{"searchAsYouType":true}' placeholder="Üst kategori ara">
                            @foreach ($parentCategories as $parentCategory)
                                <option value="{{ $parentCategory->slug }}" @selected(in_array($parentCategory->slug, $selectedParentSlugs, true))>
                                    {{ $parentCategory->name }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                    @error('parent_slugs')
                    <span class="field-error">{{ $message }}</span>
                    @enderror
                    @foreach ($errors->get('parent_slugs.*') as $messages)
                        @foreach ($messages as $message)
                            <span class="field-error">{{ $message }}</span>
                        @endforeach
                    @endforeach
                </div>

                <div class="field">
                    <label for="category-description">Açıklama</label>
                    <textarea id="category-description" name="description" placeholder="Bu kategorideki ürünleri kısaca tanımla.">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                    <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="edit-actions">
                <a href="{{ route('profile.categories.index') }}" class="button button-secondary">Vazgeç</a>
                <button type="submit" class="button">
                    <i class="fa-solid {{ $category->exists ? 'fa-check' : 'fa-plus' }}" aria-hidden="true"></i>
                    {{ $category->exists ? 'Değişiklikleri kaydet' : 'Kategori ekle' }}
                </button>
            </div>
        </form>
    </section>
@endsection
