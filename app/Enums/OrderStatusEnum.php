<?php

namespace App\Enums;

enum OrderStatusEnum: string
{
    case PLACED = 'PLACED';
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
            self::PLACED => trans('Placed'),
            self::CANCELLED => trans('Cancelled'),
        };
    }

    /**
     * Variant of the <x-badge> component used for this status.
     */
    public function badgeVariant(): string
    {
        return match ($this) {
            self::PLACED => 'success',
            self::CANCELLED => 'danger',
        };
    }
}
