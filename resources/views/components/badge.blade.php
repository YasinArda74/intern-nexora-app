{{--
    Small rounded status label.

    variant: success | muted | warning | danger
--}}
@props(['variant' => 'success'])

<span {{ $attributes->class([
    'shrink-0 rounded-full px-2.5 py-1.5 text-[11px] font-bold',
    'bg-sage text-forest' => $variant === 'success',
    'bg-page text-muted' => $variant === 'muted',
    'bg-clay/15 text-clay' => $variant === 'warning',
    'bg-danger-light text-danger dark:bg-danger/20 dark:text-[#e59a96]' => $variant === 'danger',
]) }}>{{ $slot }}</span>
