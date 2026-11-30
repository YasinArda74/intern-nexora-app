<?php

namespace App\Models;

use App\Enums\SellerStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerStatusHistory extends Model
{
    protected $fillable = [
        'seller_id',
        'from_status',
        'to_status',
        'reason',
        'changed_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from_status' => SellerStatusEnum::class,
            'to_status' => SellerStatusEnum::class,
        ];
    }

    // region Relation
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
    // endregion
}
