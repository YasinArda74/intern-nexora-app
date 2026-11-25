{{--
    Delete icon button that asks for confirmation (resources/js/confirm.js) before submitting.
--}}
@props([
    'action',
    'label',
    'confirm',
    'confirmTitle',
])

<form
    action="{{ $action }}"
    method="POST"
    class="flex"
    data-confirm="{{ $confirm }}"
    data-confirm-title="{{ $confirmTitle }}"
    data-confirm-accept="@lang('Delete')"
>
    @csrf
    @method('DELETE')
    <x-icon-button type="submit" icon="fa-trash" variant="danger" :label="$label" />
</form>
