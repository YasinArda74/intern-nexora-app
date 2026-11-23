@extends('layouts.app')

@section('title', 'Kategori yönetimi')

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="İçerik yolu">
        <a href="{{route('profile')}}">Hesabım</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{route('profile.management.index')}}">Yönetim Paneli</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>Kategori yönetimi</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">Mağaza düzeni</p>
            <h1>Kategori yönetimi</h1>
        </div>
    </header>

    <section class="import-bar" aria-labelledby="import-category-title">
        <div class="import-bar-intro">
            <span class="panel-icon"><i class="fa-solid fa-file-import" aria-hidden="true"></i></span>
            <div>
                <h2 id="import-category-title">Excel'den aktar</h2>
                <p><code>name</code> ve <code>description</code> sütunları yeterli. Slug adından oluşur.</p>
            </div>
        </div>

        <form class="import-bar-form" action="{{ route('profile.categories.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <a href="{{ route('profile.categories.download.sample_excel') }}" class="button button-secondary">
                <i class="fa-solid fa-download" aria-hidden="true"></i>
                Örnek
            </a>
            <div class="field">
                <label class="sr-only" for="category-import-file">Excel dosyası</label>
                <input id="category-import-file" name="file" type="file" accept=".xlsx,.xls" required>
            </div>
            <button type="submit" class="button">
                <i class="fa-solid fa-file-import" aria-hidden="true"></i>
                İçe aktar
            </button>
        </form>
    </section>

    <section aria-labelledby="category-list-title">
        <div class="list-heading">
            <div>
                <h2 id="category-list-title">Mevcut kategoriler</h2>
                <p>Alt kategorisi olan satırlar kapalı durur. Görmek için satırı aç.</p>
            </div>
            <a href="{{ route('profile.categories.create') }}" class="button button-compact">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                Yeni kategori
            </a>
        </div>

        <div class="category-tree" id="category-list">
            @forelse ($categories as $category)
                @include('partials.category-branch', [
                    'category' => $category,
                    'lineage' => [],
                ])
            @empty
                @if ($categoryCount > 0)
                    <p class="empty-state">Kategoriler bir döngü oluşturduğu için ana kategori bulunamadı. Üst kategori bağlantısını düzenle.</p>
                @else
                    <p class="empty-state">Henüz kategori eklenmemiş. İlk kategorini Yeni kategori düğmesinden ekleyebilirsin.</p>
                @endif
            @endforelse
        </div>

        {{ $categories->links('partials.category-pagination') }}
    </section>
@endsection
