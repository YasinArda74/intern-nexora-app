<?php

namespace Database\Factories;

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => OrderStatusEnum::PLACED,
            'total' => $this->faker->randomFloat(2, 10, 5000),
            'address_title' => 'Ev',
            'address_city' => 'Denizli',
            'address_district' => 'Pamukkale',
            'address_line' => $this->faker->streetAddress(),
            'address_phone' => $this->faker->numerify('05## ### ## ##'),
        ];
    }
}
