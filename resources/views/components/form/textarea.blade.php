<textarea {{ $attributes->class([
    'min-h-24 w-full resize-y rounded-xl border border-line bg-surface px-3.5 py-2.5 text-sm text-foreground outline-none transition placeholder:text-muted',
    'focus:border-forest-light focus:ring-3 focus:ring-forest-light/15',
]) }}>{{ $slot }}</textarea>
