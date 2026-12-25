<?php

namespace App\Notifications;

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChangedNotification extends Notification implements ShouldQueue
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
        $status = $this->order->status;

        $line = match ($status) {
            OrderStatusEnum::SHIPPED => trans('Your order is on its way.'),
            OrderStatusEnum::DELIVERED => trans('Your order was delivered. You can now review the products you bought.'),
            OrderStatusEnum::CANCELLED => trans('Your order was cancelled. If you paid for it, the money will be returned to your card.'),
            default => trans('The status of your order is now :status.', ['status' => $status->label()]),
        };

        return (new MailMessage)
            ->subject(trans('Order #:number: :status', ['number' => $this->order->orderNumber(), 'status' => $status->label()]))
            ->greeting(trans('Hello :name,', ['name' => $notifiable->first_name]))
            ->line($line)
            ->action(trans('View order'), route('orders.show', $this->order));
    }
}
