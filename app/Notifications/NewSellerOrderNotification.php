<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\Seller;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewSellerOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order, public Seller $seller)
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
        $items = $this->order->items()->where('seller_id', $this->seller->id)->get();

        $message = (new MailMessage)
            ->subject(trans('New order for :store', ['store' => $this->seller->name]))
            ->greeting(trans('Hello :name,', ['name' => $notifiable->first_name]))
            ->line(trans('Order #:number has products from your store:', ['number' => $this->order->orderNumber()]));

        foreach ($items as $item) {
            $message->line($item->product_name.' × '.$item->quantity);
        }

        return $message->action(trans('View order'), route('my-store.orders.show', $this->order));
    }
}
