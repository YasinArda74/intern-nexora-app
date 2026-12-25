<?php

namespace App\Models;

use App\Enums\OrderStatusEnum;
use App\Notifications\NewSellerOrderNotification;
use App\Notifications\OrderPlacedNotification;
use App\Notifications\OrderStatusChangedNotification;
use App\Services\IyzicoPayment;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use LogicException;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'total',
        'payment_token',
        'payment_id',
        'paid_at',
        'address_title',
        'address_city',
        'address_district',
        'address_line',
        'address_phone',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'status' => OrderStatusEnum::class,
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    // region Relation
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest('id');
    }
    // endregion

    /**
     * Order number shown to the user, built from the id: NX-2026-00001
     */
    public function orderNumber(): string
    {
        return sprintf('NX-%s-%05d', $this->created_at->format('Y'), $this->id);
    }

    /**
     * Move the order to a new status, write the history row, put the stock back on cancel and notify the people involved.
     *
     * @throws LogicException when the transition is not allowed
     */
    public function transitionTo(OrderStatusEnum $status, ?User $changedBy, ?string $reason = null): void
    {
        $fromStatus = DB::transaction(function () use ($status, $changedBy, $reason): OrderStatusEnum {
            // Durum kilitli satırdan okunur, iki istek aynı anda iptal edip stoğu iki kez geri yazamaz
            $fromStatus = static::query()->lockForUpdate()->findOrFail($this->id)->status;

            if (! $fromStatus->canTransitionTo($status)) {
                throw new LogicException("Order cannot move from {$fromStatus->value} to {$status->value}.");
            }

            $this->update(['status' => $status]);

            $this->statusHistories()->create([
                'from_status' => $fromStatus,
                'to_status' => $status,
                'reason' => $reason,
                'changed_by' => $changedBy?->id,
            ]);

            if ($status === OrderStatusEnum::CANCELLED) {
                foreach ($this->items as $item) {
                    if ($item->product_id !== null) {
                        Product::withTrashed()->whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
            }

            return $fromStatus;
        });

        $this->notifyAbout($fromStatus, $status);
    }

    /**
     * Cancel the order and give the money back when it was already paid.
     *
     * @return bool false when the refund failed and the order was left as it is
     */
    public function cancel(?User $cancelledBy, ?string $reason = null, ?string $ip = null): bool
    {
        if ($this->status->isPaid() && ! app(IyzicoPayment::class)->refund($this, $ip)) {
            return false;
        }

        $this->transitionTo(OrderStatusEnum::CANCELLED, $cancelledBy, $reason);

        return true;
    }

    private function notifyAbout(OrderStatusEnum $fromStatus, OrderStatusEnum $status): void
    {
        if ($status === OrderStatusEnum::PLACED) {
            $this->user->notify(new OrderPlacedNotification($this));

            $sellerIds = $this->items()->whereNotNull('seller_id')->distinct()->pluck('seller_id');

            Seller::query()->whereKey($sellerIds)->with('owners')->get()->each(
                fn (Seller $seller) => $seller->owners->each(
                    fn (User $owner) => $owner->notify(new NewSellerOrderNotification($this, $seller)),
                ),
            );

            return;
        }

        // Ödenmemiş siparişin iptali (ödeme yarıda kaldı) müşteriye mail olarak gitmez
        $isWorthTelling = in_array($status, [OrderStatusEnum::SHIPPED, OrderStatusEnum::DELIVERED], true)
            || ($status === OrderStatusEnum::CANCELLED && $fromStatus->isPaid());

        if ($isWorthTelling) {
            $this->user->notify(new OrderStatusChangedNotification($this));
        }
    }
}
