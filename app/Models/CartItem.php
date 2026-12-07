<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'product_id' => 'integer',
            'quantity' => 'integer',
        ];
    }

    /**
     * Reason the line is excluded from the subtotal, or null when it is purchasable.
     */
    public function unavailableReason(): ?string
    {
        $product = $this->product;

        if ($product === null || $product->trashed() || ! $product->is_active) {
            return trans('This product is no longer for sale.');
        }

        if ($product->stock < 1) {
            return trans('Out of stock');
        }

        if ($this->quantity > $product->stock) {
            return trans('Only :count left in stock, please lower the quantity.', ['count' => $product->stock]);
        }

        return null;
    }

    public function lineTotal(): float
    {
        return (float) $this->product->price * $this->quantity;
    }

    // region Relation
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }
    // endregion
}
