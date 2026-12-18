<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Package;
use App\Services\LessonAccessService;
use Illuminate\Contracts\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('courses.index', [
            'courses' => Course::published()
                ->withCount('modules')
                ->orderBy('position')
                ->paginate(9),
        ]);
    }

    public function show(Course $course, LessonAccessService $access): View
    {
        abort_unless($course->is_published, 404);

        $course->load([
            'modules.lessons' => fn ($query) => $query->published(),
            'modules.lessons.prerequisites:id',
        ]);

        return view('courses.show', [
            'course' => $course,
            'accessibleLessonIds' => $access->accessibleLessonIds(auth()->user(), $course),
            'packages' => Package::query()
                ->where('is_active', true)
                ->whereHas('courses', fn ($query) => $query->whereKey($course->id))
                ->orderBy('position')
                ->get(),
        ]);
    }
}
