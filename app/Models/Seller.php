<?php

namespace App\Models;

use App\Enums\SellerStatusEnum;
use App\Enums\SellerUserRoleEnum;
use App\Notifications\SellerStatusChangedNotification;
use Database\Factories\SellerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;
use Spatie\Permission\Models\Role;

class Seller extends Model
{
    /** @use HasFactory<SellerFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'email',
        'phone',
        'city',
        'district',
        'address',
        'tax_number',
        'logo_path',
        'company_name',
        'tax_office',
        'iban',
        'status',
        'approved_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => SellerStatusEnum::class,
            'iban' => 'encrypted',
            'approved_at' => 'datetime',
        ];
    }

    // region Relation
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function owners(): BelongsToMany
    {
        return $this->users()->wherePivot('role', SellerUserRoleEnum::OWNER->value);
    }

    public function staff(): BelongsToMany
    {
        return $this->users()->wherePivot('role', SellerUserRoleEnum::STAFF->value);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(SellerStatusHistory::class)->latest('id');
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
    // endregion

    public function isApproved(): bool
    {
        return $this->status === SellerStatusEnum::APPROVED;
    }

    /**
     * Move the seller to a new status, write the history row and grant the seller role on approval.
     *
     * @throws LogicException when the transition is not allowed
     */
    public function transitionTo(SellerStatusEnum $status, ?User $changedBy, ?string $reason = null): void
    {
        if (! $this->status->canTransitionTo($status)) {
            throw new LogicException("Seller cannot move from {$this->status->value} to {$status->value}.");
        }

        DB::transaction(function () use ($status, $changedBy, $reason): void {
            $fromStatus = $this->status;

            $this->status = $status;

            if ($status === SellerStatusEnum::APPROVED && $this->approved_at === null) {
                $this->approved_at = now();
            }

            $this->save();

            $this->statusHistories()->create([
                'from_status' => $fromStatus,
                'to_status' => $status,
                'reason' => $reason,
                'changed_by' => $changedBy?->id,
            ]);

            if ($status === SellerStatusEnum::APPROVED) {
                $sellerRole = Role::findOrCreate('seller');

                $this->users->each(fn (User $user) => $user->assignRole($sellerRole));
            }
        });

        if ($status !== SellerStatusEnum::PENDING) {
            $this->owners->each(fn (User $owner) => $owner->notify(new SellerStatusChangedNotification($this, $reason)));
        }
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (Seller $seller): void {
            $seller->slug = Str::slug($seller->name) ?: 'seller';
        });
    }
}
