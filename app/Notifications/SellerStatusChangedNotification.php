<?php

namespace App\Notifications;

use App\Enums\SellerStatusEnum;
use App\Models\Seller;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SellerStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Seller $seller, public ?string $reason = null)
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
        $status = $this->seller->status;

        $message = (new MailMessage)
            ->subject(trans(':store: :status', ['store' => $this->seller->name, 'status' => $status->label()]))
            ->greeting(trans('Hello :name,', ['name' => $notifiable->first_name]));

        $message = match ($status) {
            SellerStatusEnum::APPROVED => $message
                ->line(trans('Your store was approved. You can start adding products now.'))
                ->action(trans('Go to my store'), route('my-store.products.index')),
            SellerStatusEnum::REJECTED => $message
                ->line(trans('Your seller application was rejected. You can fix the details and apply again.'))
                ->action(trans('Update my application'), route('seller-application.create')),
            default => $message
                ->line(trans('The status of your store is now :status.', ['status' => $status->label()])),
        };

        if ($this->reason) {
            $message->line(trans('Reason: :reason', ['reason' => $this->reason]));
        }

        return $message;
    }
}
