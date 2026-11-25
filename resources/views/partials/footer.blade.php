<footer class="bg-surface border-t border-line">
    <div class="mx-auto flex max-w-8xl flex-col gap-6 px-5 py-8 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a href="{{ route('home') }}" class="font-display text-2xl font-bold text-forest">nexora<span class="text-clay">.</span></a>
            <p class="mt-1 text-xs text-muted">@lang('Good choices, better living.')</p>
        </div>
        <nav class="flex flex-wrap gap-x-6 gap-y-3 text-sm text-muted" aria-label="@lang('Help links')">
            <a href="{{ route('home') }}" class="transition hover:text-forest">@lang('Help')</a>
            <a href="{{ route('home') }}" class="transition hover:text-forest">@lang('About us')</a>
            <a href="{{ route('home') }}" class="transition hover:text-forest">@lang('Contact')</a>
        </nav>
        <p class="text-xs text-muted">© {{ date('Y') }} Nexora</p>
    </div>
</footer>
