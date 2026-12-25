<?php

namespace App\Enums;

enum OrderStatusEnum: string
{
    case PENDING_PAYMENT = 'PENDING_PAYMENT';
    case PLACED = 'PLACED';
    case PREPARING = 'PREPARING';
    case SHIPPED = 'SHIPPED';
    case DELIVERED = 'DELIVERED';
    case CANCELLED = 'CANCELLED';

    /**
     * Get all enum values
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get label for the enum case
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING_PAYMENT => trans('Awaiting payment'),
            self::PLACED => trans('Placed'),
            self::PREPARING => trans('Preparing'),
            self::SHIPPED => trans('Shipped'),
            self::DELIVERED => trans('Delivered'),
            self::CANCELLED => trans('Cancelled'),
        };
    }

    /**
     * Variant of the <x-badge> component used for this status.
     */
    public function badgeVariant(): string
    {
        return match ($this) {
            self::PENDING_PAYMENT, self::PREPARING => 'warning',
            self::PLACED, self::SHIPPED, self::DELIVERED => 'success',
            self::CANCELLED => 'danger',
        };
    }

    /**
     * Statuses this status is allowed to move to. PENDING_PAYMENT moves to PLACED only through a successful payment.
     *
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PENDING_PAYMENT => [self::PLACED, self::CANCELLED],
            self::PLACED => [self::PREPARING, self::CANCELLED],
            self::PREPARING => [self::SHIPPED, self::CANCELLED],
            self::SHIPPED => [self::DELIVERED],
            self::DELIVERED, self::CANCELLED => [],
        };
    }

    /**
     * Statuses an admin can choose by hand. Payment is the only way out of PENDING_PAYMENT besides cancelling.
     *
     * @return list<self>
     */
    public function manualTransitions(): array
    {
        return array_values(array_filter(
            $this->allowedTransitions(),
            fn (self $status): bool => ! ($this === self::PENDING_PAYMENT && $status === self::PLACED),
        ));
    }

    public function canTransitionTo(self $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    /**
     * Whether the customer can still cancel the order themselves.
     */
    public function isCancellableByCustomer(): bool
    {
        return in_array($this, [self::PENDING_PAYMENT, self::PLACED], true);
    }

    /**
     * Whether the order is paid and visible to sellers.
     */
    public function isPaid(): bool
    {
        return in_array($this, [self::PLACED, self::PREPARING, self::SHIPPED, self::DELIVERED], true);
    }

    /**
     * Button label for moving an order to this status.
     */
    public function actionLabel(): string
    {
        return match ($this) {
            self::PREPARING => trans('Start preparing'),
            self::SHIPPED => trans('Mark as shipped'),
            self::DELIVERED => trans('Mark as delivered'),
            self::CANCELLED => trans('Cancel order'),
            self::PENDING_PAYMENT, self::PLACED => $this->label(),
        };
    }
}
