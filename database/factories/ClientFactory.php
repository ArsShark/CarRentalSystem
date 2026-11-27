<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'passport' => strtoupper(fake()->unique()->bothify('??#######')),
            'phone' => fake()->phoneNumber(),
            'license_number' => strtoupper(fake()->unique()->bothify('?? ######')),
        ];
    }
}