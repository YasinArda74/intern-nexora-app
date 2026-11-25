@extends('layouts.app')

@section('title', 'Etiket yönetimi')

@section('body-class', 'min-h-screen account-page')

@section('content')
    <nav class="breadcrumb" aria-label="İçerik yolu">
        <a href="{{ route('profile') }}">Hesabım</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('management.index') }}">Yönetim Paneli</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>Etiket yönetimi</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">Mağaza düzeni</p>
            <h1>Etiket yönetimi</h1>
        </div>
        <a href="{{ route('management.tags.create') }}" class="button">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            Yeni etiket
        </a>
    </header>

    <section class="import-bar" aria-labelledby="import-tag-title">
        <div class="import-bar-intro">
            <span class="panel-icon"><i class="fa-solid fa-file-import" aria-hidden="true"></i></span>
            <div>
                <h2 id="import-tag-title">@lang('Import from Excel')</h2>
                <p>Excel'de yalnızca <strong>name</strong> sütunu yeterlidir.</p>
            </div>
        </div>

        <form class="import-bar-form" action="{{ route('management.tags.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <a href="{{ route('management.tags.download.sample_excel') }}" class="button button-secondary">
                <i class="fa-solid fa-download" aria-hidden="true"></i>
                @lang('Sample')
            </a>
            <div class="field">
                <label class="sr-only" for="tag-import-file">@lang('Excel file')</label>
                <input id="tag-import-file" name="file" type="file" accept=".xlsx,.xls" required>
            </div>
            <button type="submit" class="button">
                <i class="fa-solid fa-file-import" aria-hidden="true"></i>
                @lang('Import')
            </button>
        </form>
    </section>

    <div class="list-heading">
        <div>
            <h2>Etiketler</h2>
            <p>Etiket adları Türkçe ve İngilizce görünümde aynı kullanılır.</p>
        </div>
        <span class="count-badge">{{ $tags->total() }} etiket</span>
    </div>

    <div class="category-tree">
        @forelse ($tags as $tag)
            <div class="category-branch">
                <div class="category-row" data-depth="0" style="--depth: 0">
                    <span class="category-toggle is-static" aria-hidden="true"></span>
                    <div class="category-row-main">
                        <span class="category-mark">
                            <i class="fa-solid fa-hashtag" aria-hidden="true"></i>
                        </span>
                        <span class="category-summary">
                            <span class="category-name">{{ $tag->name }}</span>
                            <span class="category-parent">{{ $tag->slug }}</span>
                        </span>
                    </div>
                    <div class="category-actions">
                        <a href="{{ route('management.tags.edit', $tag) }}" class="icon-button" aria-label="{{ $tag->name }} etiketini düzenle">
                            <i class="fa-solid fa-pen" aria-hidden="true"></i>
                        </a>
                        <form
                            action="{{ route('management.tags.destroy', $tag) }}"
                            method="POST"
                            data-confirm="{{ $tag->name }} etiketini silmek istediğinize emin misiniz?"
                            data-confirm-title="Etiketi sil"
                            data-confirm-accept="Sil"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-button danger" aria-label="{{ $tag->name }} etiketini sil">
                                <i class="fa-solid fa-trash" aria-hidden="true"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="empty-state">Henüz etiket eklenmemiş. İlk etiketi oluşturmak için Yeni etiket düğmesini kullan.</p>
        @endforelse
    </div>

    {{ $tags->links('partials.tag-pagination') }}
@endsection
