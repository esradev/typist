<?php

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\User;
use Livewire\Livewire;

it('completes a free lesson and saves the attempt', function () {
    $this->freezeTime();

    $course = Course::factory()->create();
    $module = CourseModule::factory()->for($course)->create();
    $lesson = Lesson::factory()
        ->for($module, 'module')
        ->create([
            'title' => 'Home row',
            'content' => 'سلام دنیا',
            'is_free' => true,
            'is_published' => true,
        ]);
    $user = User::factory()->create();

    $this->actingAs($user);

    $component = Livewire::test('pages::learn.lesson', ['lesson' => $lesson]);

    $this->travel(30)->seconds();

    $component
        ->set('typedText', 'سلام دنیا')
        ->call('complete')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('lesson_attempts', [
        'user_id' => $user->id,
        'lesson_id' => $lesson->id,
        'duration_seconds' => 30,
        'characters_typed' => 10,
        'errors' => 0,
        'passed' => true,
    ]);
});
