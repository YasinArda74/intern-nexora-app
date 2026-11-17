<div class="border-b border-soft bg-sage/70">
    <p class="mx-auto max-w-7xl px-5 py-2 text-center text-xs font-medium text-forest">
        <i class="fa-solid fa-leaf mr-2" aria-hidden="true"></i>
        500 TL ve üzeri siparişlerde kargo bizden
    </p>
</div>

<header class="surface border-b border-soft">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-4 px-5 py-5 lg:flex-nowrap">
        <a href="{{ route('home') }}" class="font-display text-3xl font-bold tracking-tight text-forest" aria-label="Nexora ana sayfa">
            nexora<span class="text-clay">.</span>
        </a>

        <form class="order-3 flex h-11 w-full items-center gap-3 rounded-full border border-soft bg-[var(--page)] px-4 sm:order-none sm:ml-auto sm:w-auto sm:flex-1 lg:mx-8"
              role="search">
            <i class="fa-solid fa-magnifying-glass text-muted" aria-hidden="true"></i>
            <input class="min-w-0 flex-1 border-0 bg-transparent text-sm outline-none"
                   type="search"
                   aria-label="Ürün ara"
                   placeholder="Sana ne lazım?">
            <button type="button" class="text-sm font-semibold text-forest">Ara</button>
        </form>

        <nav class="ml-auto flex items-center gap-4 text-sm sm:gap-6" aria-label="Hesap ve alışveriş">
            <a href="{{ route('profile') }}" class="flex items-center gap-2 transition hover:text-clay">
                <i class="fa-regular fa-user text-base" aria-hidden="true"></i>
                @auth
                    <span class="hidden sm:inline">{{Auth::user()->username}}</span>
                @endauth
                @guest
                    <span class="hidden sm:inline">Giriş Yap/Kayıt Ol</span>
                @endguest
            </a>
            @auth
                <a href="{{ route('favorites') }}" class="flex items-center gap-2 transition hover:text-clay">
                    <i class="fa-regular fa-heart text-base" aria-hidden="true"></i>
                    <span class="hidden sm:inline">Favoriler</span>
                </a>
            @endauth

            <a href="{{ route('sepet') }}" class="flex items-center gap-2 transition hover:text-clay">
                <i class="fa-solid fa-bag-shopping text-base" aria-hidden="true"></i>
                <span class="hidden sm:inline">Sepetim</span>
            </a>
        </nav>
    </div>

    <nav class="border-t border-soft" aria-label="Kategoriler">
        <div class="mx-auto flex max-w-7xl gap-7 overflow-x-auto px-5 py-3 text-sm text-muted">
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">Elektronik</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">Moda</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">Ev & Yaşam</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">Kitap</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">Süpermarket</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">Kozmetik</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">Anne & Çocuk</a>
        </div>
    </nav>
</header>
