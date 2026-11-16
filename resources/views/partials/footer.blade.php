<footer class="surface border-t border-soft">
    <div class="mx-auto flex max-w-7xl flex-col gap-6 px-5 py-8 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('home') }}" class="font-display text-2xl font-bold text-forest">nexora<span class="text-clay">.</span></a>
            <p class="mt-1 text-xs text-muted">İyi seçimler, güzel yaşamlar.</p>
        </div>
        <nav class="flex flex-wrap gap-x-6 gap-y-3 text-sm text-muted" aria-label="Yardım bağlantıları">
            <a href="{{ route('home') }}" class="transition hover:text-forest">Yardım</a>
            <a href="{{ route('home') }}" class="transition hover:text-forest">Hakkımızda</a>
            <a href="{{ route('home') }}" class="transition hover:text-forest">İletişim</a>
        </nav>
        <p class="text-xs text-muted">© {{ date('Y') }} Nexora</p>
    </div>
</footer>
