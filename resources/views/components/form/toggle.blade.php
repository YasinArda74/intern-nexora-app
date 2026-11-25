{{--
    Checkbox with a title and description. A hidden "0" is sent when it is unchecked.
--}}
@props([
    'name',
    'id',
    'label',
    'checked' => false,
])

<div {{ $attributes->class('flex items-start gap-2.5 rounded-xl border border-line bg-surface p-3') }}>
    <input type="hidden" name="{{ $name }}" value="0">
    <input id="{{ $id }}" name="{{ $name }}" type="checkbox" value="1" class="mt-0.5 size-4 shrink-0 cursor-pointer accent-forest" @checked($checked)>
    <label for="{{ $id }}" class="cursor-pointer">
        <strong class="block text-[13px]">{{ $label }}</strong>
        <span class="mt-0.5 block text-xs text-muted">{{ $slot }}</span>
    </label>
</div>
