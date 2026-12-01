<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Tags\HasTags;

class Product extends Model
{
    use HasFactory ,HasTags ,SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'brand_id',
        'seller_id',
        'is_active',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'stock' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            $base = Str::slug($product->name) ?: 'product';
            $slug = $base;
            $i = 2;
            while (static::withTrashed()->where('slug', $slug)->whereKeyNot($product->getKey())->exists()) {
                $slug = "{$base}-{$i}";
                $i++;
            }
            $product->slug = $slug;
        });

    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function getTagClassName(): string
    {
        return Tag::class;
    }
}
