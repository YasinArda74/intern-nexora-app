@extends('layouts.app')

@use('App\Enums\SellerStatusEnum')
@use('App\Enums\SellerUserRoleEnum')

@php
    $transitions = $seller->status->allowedTransitions();
    $reasonRequired = [SellerStatusEnum::REJECTED, SellerStatusEnum::SUSPENDED];

    $actionLabels = [
        SellerStatusEnum::APPROVED->value => $seller->status === SellerStatusEnum::SUSPENDED ? __('Reactivate store') : __('Approve application'),
        SellerStatusEnum::REJECTED->value => __('Reject application'),
        SellerStatusEnum::SUSPENDED->value => __('Suspend store'),
        SellerStatusEnum::PENDING->value => __('Move back to review'),
    ];

    $details = [
        __('Store information') => [
            __('Store email') => $seller->email,
            __('Phone') => $seller->phone,
            __('Slug') => $seller->slug,
            __('Description') => $seller->description ?: '—',
        ],
        __('Company and billing') => [
            __('Company title') => $seller->company_name,
            __('Tax number') => $seller->tax_number,
            __('Tax office') => $seller->tax_office,
            __('IBAN') => trim(chunk_split($seller->iban, 4, ' ')),
        ],
        __('Address') => [
            __('City') => $seller->city,
            __('District') => $seller->district,
            __('Address') => $seller->address,
        ],
    ];
@endphp

@section('title', $seller->name)

@section('content')
    <x-admin.page-header
        :title="$seller->name"
        :eyebrow="__('Seller application')"
        :breadcrumbs="[
            __('My Account') => route('profile'),
            __('Management Panel') => route('management.index'),
            __('Seller management') => route('management.sellers.index'),
        ]"
    >
        <x-slot:details>
            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-muted">
                <x-badge :variant="$seller->status->badgeVariant()">{{ $seller->status->label() }}</x-badge>
                <span>@lang('Applied on :date', ['date' => $seller->created_at->translatedFormat('d M Y H:i')])</span>
                @if ($seller->approved_at)
                    <span>· @lang('Approved on :date', ['date' => $seller->approved_at->translatedFormat('d M Y')])</span>
                @endif
            </div>
        </x-slot:details>
    </x-admin.page-header>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <div class="flex min-w-0 flex-col gap-4">
            @foreach ($details as $section => $rows)
                <section class="rounded-[18px] border border-line bg-surface p-5">
                    <h2 class="text-base font-bold">{{ $section }}</h2>
                    <dl class="mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2">
                        @foreach ($rows as $label => $value)
                            <div @class(['min-w-0', 'sm:col-span-2' => in_array($label, [__('Description'), __('Address')], true)])>
                                <dt class="text-[11px] font-semibold tracking-wide text-muted uppercase">{{ $label }}</dt>
                                <dd class="mt-1 text-[13px] break-words">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            @endforeach

            <section class="rounded-[18px] border border-line bg-surface p-5">
                <h2 class="text-base font-bold">@lang('Store users')</h2>
                <ul class="mt-4 divide-y divide-line">
                    @foreach ($seller->users as $user)
                        <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-sage text-xs font-bold text-forest">
                                {{ mb_substr($user->first_name, 0, 1) }}{{ mb_substr($user->last_name, 0, 1) }}
                            </span>
                            <span class="min-w-0 flex-1">
                                <strong class="block truncate text-[13px]">{{ $user->first_name }} {{ $user->last_name }}</strong>
                                <span class="block truncate text-[11px] text-muted">{{ $user->email }}</span>
                            </span>
                            <x-badge variant="muted">{{ SellerUserRoleEnum::from($user->pivot->role)->label() }}</x-badge>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        <aside class="flex flex-col gap-4 lg:sticky lg:top-6">
            <section class="rounded-[18px] border border-line bg-surface p-5" aria-labelledby="seller-actions-title">
                <h2 id="seller-actions-title" class="text-base font-bold">@lang('Actions')</h2>

                @forelse ($transitions as $transition)
                    @php
                        $needsReason = in_array($transition, $reasonRequired, true);
                    @endphp
                    <form
                        action="{{ route('management.sellers.status.update', $seller) }}"
                        method="POST"
                        class="mt-4 flex flex-col gap-2.5 border-t border-line pt-4 first-of-type:border-0 first-of-type:pt-0"
                        @if ($needsReason)
                            data-confirm="{{ __('Are you sure? The seller will see the reason you wrote.') }}"
                            data-confirm-title="{{ $actionLabels[$transition->value] }}"
                            data-confirm-accept="{{ __('Confirm') }}"
                        @endif
                    >
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="{{ $transition->value }}">

                        @if ($needsReason)
                            <label for="reason-{{ $transition->value }}" class="text-xs font-semibold">@lang('Reason')</label>
                            <x-form.textarea
                                id="reason-{{ $transition->value }}"
                                name="reason"
                                class="min-h-20 text-xs"
                                maxlength="1000"
                                :placeholder="__('Explain the reason to the seller')"
                                required
                            >{{ old('status') === $transition->value ? old('reason') : '' }}</x-form.textarea>
                            @if (old('status') === $transition->value)
                                <x-form.error name="reason" />
                            @endif
                        @endif

                        <x-button
                            type="submit"
                            :variant="$needsReason ? 'secondary' : 'primary'"
                            @class(['w-full', 'text-danger hover:border-danger' => $needsReason])
                        >
                            {{ $actionLabels[$transition->value] }}
                        </x-button>
                    </form>
                @empty
                    <p class="mt-3 text-xs text-muted">@lang('No action is available for this status.')</p>
                @endforelse
            </section>

            <section class="rounded-[18px] border border-line bg-surface p-5" aria-labelledby="seller-history-title">
                <h2 id="seller-history-title" class="text-base font-bold">@lang('Status history')</h2>
                <ol class="mt-4 flex flex-col gap-4 border-l border-line pl-4">
                    @foreach ($seller->statusHistories as $history)
                        <li class="relative">
                            <span class="absolute top-1 -left-[21px] size-2.5 rounded-full border-2 border-surface bg-forest-light" aria-hidden="true"></span>
                            <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                @if ($history->from_status)
                                    <span class="text-muted">{{ $history->from_status->label() }}</span>
                                    <i class="fa-solid fa-arrow-right text-[9px] text-muted" aria-hidden="true"></i>
                                @endif
                                <strong>{{ $history->to_status->label() }}</strong>
                            </div>
                            @if ($history->reason)
                                <p class="mt-1.5 rounded-lg bg-page p-2 text-[11px] leading-relaxed">{{ $history->reason }}</p>
                            @endif
                            <p class="mt-1 text-[10px] text-muted">
                                {{ $history->created_at->translatedFormat('d M Y H:i') }}
                                @if ($history->changedBy)
                                    · {{ $history->changedBy->first_name }} {{ $history->changedBy->last_name }}
                                @endif
                            </p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </aside>
    </div>
@endsection
