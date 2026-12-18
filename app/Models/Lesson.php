<?php

namespace App\Models;

use Database\Factories\LessonFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'course_module_id',
    'title',
    'slug',
    'instructions',
    'content',
    'duration_seconds',
    'passing_accuracy',
    'passing_wpm',
    'position',
    'is_free',
    'is_published',
])]
class Lesson extends Model
{
    /** @use HasFactory<LessonFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<CourseModule, $this>
     */
    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    /**
     * @return BelongsToMany<Lesson, $this>
     */
    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'lesson_prerequisites', 'lesson_id', 'prerequisite_lesson_id');
    }

    /**
     * @return BelongsToMany<Lesson, $this>
     */
    public function dependentLessons(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'lesson_prerequisites', 'prerequisite_lesson_id', 'lesson_id');
    }

    /**
     * @return HasMany<LessonAttempt, $this>
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(LessonAttempt::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_free' => 'boolean',
            'is_published' => 'boolean',
            'passing_accuracy' => 'float',
            'passing_wpm' => 'float',
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
