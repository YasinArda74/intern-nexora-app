<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order)
    {
        $this->afterCommit();
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->order->loadMissing('items');

        $message = (new MailMessage)
            ->subject(trans('We received your order #:number', ['number' => $this->order->orderNumber()]))
            ->greeting(trans('Hello :name,', ['name' => $notifiable->first_name]))
            ->line(trans('Your payment was received and your order is now with the sellers.'));

        foreach ($this->order->items as $item) {
            $message->line($item->product_name.' × '.$item->quantity.' — '.number_format($item->lineTotal(), 2, ',', '.').' TL');
        }

        return $message
            ->line(trans('Total: :total TL', ['total' => number_format((float) $this->order->total, 2, ',', '.')]))
            ->action(trans('View order'), route('orders.show', $this->order));
    }
}
