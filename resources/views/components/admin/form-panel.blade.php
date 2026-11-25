{{--
    Centered card that wraps create/edit forms.
--}}
@props([
    'title',
    'description' => null,
    'icon' => 'fa-pen',
])

@php($headingId = \Illuminate\Support\Str::slug($title).'-title')

<section {{ $attributes->class('mx-auto max-w-180 rounded-[18px] border border-line bg-surface p-5.5') }} aria-labelledby="{{ $headingId }}">
    <div class="mb-5 flex items-center gap-3">
        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-sage text-forest">
            <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
        </span>
        <div>
            <h2 id="{{ $headingId }}" class="text-base font-bold">{{ $title }}</h2>
            @if ($description)
                <p class="mt-1 text-xs text-muted">{{ $description }}</p>
            @endif
        </div>
    </div>

    {{ $slot }}
</section>
