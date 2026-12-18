<?php

namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Package>
 */
class PackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(2),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->sentence(),
            'price_irr' => 14900000,
            'access_days' => 365,
            'is_active' => true,
            'position' => 1,
        ];
    }
}
