{{--
    Label + control + hint + validation errors.

    <x-form.field label="Brand name" for="brand-name" name="name">
        <x-form.input id="brand-name" name="name" />
    </x-form.field>
--}}
@props([
    'label',
    'for',
    'name' => null,
    'hint' => null,
    'optional' => false,
])

<div {{ $attributes->class('flex flex-col gap-2') }}>
    <label for="{{ $for }}" class="text-sm font-semibold">
        {{ $label }}
        @if ($optional)
            <span class="font-normal text-muted">(@lang('optional'))</span>
        @endif
    </label>

    @if ($hint)
        <p class="-mt-1 text-xs text-muted">{{ $hint }}</p>
    @endif

    {{ $slot }}

    @if ($name)
        <x-form.error :name="$name" />
    @endif
</div>
