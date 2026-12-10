<?php

namespace App\Enums;

enum SellerStatusEnum: string
{
    case PENDING = 'PENDING';
    case APPROVED = 'APPROVED';
    case REJECTED = 'REJECTED';
    case SUSPENDED = 'SUSPENDED';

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
     * Get all enum names
     *
     * @return list<string>
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * Get label for the enum case
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => trans('Pending'),
            self::APPROVED => trans('Approved'),
            self::REJECTED => trans('Rejected'),
            self::SUSPENDED => trans('Suspended'),
        };
    }

    /**
     * Variant of the <x-badge> component used for this status.
     */
    public function badgeVariant(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::APPROVED => 'success',
            self::REJECTED, self::SUSPENDED => 'danger',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_column(
            array_map(fn (self $case) => [$case->value, $case->label()], self::cases()),
            1,
            0
        );
    }

    /**
     * Statuses this status is allowed to move to.
     *
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PENDING => [self::APPROVED, self::REJECTED],
            self::APPROVED => [self::SUSPENDED],
            self::SUSPENDED => [self::APPROVED],
            self::REJECTED => [self::PENDING],
        };
    }

    public function canTransitionTo(self $status): bool
    {
        return in_array($status, $this->allowedTransitions(), true);
    }

    /**
     * Whether moving to this status needs a reason shown to the seller.
     */
    public function requiresReason(): bool
    {
        return match ($this) {
            self::REJECTED, self::SUSPENDED => true,
            self::PENDING, self::APPROVED => false,
        };
    }

    /**
     * Button label for moving a seller from the given status to this one.
     */
    public function actionLabel(self $currentStatus): string
    {
        return match ($this) {
            self::APPROVED => $currentStatus === self::SUSPENDED ? trans('Reactivate store') : trans('Approve application'),
            self::REJECTED => trans('Reject application'),
            self::SUSPENDED => trans('Suspend store'),
            self::PENDING => trans('Move back to review'),
        };
    }
}
