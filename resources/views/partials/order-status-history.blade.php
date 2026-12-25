{{-- Sipariş durum geçmişi: admin, satıcı ve müşteri ekranında aynı görünür --}}
<section class="rounded-[18px] border border-line bg-surface p-5" aria-labelledby="order-history-title">
    <h2 id="order-history-title" class="text-base font-bold">@lang('Status history')</h2>
    <ol class="mt-4 flex flex-col gap-4 border-l border-line pl-4">
        @foreach ($histories as $history)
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
                <p class="mt-1 text-[10px] text-muted">{{ $history->created_at->translatedFormat('d M Y H:i') }}</p>
            </li>
        @endforeach
    </ol>
</section>
