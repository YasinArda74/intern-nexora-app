@extends('layouts.app')

@use('App\Enums\OrderStatusEnum')

@section('title', trans('Order').' #'.$order->orderNumber())

@section('content')
    <x-admin.page-header
        :title="trans('Order').' #'.$order->orderNumber()"
        :eyebrow="trans('Order details')"
        :breadcrumbs="[
            trans('My Account') => route('profile'),
            trans('Management Panel') => route('management.index'),
            trans('Order management') => route('management.orders.index'),
        ]"
    >
        <x-slot:details>
            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-muted">
                <x-badge :variant="$order->status->badgeVariant()">{{ $order->status->label() }}</x-badge>
                <span>{{ $order->created_at->translatedFormat('d M Y H:i') }}</span>
                @if ($order->paid_at)
                    <span>· @lang('Paid on :date', ['date' => $order->paid_at->translatedFormat('d M Y H:i')])</span>
                @endif
            </div>
        </x-slot:details>
    </x-admin.page-header>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <div class="flex min-w-0 flex-col gap-4">
            <section class="rounded-[18px] border border-line bg-surface p-5">
                <h2 class="text-base font-bold">@lang('Order items')</h2>
                <ul class="mt-4 divide-y divide-line">
                    @foreach ($order->items as $item)
                        <li class="flex flex-wrap items-center gap-3 py-3 first:pt-0 last:pb-0">
                            <span class="min-w-0 flex-1">
                                <strong class="block text-[13px]">{{ $item->product_name }}</strong>
                                <span class="block text-[11px] text-muted">
                                    {{ number_format((float) $item->unit_price, 2, ',', '.') }} TL × {{ $item->quantity }}
                                    @if ($item->seller)
                                        · {{ $item->seller->name }}
                                    @endif
                                </span>
                            </span>
                            <strong class="text-[13px]">{{ number_format($item->lineTotal(), 2, ',', '.') }} TL</strong>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 flex justify-between border-t border-line pt-4 text-base font-bold">
                    <span>@lang('Total')</span>
                    <span>{{ number_format((float) $order->total, 2, ',', '.') }} TL</span>
                </div>
            </section>

            <section class="rounded-[18px] border border-line bg-surface p-5">
                <h2 class="text-base font-bold">@lang('Customer and delivery')</h2>
                <dl class="mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2">
                    <div class="min-w-0">
                        <dt class="text-[11px] font-semibold tracking-wide text-muted uppercase">@lang('Customer')</dt>
                        <dd class="mt-1 text-[13px] break-words">{{ $order->user->first_name }} {{ $order->user->last_name }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-[11px] font-semibold tracking-wide text-muted uppercase">@lang('Email')</dt>
                        <dd class="mt-1 text-[13px] break-words">{{ $order->user->email }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-[11px] font-semibold tracking-wide text-muted uppercase">@lang('Phone')</dt>
                        <dd class="mt-1 text-[13px] break-words">{{ $order->address_phone }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-[11px] font-semibold tracking-wide text-muted uppercase">@lang('Address title')</dt>
                        <dd class="mt-1 text-[13px] break-words">{{ $order->address_title }}</dd>
                    </div>
                    <div class="min-w-0 sm:col-span-2">
                        <dt class="text-[11px] font-semibold tracking-wide text-muted uppercase">@lang('Address')</dt>
                        <dd class="mt-1 text-[13px] break-words">{{ $order->address_line }} {{ $order->address_district }} / {{ $order->address_city }}</dd>
                    </div>
                    @if ($order->payment_id)
                        <div class="min-w-0 sm:col-span-2">
                            <dt class="text-[11px] font-semibold tracking-wide text-muted uppercase">@lang('iyzico payment id')</dt>
                            <dd class="mt-1 text-[13px] break-words">{{ $order->payment_id }}</dd>
                        </div>
                    @endif
                </dl>
            </section>
        </div>

        <aside class="flex flex-col gap-4 lg:sticky lg:top-6">
            <section class="rounded-[18px] border border-line bg-surface p-5" aria-labelledby="order-actions-title">
                <h2 id="order-actions-title" class="text-base font-bold">@lang('Actions')</h2>

                @forelse ($order->status->manualTransitions() as $transition)
                    @php($isCancel = $transition === OrderStatusEnum::CANCELLED)
                    <form
                        action="{{ route('management.orders.status.update', $order) }}"
                        method="POST"
                        class="mt-4 flex flex-col gap-2.5 border-t border-line pt-4 first-of-type:border-0 first-of-type:pt-0"
                        @if ($isCancel)
                            data-confirm="{{ $order->status->isPaid() ? trans('The payment will be refunded to the customer. Are you sure?') : trans('Are you sure you want to cancel this order?') }}"
                            data-confirm-title="{{ $transition->actionLabel() }}"
                            data-confirm-accept="{{ trans('Confirm') }}"
                        @endif
                    >
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="{{ $transition->value }}">

                        @if ($isCancel)
                            <label for="reason-{{ $transition->value }}" class="text-xs font-semibold">@lang('Reason')</label>
                            <x-form.textarea
                                id="reason-{{ $transition->value }}"
                                name="reason"
                                class="min-h-20 text-xs"
                                maxlength="1000"
                                :placeholder="trans('Explain the reason to the customer')"
                                required
                            >{{ old('status') === $transition->value ? old('reason') : '' }}</x-form.textarea>
                            @if (old('status') === $transition->value)
                                <x-form.error name="reason" />
                            @endif
                        @endif

                        <x-button
                            type="submit"
                            :variant="$isCancel ? 'secondary' : 'primary'"
                            @class(['w-full', 'text-danger hover:border-danger' => $isCancel])
                        >
                            {{ $transition->actionLabel() }}
                        </x-button>
                    </form>
                @empty
                    <p class="mt-3 text-xs text-muted">@lang('No action is available for this status.')</p>
                @endforelse
            </section>

            @include('partials.order-status-history', ['histories' => $order->statusHistories])
        </aside>
    </div>
@endsection
