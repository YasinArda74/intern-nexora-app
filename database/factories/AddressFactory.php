<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Address>
 */
class AddressFactory extends Factory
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
            'title' => $this->faker->randomElement(['Ev', 'İş', 'Yazlık']),
            'city' => 'Denizli',
            'district' => $this->faker->randomElement(['Pamukkale', 'Merkezefendi']),
            'address_line' => $this->faker->streetAddress(),
            'phone' => $this->faker->numerify('05## ### ## ##'),
            'is_default' => false,
        ];
    }
}
