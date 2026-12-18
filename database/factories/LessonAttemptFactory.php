<?php

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\LessonAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LessonAttempt>
 */
class LessonAttemptFactory extends Factory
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
            'lesson_id' => Lesson::factory(),
            'duration_seconds' => 120,
            'characters_typed' => 20,
            'errors' => 0,
            'wpm' => 20,
            'accuracy' => 100,
            'passed' => true,
            'started_at' => now()->subMinutes(2),
            'completed_at' => now(),
        ];
    }
}
