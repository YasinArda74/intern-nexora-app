{{-- "Cancel" link + submit button at the bottom of admin forms. --}}
@props([
    'cancel',
    'submit',
    'icon' => 'fa-check',
])

<div {{ $attributes->class('mt-5 flex flex-wrap justify-end gap-2.5') }}>
    <x-button :href="$cancel" variant="secondary">@lang('Cancel')</x-button>
    <x-button type="submit">
        <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
        {{ $submit }}
    </x-button>
</div>
