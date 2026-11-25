<?php

namespace App\Rules;

use App\Models\Brand;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Brand names become URL slugs (Str::slug), so the name must produce a usable, unique slug:
 * - Chinese and Japanese characters are not allowed (Str::slug drops them).
 * - Emoji and flags are not allowed. Trademark signs (©, ®, ™) are fine.
 * - The slug must have at least 2 characters ("!!!" or "A" is not enough).
 * - No other brand may have the same slug ("Sony" and "sony" are the same brand).
 */
class BrandName implements ValidationRule
{
    public const MIN_SLUG_LENGTH = 2;

    public function __construct(private ?Brand $ignore = null) {}

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        if (preg_match('/[\p{Han}\p{Hiragana}\p{Katakana}]/u', $value)) {
            $fail(trans('The brand name cannot contain Chinese or Japanese characters.'));

            return;
        }

        if (preg_match('/(?![©®™])[\p{Extended_Pictographic}\p{Regional_Indicator}]/u', $value)) {
            $fail(trans('The brand name cannot contain emoji.'));

            return;
        }

        $slug = Str::slug($value);

        if (Str::length($slug) < self::MIN_SLUG_LENGTH) {
            $fail(trans('The brand name must contain at least :count letters or numbers.', ['count' => self::MIN_SLUG_LENGTH]));

            return;
        }

        $isTaken = Brand::query()
            ->where('slug', $slug)
            ->when($this->ignore, fn ($query) => $query->whereKeyNot($this->ignore->getKey()))
            ->exists();

        if ($isTaken) {
            $fail(trans('This brand name is already in use.'));
        }
    }
}
