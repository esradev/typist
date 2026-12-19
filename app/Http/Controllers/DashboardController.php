<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\Order;
use App\Models\User;
use App\Services\LessonAccessService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function __invoke(Request $request, LessonAccessService $lessonAccess): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $attemptStats = $user->lessonAttempts()
            ->whereNotNull('completed_at')
            ->selectRaw(
                'COUNT(*) as completed_attempts, COALESCE(AVG(wpm), 0) as average_wpm, COALESCE(AVG(accuracy), 0) as average_accuracy',
            )
            ->first();

        $passedLessonIds = $user->lessonAttempts()
            ->where('passed', true)
            ->whereNotNull('completed_at')
            ->distinct()
            ->pluck('lesson_id')
            ->map(static fn (int|string $lessonId): int => (int) $lessonId);

        $dailyActivity = $user->lessonAttempts()
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', now()->subDays(364)->startOfDay())
            ->selectRaw('DATE(completed_at) as activity_date, COUNT(*) as attempts_count')
            ->groupBy('activity_date')
            ->orderByDesc('activity_date')
            ->get();

        $activityCounts = $dailyActivity->pluck('attempts_count', 'activity_date');
        $activityDates = $dailyActivity->pluck('activity_date')->flip();
        $today = now()->startOfDay();
        $streakCursor = $activityDates->has($today->toDateString())
            ? $today
            : ($activityDates->has($today->copy()->subDay()->toDateString()) ? $today->copy()->subDay() : null);
        $learningStreak = 0;

        while ($streakCursor !== null && $activityDates->has($streakCursor->toDateString())) {
            $learningStreak++;
            $streakCursor = $streakCursor->subDay();
        }

        $activityDays = collect(range(6, 0))
            ->map(static function (int $daysAgo) use ($activityCounts): array {
                $date = now()->subDays($daysAgo)->toDateString();

                return [
                    'date' => $date,
                    'label' => now()->subDays($daysAgo)->locale('fa')->isoFormat('dd'),
                    'attempts' => (int) $activityCounts->get($date, 0),
                ];
            });

        $publishedCourses = Course::published()
            ->withCount('modules')
            ->with([
                'modules.lessons' => static fn (HasMany $query): HasMany => $query
                    ->published()
                    ->select(['id', 'course_module_id', 'title', 'slug', 'position', 'is_free']),
            ])
            ->orderBy('position')
            ->orderBy('id')
            ->limit(6)
            ->get();

        $courseProgress = $publishedCourses->map(
            function (Course $course) use ($lessonAccess, $passedLessonIds, $user): array {
                $accessibleLessonIds = $lessonAccess->accessibleLessonIds($user, $course);
                $accessibleLessons = $course->modules
                    ->flatMap(static fn (CourseModule $module): Collection => $module->lessons)
                    ->filter(static fn (Lesson $lesson): bool => in_array($lesson->id, $accessibleLessonIds, true))
                    ->values();
                $completedLessonsCount = $accessibleLessons
                    ->filter(static fn (Lesson $lesson): bool => $passedLessonIds->contains($lesson->id))
                    ->count();

                return [
                    'course' => $course,
                    'accessible_lessons_count' => $accessibleLessons->count(),
                    'completed_lessons_count' => $completedLessonsCount,
                    'progress' => $accessibleLessons->isEmpty()
                        ? 0
                        : (int) round(($completedLessonsCount / $accessibleLessons->count()) * 100),
                    'next_lesson' => $accessibleLessons->first(
                        static fn (Lesson $lesson): bool => ! $passedLessonIds->contains($lesson->id),
                    ),
                ];
            },
        );

        $continueLesson = $courseProgress->first(
            static fn (array $progress): bool => $progress['next_lesson'] instanceof Lesson,
        )['next_lesson'] ?? null;

        $activeOrders = $user->orders()
            ->where('status', Order::STATUS_PAID)
            ->where(static fn (Builder $query): Builder => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>', now()))
            ->latest('paid_at')
            ->limit(3)
            ->get();

        $recentOrders = $user->orders()
            ->latest()
            ->limit(5)
            ->get();

        $recentAttempts = $user->lessonAttempts()
            ->whereNotNull('completed_at')
            ->with('lesson.module.course')
            ->latest('completed_at')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'completedAttemptsCount' => (int) ($attemptStats->completed_attempts ?? 0),
            'averageWpm' => (int) round((float) ($attemptStats->average_wpm ?? 0)),
            'averageAccuracy' => (int) round((float) ($attemptStats->average_accuracy ?? 0)),
            'passedLessonsCount' => $passedLessonIds->count(),
            'learningStreak' => $learningStreak,
            'activityDays' => $activityDays,
            'courseProgress' => $courseProgress,
            'continueLesson' => $continueLesson,
            'activeOrders' => $activeOrders,
            'recentOrders' => $recentOrders,
            'recentAttempts' => $recentAttempts,
        ]);
    }
}
