<?php

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\LessonAttempt;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('the dashboard shows learning progress, recent results, and the current streak', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create(['title' => 'تایپ پایه']);
    $module = CourseModule::factory()->create(['course_id' => $course->id]);
    $firstLesson = Lesson::factory()->create([
        'course_module_id' => $module->id,
        'title' => 'تمرین آغازین',
        'is_free' => true,
        'position' => 1,
    ]);
    $nextLesson = Lesson::factory()->create([
        'course_module_id' => $module->id,
        'title' => 'تمرین بعدی',
        'is_free' => true,
        'position' => 2,
    ]);

    LessonAttempt::factory()->create([
        'user_id' => $user->id,
        'lesson_id' => $firstLesson->id,
        'wpm' => 30,
        'accuracy' => 96,
        'passed' => true,
        'started_at' => now()->subDay()->subMinutes(2),
        'completed_at' => now()->subDay(),
    ]);
    LessonAttempt::factory()->create([
        'user_id' => $user->id,
        'lesson_id' => $firstLesson->id,
        'wpm' => 40,
        'accuracy' => 98,
        'passed' => true,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('تایپ پایه')
        ->assertSee('تمرین آغازین')
        ->assertSee('تمرین بعدی')
        ->assertSee('30')
        ->assertSee('97')
        ->assertSee('2 روز پیاپی');
});
