<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Детское кресло', 'GPS-навигатор', 'Полная страховка',
                'Дополнительные помошники', 'Расширенная система мультимедиа',
            ]),
            'price' => fake()->randomFloat(2, 5, 50),
        ];
    }
}