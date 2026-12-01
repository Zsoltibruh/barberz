<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'minimum_duration' => fake()->numberBetween(3, 24) * 5,
            'minimum_price' => fake()->numberBetween(4, 8) * 500,
            'currency' => 'HUF',
        ];
    }
}
