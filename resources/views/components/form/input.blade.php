{{-- Text-like input. size: sm | md --}}
@props(['size' => 'md'])

<input {{ $attributes->merge(['type' => 'text'])->class([
    'w-full rounded-xl border border-line bg-surface text-foreground outline-none transition placeholder:text-muted',
    'focus:border-forest-light focus:ring-3 focus:ring-forest-light/15',
    'file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-sage file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-forest',
    'px-3 py-2 text-xs' => $size === 'sm',
    'px-3.5 py-2.5 text-sm' => $size === 'md',
]) }}>
