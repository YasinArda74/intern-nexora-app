{{-- Native select. Do not use it for Tom Select fields: Tom Select copies the classes to its wrapper. size: sm | md --}}
@props(['size' => 'md'])

<select {{ $attributes->class([
    'w-full cursor-pointer rounded-xl border border-line bg-surface text-foreground outline-none transition',
    'focus:border-forest-light focus:ring-3 focus:ring-forest-light/15',
    'px-3 py-2 text-sm' => $size === 'sm',
    'px-3.5 py-2.5 text-sm' => $size === 'md',
]) }}>{{ $slot }}</select>
