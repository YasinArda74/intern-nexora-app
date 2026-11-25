{{--
    Excel import strip shown above admin lists. The slot is the short help text.
--}}
@props([
    'action',
    'template',
    'inputId',
])

<section {{ $attributes->class('mb-6 flex flex-wrap items-center justify-between gap-x-6 gap-y-4 rounded-[18px] border border-line bg-surface px-4 py-3.5') }} aria-labelledby="{{ $inputId }}-title">
    <div class="flex items-center gap-3">
        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-sage text-forest">
            <i class="fa-solid fa-file-import" aria-hidden="true"></i>
        </span>
        <div>
            <h2 id="{{ $inputId }}-title" class="text-[15px] font-bold">@lang('Import from Excel')</h2>
            <p class="mt-0.5 text-xs leading-normal text-muted">{{ $slot }}</p>
        </div>
    </div>

    <form class="flex w-full flex-wrap items-center gap-3 sm:w-auto sm:min-w-80 sm:flex-1 sm:justify-end" action="{{ $action }}" method="POST" enctype="multipart/form-data">
        @csrf
        <x-button :href="$template" variant="secondary">
            <i class="fa-solid fa-download" aria-hidden="true"></i>
            @lang('Sample')
        </x-button>
        <div class="min-w-40 flex-1">
            <label class="sr-only" for="{{ $inputId }}">@lang('Excel file')</label>
            <x-form.input :id="$inputId" name="file" type="file" accept=".xlsx,.xls" required />
        </div>
        <x-button type="submit">
            <i class="fa-solid fa-file-import" aria-hidden="true"></i>
            @lang('Import')
        </x-button>
    </form>
</section>
