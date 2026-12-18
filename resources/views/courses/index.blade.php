@extends('layouts.public')

@section('title', 'دوره‌های تایپ فارسی | تایپیست')

@section('content')
    <main class="mx-auto min-h-[70vh] max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="font-bold text-teal-700">دوره‌ها</p>
            <h1 class="mt-2 text-4xl font-black tracking-tight text-slate-950">مسیر مناسب خودت را پیدا کن</h1>
            <p class="mt-4 text-lg leading-8 text-slate-600">درس‌ها از آشنایی با صفحه‌کلید شروع می‌شوند و تا تمرین‌های پیشرفته ادامه دارند.</p>
        </div>
        <div class="mt-9 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($courses as $course)
                <a href="{{ route('courses.show', $course) }}" wire:key="course-{{ $course->id }}" wire:navigate class="group rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-teal-300 hover:shadow-lg">
                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-bold text-teal-800">{{ ['beginner' => 'مقدماتی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'][$course->level] ?? $course->level }}</span>
                    <h2 class="mt-5 text-xl font-black text-slate-950 group-hover:text-teal-800">{{ $course->title }}</h2>
                    <p class="mt-3 min-h-14 leading-7 text-slate-600">{{ $course->summary }}</p>
                    <p class="mt-5 text-sm font-semibold text-slate-500">{{ $course->modules_count }} بخش · حدود {{ $course->estimated_minutes }} دقیقه</p>
                </a>
            @empty
                <div class="rounded-3xl border border-dashed border-slate-300 p-8 text-slate-600 md:col-span-3">هنوز دوره‌ای منتشر نشده است.</div>
            @endforelse
        </div>
        <div class="mt-8">{{ $courses->links() }}</div>
    </main>
@endsection
