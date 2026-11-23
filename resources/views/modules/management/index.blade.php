@extends('layouts.app')

@section('title', 'Yönetim Paneli')

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="İçerik yolu">
        <a href="{{ route('profile') }}">Hesabım</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>Yönetim Paneli</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">Mağaza düzeni</p>
            <h1>Yönetim Paneli</h1>
            <p class="intro">Kategori ve etiket işlemlerini buradan yönet.</p>
        </div>
    </header>

    <div class="shortcut-grid">
        <a href="{{ route('profile.categories.index') }}" class="shortcut-card">
            <i class="fa-solid fa-folder-tree shortcut-icon" aria-hidden="true"></i>
            <strong>Kategori yönetimi</strong>
            <span>Kategorileri ekle, düzenle ve içe aktar.</span>
            <small>Yönet <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
        </a>

        <a href="{{ route('profile.tags.index') }}" class="shortcut-card">
            <i class="fa-solid fa-tags shortcut-icon" aria-hidden="true"></i>
            <strong>Etiket yönetimi</strong>
            <span>Etiket oluştur, düzenle ve sil.</span>
            <small>Yönet <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></small>
        </a>
    </div>
@endsection
