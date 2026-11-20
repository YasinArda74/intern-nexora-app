<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f6f1">
    <title>Kategori düzenle · Nexora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans&family=Playfair+Display&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    @vite('resources/css/app.css')
</head>
<body class="account-page">
<header class="site-header">
    <div class="header-inner">
        <a href="/profile" class="brand" aria-label="Nexora ana sayfa">nexora<span>.</span></a>
        <a href="{{ route('profileCategories') }}" class="header-link">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kategorilere dön
        </a>
    </div>
</header>

<main>
    <nav class="breadcrumb" aria-label="İçerik yolu">
        <a href="/profile">Hesabım</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <a href="{{ route('profileCategories') }}">Kategori yönetimi</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>Kategori düzenle</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">Kategori yönetimi</p>
            <h1>Kategoriyi düzenle</h1>
            <p class="intro">{{ $category->name }} kategorisinin bilgilerini güncelle.</p>
            <p class="category-parent">URL adresi kategori adından otomatik oluşturulur: {{ $category->slug }}</p>
        </div>
    </header>

    <section class="panel edit-panel" aria-labelledby="edit-category-title">
        <div class="panel-heading">
            <span class="panel-icon"><i class="fa-solid fa-pen" aria-hidden="true"></i></span>
            <div>
                <h2 id="edit-category-title">Kategori bilgileri</h2>
                <p>Değişikliklerini kaydetmek için formu gönder.</p>
            </div>
        </div>

        <form action="{{ route('updateCategories', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-fields">
                <div class="field">
                    <label for="category-name">Kategori adı</label>
                    <input id="category-name" name="name" type="text" value="{{ old('name', $category->name) }}" required>
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                    @error('slug')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="category-parent">Üst kategori</label>
                    <select id="category-parent" name="parent_slug">
                        <option value="">Ana kategori</option>
                        @foreach ($parentCategories as $parentCategory)
                            <option value="{{ $parentCategory->slug }}" @selected(old('parent_slug', $category->parent?->slug) === $parentCategory->slug)>
                                {{ $parentCategory->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('parent_slug')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="category-description">Açıklama</label>
                    <textarea id="category-description" name="description">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="edit-actions">
                <a href="{{ route('profileCategories') }}" class="button button-secondary">Vazgeç</a>
                <button type="submit" class="button">
                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                    Değişiklikleri kaydet
                </button>
            </div>
        </form>
    </section>
</main>

<footer class="site-footer">© Nexora · Kategori yönetimi</footer>
</body>
</html>
