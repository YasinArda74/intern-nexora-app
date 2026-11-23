<div class="border-b border-soft bg-sage/70">
    <p class="mx-auto max-w-8xl px-5 py-2 text-center text-xs font-medium text-forest">
        <i class="fa-solid fa-leaf mr-2" aria-hidden="true"></i>
        @lang('Free shipping on orders over 500 TL')
    </p>
</div>

<header class="surface border-b border-soft">
    <div class="mx-auto flex max-w-8xl flex-wrap items-center gap-4 px-5 py-5 lg:flex-nowrap">
        <a href="{{ route('home') }}" class="font-display text-3xl font-bold tracking-tight text-forest" aria-label="@lang('Nexora home page')">
            nexora<span class="text-clay">.</span>
        </a>

        <form class="order-3 flex h-11 w-full items-center gap-3 rounded-full border border-soft bg-[var(--page)] px-4 sm:order-none sm:ml-auto sm:w-auto sm:flex-1 lg:mx-8"
              role="search">
            <i class="fa-solid fa-magnifying-glass text-muted" aria-hidden="true"></i>
            <input class="min-w-0 flex-1 border-0 bg-transparent text-sm outline-none"
                   type="search"
                   aria-label="@lang('Search products')"
                   placeholder="@lang('What are you looking for?')">
            <button type="button" class="text-sm font-semibold text-forest">@lang('Search')</button>
        </form>

        <nav class="ml-auto flex items-center gap-4 text-sm sm:gap-6" aria-label="@lang('Account and shopping')">
            <form action="{{ route('locale.switch') }}" method="POST" class="shrink-0">
                @csrf
                <label for="locale-switch" class="sr-only">@lang('Language')</label>
                <span class="relative flex items-center gap-1">
                    <i class="fa-solid fa-globe text-sm text-muted" aria-hidden="true"></i>
                    <select id="locale-switch"
                            name="locale"
                            onchange="this.form.submit()"
                            class="cursor-pointer appearance-none bg-transparent py-2 pl-1 pr-4 text-sm font-semibold text-forest outline-none">
                        <option value="tr" @selected(app()->getLocale() === 'tr')>TR</option>
                        <option value="en" @selected(app()->getLocale() === 'en')>EN</option>
                    </select>
                    <i class="fa-solid fa-chevron-down pointer-events-none absolute right-0 text-[10px] text-muted" aria-hidden="true"></i>
                </span>
            </form>

            <a href="{{ route('profile') }}" class="flex items-center gap-2 transition hover:text-clay">
                <i class="fa-regular fa-user text-base" aria-hidden="true"></i>
                @auth
                    <span class="hidden sm:inline">{{Auth::user()->username}}</span>
                @endauth
                @guest
                    <span class="hidden sm:inline">@lang('Sign In / Sign Up')</span>
                @endguest
            </a>
            @auth
                <a href="{{ route('favorites') }}" class="flex items-center gap-2 transition hover:text-clay">
                    <i class="fa-regular fa-heart text-base" aria-hidden="true"></i>
                    <span class="hidden sm:inline">@lang('Favorites')</span>
                </a>
            @endauth

            <a href="{{ route('sepet') }}" class="flex items-center gap-2 transition hover:text-clay">
                <i class="fa-solid fa-bag-shopping text-base" aria-hidden="true"></i>
                <span class="hidden sm:inline">@lang('My Cart')</span>
            </a>
        </nav>
    </div>

    <nav class="border-t border-soft" aria-label="@lang('Categories')">
        <div class="mx-auto flex max-w-8xl gap-7 overflow-x-auto px-5 py-3 text-sm text-muted">
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">@lang('Electronics')</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">@lang('Fashion')</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">@lang('Home & Living')</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">@lang('Books')</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">@lang('Supermarket')</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">@lang('Cosmetics')</a>
            <a href="{{ route('category') }}" class="shrink-0 transition hover:text-forest">@lang('Mother & Child')</a>
        </div>
    </nav>
</header>
