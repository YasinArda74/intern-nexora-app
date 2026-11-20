<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f6f1">
    <title>Kategori yönetimi · Nexora</title>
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
        <a href="/profile" class="header-link"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Profile dön</a>
    </div>
</header>

<main>
    <nav class="breadcrumb" aria-label="İçerik yolu">
        <a href="/profile">Hesabım</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <strong>Kategori yönetimi</strong>
    </nav>

    <header class="page-heading">
        <div>
            <p class="eyebrow">Mağaza düzeni</p>
            <h1>Kategori yönetimi</h1>
            <p class="intro">Yeni kategorilerini buradan ekleyebilirsin.</p>
        </div>
        <a href="/profile" class="button button-secondary">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            Profile dön
        </a>
    </header>

    @if (session('status'))
        <p class="form-success" role="status">{{ session('status') }}</p>
    @endif
    @if (session('error'))
        <p class="field-error" role="alert">{{ session('error') }}</p>
    @endif
    @if ($errors->has('file'))
        @foreach ($errors->get('file') as $message)
            <p class="field-error" role="alert">{{ $message }}</p>
        @endforeach
    @endif

    <div class="content-grid">
        <div class="category-forms">
            <section class="panel import-panel" aria-labelledby="import-category-title">
                <div class="panel-heading">
                    <span class="panel-icon"><i class="fa-solid fa-file-import" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="import-category-title">Excel'den kategori aktar</h2>
                        <p>Bir Excel dosyasındaki kategorileri toplu olarak ekle.</p>
                    </div>
                </div>

                <p class="intro">
                    Excel dosyasında <code>name</code> ve <code>description</code> sütunları bulunmalıdır.
                    Kategori slug değeri adından otomatik oluşturulur.
                </p>
                <a href="{{ route('categoryImportTemplate') }}" class="button button-secondary">
                    <i class="fa-solid fa-download" aria-hidden="true"></i>
                    Örnek Excel'i indir
                </a>

                <form action="{{ route('importCategories') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="field">
                        <label for="category-import-file">Excel dosyası</label>
                        <input id="category-import-file" name="file" type="file" accept=".xlsx,.xls" required>
                    </div>
                    <button type="submit" class="button add-button">
                        <i class="fa-solid fa-file-import" aria-hidden="true"></i>
                        Kategorileri içe aktar
                    </button>
                </form>
            </section>

            <form action="{{ route('profileCategories') }}" method="POST">
                @csrf
                <section class="panel" aria-labelledby="new-category-title">
                    <div class="panel-heading">
                        <span class="panel-icon"><i class="fa-solid fa-plus" aria-hidden="true"></i></span>
                        <div>
                            <h2 id="new-category-title">Yeni kategori ekle</h2>
                            <p>Kategori bilgilerini doldur.</p>
                        </div>
                    </div>

                    <div class="form-fields">
                        <div class="field">
                            <label for="new-category-name">Kategori adı</label>
                            <input id="new-category-name" name="name" type="text" value="{{ old('name') }}" placeholder="Örn. Ev &amp; Yaşam" required>
                            @error('name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                            @error('slug')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="new-category-parent">Üst kategori</label>
                            <select id="new-category-parent" name="parent_slug">
                                <option value="">Ana kategori olarak ekle</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->slug }}" @selected(old('parent_slug') === $category->slug)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_slug')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="field">
                            <label for="new-category-description">Açıklama</label>
                            <textarea id="new-category-description" name="description" placeholder="Bu kategorideki ürünleri kısaca tanımla.">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="button add-button">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        Kategori ekle
                    </button>
                </section>
            </form>
        </div>

        <section aria-labelledby="category-list-title">
            <div class="list-heading">
                <div>
                    <h2 id="category-list-title">Mevcut kategoriler</h2>
                    <p>Kayıtlı kategori listesi.</p>
                </div>
                <span class="count-badge">{{ $categories->count() }} kategori</span>
            </div>

            <div class="category-list">
                @forelse ($categories as $category)
                    <article class="category-card">
                        <div class="category-readonly">
                            <span class="folder-icon"><i class="fa-solid fa-folder" aria-hidden="true"></i></span>
                            <span>
                                <span class="category-name">{{ $category->name }}</span>
                                <span class="category-parent">
                                    {{ $category->slug }} · {{ $category->parent_id ? 'Alt kategori' : 'Ana kategori' }}
                                </span>
                            </span>
                            <div class="category-actions">
                                <a href="{{ route('editCategories', $category) }}" class="button button-secondary edit-link">
                                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                    Düzenle
                                </a>
                                <form action="{{ route('deleteCategories', $category) }}" method="POST" onsubmit="return confirm('Bu kategoriyi silmek istediğinize emin misiniz?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="button button-secondary edit-link">
                                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                        Sil
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="empty-state">Henüz kategori eklenmemiş. İlk kategorini formdan ekleyebilirsin.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>

<footer class="site-footer">© Nexora · Kategori yönetimi</footer>
</body>
</html>
