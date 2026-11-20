<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'slug',
    ];

    // region Relation
    public function children(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            CategorySubcategory::class,
            'category_id',
            'subcategory_id'
        );
    }

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            CategorySubcategory::class,
            'subcategory_id',
            'category_id'
        );
    }

    // endregion

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category): void {
            $category->slug = Str::slug($category->name) ?: 'category';
        });
    }
}
