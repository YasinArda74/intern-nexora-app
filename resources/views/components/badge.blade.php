{{--
    Small rounded status label.

    variant: success | muted
--}}
@props(['variant' => 'success'])

<span {{ $attributes->class([
    'shrink-0 rounded-full px-2.5 py-1.5 text-[11px] font-bold',
    'bg-sage text-forest' => $variant === 'success',
    'bg-page text-muted' => $variant === 'muted',
]) }}>{{ $slot }}</span>
