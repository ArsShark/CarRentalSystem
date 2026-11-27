<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    public function definition(): array
    {
        [$brand, $model] = fake()->randomElement([
            ['Toyota', 'Corolla'],
            ['Volkswagen', 'Passat'],
            ['Kia', 'Rio'],
            ['Hyundai', 'Solaris'],
            ['Skoda', 'Octavia'],
            ['Renault', 'Logan'],
            ['BMW', 'X5'],
            ['Audi', 'A4'],
        ]);

        return [
            'brand' => $brand,
            'model' => $model,
            'year' => fake()->numberBetween(2015, 2025),
            'color' => fake()->randomElement(['белый', 'чёрный', 'серебристый', 'синий', 'красный', 'серый']),
            'price_per_day' => fake()->randomFloat(2, 40, 250),
            'status' => 'available',
            'image' => null,
        ];
    }

    public function maintenance(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'maintenance']);
    }
}