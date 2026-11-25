{{-- Bordered container for admin list rows. --}}
<div {{ $attributes->class('divide-y divide-line overflow-hidden rounded-[18px] border border-line bg-surface') }}>
    {{ $slot }}
</div>
