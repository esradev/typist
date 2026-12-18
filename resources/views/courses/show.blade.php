@extends('layouts.public')

@section('title', $course->title.' | تایپیست')

@section('content')
    <main class="mx-auto min-h-[70vh] max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_21rem]">
            <div>
                <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-teal-800 hover:text-teal-950" wire:navigate>همهٔ دوره‌ها</a>
                <div class="mt-5 max-w-3xl">
                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-bold text-teal-800">{{ ['beginner' => 'مقدماتی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'][$course->level] ?? $course->level }}</span>
                    <h1 class="mt-4 text-4xl font-black tracking-tight text-slate-950">{{ $course->title }}</h1>
                    <p class="mt-4 text-lg leading-8 text-slate-600">{{ $course->description }}</p>
                </div>

                <section class="mt-10">
                    <h2 class="text-2xl font-black text-slate-950">محتوای دوره</h2>
                    <div class="mt-5 flex flex-col gap-5">
                        @foreach ($course->modules as $module)
                            <article wire:key="module-{{ $module->id }}" class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                                <div class="border-b border-slate-100 px-6 py-5">
                                    <h3 class="text-lg font-black text-slate-900">{{ $module->title }}</h3>
                                    @if ($module->summary)
                                        <p class="mt-2 text-sm leading-7 text-slate-600">{{ $module->summary }}</p>
                                    @endif
                                </div>
                                <ol class="divide-y divide-slate-100">
                                    @foreach ($module->lessons as $lesson)
                                        @php($isAccessible = in_array($lesson->id, $accessibleLessonIds, true))
                                        <li wire:key="lesson-{{ $lesson->id }}" class="flex flex-wrap items-center justify-between gap-4 px-6 py-4">
                                            <div>
                                                <p class="font-bold text-slate-900">{{ $lesson->title }}</p>
                                                <p class="mt-1 text-sm text-slate-500">{{ $lesson->duration_seconds }} ثانیه تمرین · {{ $lesson->is_free ? 'رایگان' : 'بخشی از دوره' }}</p>
                                            </div>
                                            @if ($isAccessible)
                                                <a href="{{ route('lessons.show', $lesson) }}" wire:navigate class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white hover:bg-teal-800">شروع درس</a>
                                            @else
                                                <span class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-500">{{ $lesson->is_free ? 'درس‌های قبلی را بگذرانید' : 'قفل‌شده' }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ol>
                            </article>
                        @endforeach
                    </div>
                </section>
            </div>

            <aside class="flex flex-col gap-5">
                <div class="rounded-3xl bg-slate-950 p-6 text-white">
                    <p class="text-sm font-semibold text-teal-200">دربارهٔ مسیر</p>
                    <p class="mt-3 leading-7 text-slate-300">{{ $course->summary }}</p>
                    <p class="mt-5 border-t border-white/10 pt-5 text-sm text-slate-300">زمان پیشنهادی: حدود {{ $course->estimated_minutes }} دقیقه</p>
                </div>
                @if ($packages->isNotEmpty())
                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-black text-slate-950">باز کردن درس‌های قفل‌شده</h2>
                        @error('checkout')
                            <p role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-800">{{ $message }}</p>
                        @enderror
                        <div class="mt-4 flex flex-col gap-4">
                            @foreach ($packages as $package)
                                <div wire:key="package-{{ $package->id }}" class="border-t border-slate-100 pt-4 first:border-0 first:pt-0">
                                    <p class="font-bold text-slate-900">{{ $package->name }}</p>
                                    <p class="mt-1 text-sm text-slate-600">{{ number_format((int) ($package->price_irr / 10)) }} تومان</p>
                                    @auth
                                        <form method="POST" action="{{ route('packages.checkout', $package) }}" class="mt-3">
                                            @csrf
                                            <button type="submit" class="w-full rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-teal-800">خرید بسته</button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="mt-3 block rounded-xl bg-teal-700 px-4 py-2.5 text-center text-sm font-bold text-white hover:bg-teal-800" wire:navigate>برای خرید وارد شوید</a>
                                    @endauth
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </main>
@endsection
