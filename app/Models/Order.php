<?php

namespace App\Models;

use App\Enums\OrderStatusEnum;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'total',
        'address_title',
        'address_city',
        'address_district',
        'address_line',
        'address_phone',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'status' => OrderStatusEnum::class,
            'total' => 'decimal:2',
        ];
    }

    // region Relation
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    // endregion

    /**
     * Order number shown to the user, built from the id: NX-2026-00001
     */
    public function orderNumber(): string
    {
        return sprintf('NX-%s-%05d', $this->created_at->format('Y'), $this->id);
    }
}
