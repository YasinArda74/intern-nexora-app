<?php

namespace App\Enums;

enum SellerUserRoleEnum: string
{
    case OWNER = 'OWNER';

    case STAFF = 'STAFF';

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
            self::OWNER => trans('Owner'),
            self::STAFF => trans('Staff'),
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
}
