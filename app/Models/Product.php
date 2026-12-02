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
    use HasFactory, HasTags, SoftDeletes;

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

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
            'stock' => 'integer',
            'brand_id' => 'integer',
            'seller_id' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function getTagClassName(): string
    {
        return Tag::class;
    }

    // region Relation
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
    // endregion

    // Hooks
    public static function boot(): void
    {
        parent::boot();

        static::saving(function (Product $product): void {
            if ($product->isDirty('name') || empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });

        static::deleted(function (Product $product): void {
            $product->update([
                'slug' => $product->slug.'-deleted-'.Str::uuid(),
            ]);
        });
    }
}
