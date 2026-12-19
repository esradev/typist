<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class LessonAccessService
{
    public function canAccess(?User $user, Lesson $lesson): bool
    {
        $lesson->loadMissing(['module.course', 'prerequisites:id']);

        if (! $lesson->is_published || ! $lesson->module->course->is_published) {
            return false;
        }

        $prerequisiteIds = $lesson->prerequisites->modelKeys();

        if ($prerequisiteIds !== []) {
            if ($user === null) {
                return false;
            }

            $completedPrerequisiteCount = $user->lessonAttempts()
                ->whereIn('lesson_id', $prerequisiteIds)
                ->where('passed', true)
                ->distinct()
                ->count('lesson_id');

            if ($completedPrerequisiteCount !== count($prerequisiteIds)) {
                return false;
            }
        }

        return $lesson->is_free || (
            $user !== null && $this->hasActiveCourseAccess($user, $lesson->module->course_id)
        );
    }

    /**
     * @return list<int>
     */
    public function accessibleLessonIds(?User $user, Course $course): array
    {
        $course->loadMissing('modules.lessons.prerequisites:id');

        if (! $course->is_published) {
            return [];
        }

        $lessons = $course->modules->flatMap(fn ($module) => $module->lessons);

        if ($lessons->isEmpty()) {
            return [];
        }

        $prerequisiteIds = $lessons
            ->flatMap(fn (Lesson $lesson) => $lesson->prerequisites->modelKeys())
            ->unique()
            ->values();

        $completedLessonIds = $user === null || $prerequisiteIds->isEmpty()
            ? []
            : $user->lessonAttempts()
                ->whereIn('lesson_id', $prerequisiteIds)
                ->where('passed', true)
                ->distinct()
                ->pluck('lesson_id')
                ->map(static fn (int|string $lessonId): int => (int) $lessonId)
                ->all();

        $hasCourseAccess = $user !== null && $this->hasActiveCourseAccess($user, $course->id);

        return $lessons
            ->filter(fn (Lesson $lesson): bool => (
                ($lesson->is_free || $hasCourseAccess)
                && $lesson->prerequisites->every(
                    fn (Lesson $prerequisite): bool => in_array($prerequisite->id, $completedLessonIds, true),
                )
            ))
            ->pluck('id')
            ->map(static fn (int|string $lessonId): int => (int) $lessonId)
            ->values()
            ->all();
    }

    private function hasActiveCourseAccess(User $user, int $courseId): bool
    {
        return $user->orders()
            ->where('status', Order::STATUS_PAID)
            ->where(fn (Builder $query) => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>', now()))
            ->whereHas('package.courses', fn (Builder $query) => $query->whereKey($courseId))
            ->exists();
    }
}
