<?php

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('telescope:prune --hours=48')->daily();

// Ödemesi 30 dakikada tamamlanmayan siparişler iptal edilir, ayrılan stok geri döner
Schedule::call(function (): void {
    Order::query()
        ->where('status', OrderStatusEnum::PENDING_PAYMENT)
        ->where('created_at', '<', now()->subMinutes(30))
        ->each(function (Order $order): void {
            try {
                $order->transitionTo(OrderStatusEnum::CANCELLED, null, trans('Payment was not completed in time.'));
            } catch (LogicException) {
                // Bu arada ödenmiş veya iptal edilmiş olabilir
            }
        });
})->everyFiveMinutes()->name('cancel-unpaid-orders')->withoutOverlapping();
