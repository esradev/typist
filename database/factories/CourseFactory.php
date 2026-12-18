<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(),
            'level' => fake()->randomElement(['beginner', 'intermediate', 'advanced']),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'estimated_minutes' => 60,
            'position' => 1,
            'is_published' => true,
        ];
    }
}
