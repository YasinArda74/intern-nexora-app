<?php

namespace App\Enums;

enum GenderEnum : string
{
    case MALE = 'MALE';

    case FEMALE = 'FEMALE';

    case UNKNOWN = 'UNKNOWN';

    case OTHER = 'OTHER';

    /**
     * Get all enum values
     *
     * @return array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all enum names
     *
     * @return array
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * Get label for the enum case
     *
     * @return string
     */
    public function label(): string
    {
        return match($this) {
            self::MALE => trans('Male'),
            self::FEMALE => trans('Female'),
            self::UNKNOWN => trans('Unknown'),
            self::OTHER => trans('Other'),
        };
    }

    public static function options(): array
    {
        return array_column(
            array_map(fn (self $case) => [$case->value, $case->label()], self::cases()),
            1,
            0
        );
    }
}
