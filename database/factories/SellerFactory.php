<?php

namespace Database\Factories;

use App\Enums\SellerStatusEnum;
use App\Enums\SellerUserRoleEnum;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * @extends Factory<Seller>
 */
class SellerFactory extends Factory
{
    /**
     * @var array<string, list<string>>
     */
    private const CITY_DISTRICTS = [
        'İstanbul' => ['Kadıköy', 'Beşiktaş', 'Şişli', 'Üsküdar', 'Bakırköy'],
        'Ankara' => ['Çankaya', 'Keçiören', 'Yenimahalle'],
        'İzmir' => ['Konak', 'Karşıyaka', 'Bornova'],
        'Bursa' => ['Nilüfer', 'Osmangazi'],
        'Denizli' => ['Pamukkale', 'Merkezefendi'],
    ];

    /**
     * @var list<string>
     */
    private const COMPANY_SUFFIXES = ['Ltd. Şti.', 'A.Ş.', 'Tic. Ltd. Şti.', 'San. ve Tic. A.Ş.'];

    public function definition(): array
    {
        $name = Str::title($this->faker->unique()->words(2, true));
        $city = $this->faker->randomElement(array_keys(self::CITY_DISTRICTS));

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->sentence(12),
            'email' => $this->faker->unique()->companyEmail(),
            'phone' => $this->faker->numerify('05## ### ## ##'),
            'company_name' => $name.' '.$this->faker->randomElement(self::COMPANY_SUFFIXES),
            'tax_number' => $this->faker->unique()->numerify('##########'),
            'tax_office' => $this->faker->randomElement(self::CITY_DISTRICTS[$city]),
            'iban' => 'TR'.$this->faker->numerify(str_repeat('#', 24)),
            'city' => $city,
            'district' => $this->faker->randomElement(self::CITY_DISTRICTS[$city]),
            'address' => $this->faker->streetAddress(),
            'status' => SellerStatusEnum::PENDING,
            'approved_at' => null,
        ];
    }

    /**
     * Write a status history that matches the seller's final status.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Seller $seller): void {
            $steps = match ($seller->status) {
                SellerStatusEnum::PENDING => [[null, SellerStatusEnum::PENDING, null]],
                SellerStatusEnum::APPROVED => [
                    [null, SellerStatusEnum::PENDING, null],
                    [SellerStatusEnum::PENDING, SellerStatusEnum::APPROVED, null],
                ],
                SellerStatusEnum::REJECTED => [
                    [null, SellerStatusEnum::PENDING, null],
                    [SellerStatusEnum::PENDING, SellerStatusEnum::REJECTED, null],
                ],
                SellerStatusEnum::SUSPENDED => [
                    [null, SellerStatusEnum::PENDING, null],
                    [SellerStatusEnum::PENDING, SellerStatusEnum::APPROVED, null],
                    [SellerStatusEnum::APPROVED, SellerStatusEnum::SUSPENDED, 'Müşteri şikayetleri inceleniyor.'],
                ],
            };

            foreach ($steps as [$from, $to, $reason]) {
                $seller->statusHistories()->create([
                    'from_status' => $from,
                    'to_status' => $to,
                    'reason' => $reason,
                ]);
            }
        });
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SellerStatusEnum::PENDING,
            'approved_at' => null,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SellerStatusEnum::APPROVED,
            'approved_at' => now()->subDays(rand(1, 365)),
        ]);
    }

    public function rejected(?string $reason = null): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SellerStatusEnum::REJECTED,
            'approved_at' => null,
        ])->afterCreating(function (Seller $seller) use ($reason): void {
            $seller->statusHistories()
                ->where('to_status', SellerStatusEnum::REJECTED)
                ->update(['reason' => $reason ?? 'Vergi levhası bilgileri doğrulanamadı.']);
        });
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SellerStatusEnum::SUSPENDED,
            'approved_at' => now()->subDays(rand(30, 365)),
        ]);
    }

    /**
     * Attach an owner (and optional staff). Users of approved and suspended stores get the seller role.
     */
    public function withOwner(?User $owner = null, int $staffCount = 0): static
    {
        return $this->afterCreating(function (Seller $seller) use ($owner, $staffCount): void {
            $seller->users()->attach($owner ?? User::factory()->create(), ['role' => SellerUserRoleEnum::OWNER->value]);

            if ($staffCount > 0) {
                $seller->users()->attach(
                    User::factory($staffCount)->create(),
                    ['role' => SellerUserRoleEnum::STAFF->value],
                );
            }

            if (in_array($seller->status, [SellerStatusEnum::APPROVED, SellerStatusEnum::SUSPENDED], true)) {
                $sellerRole = Role::findOrCreate('seller');

                $seller->users->each(fn (User $user) => $user->assignRole($sellerRole));
            }
        });
    }
}
