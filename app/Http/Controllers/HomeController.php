<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Package;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'courses' => Course::published()
                ->withCount('modules')
                ->orderBy('position')
                ->limit(3)
                ->get(),
            'packages' => Package::query()
                ->where('is_active', true)
                ->withCount('courses')
                ->orderBy('position')
                ->get(),
            'firstFreeLesson' => Lesson::query()
                ->published()
                ->where('is_free', true)
                ->orderBy('id')
                ->first(),
        ]);
    }
}
