<?php

namespace Database\Factories;

use App\Models\CourseModule;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_module_id' => CourseModule::factory(),
            'title' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(),
            'instructions' => 'با تمرکز و بدون نگاه کردن به صفحه‌کلید تایپ کنید.',
            'content' => 'تمرین تایپ فارسی',
            'duration_seconds' => 120,
            'passing_accuracy' => 90,
            'passing_wpm' => 0,
            'position' => 1,
            'is_free' => false,
            'is_published' => true,
        ];
    }
}
