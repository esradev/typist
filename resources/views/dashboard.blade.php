@extends('layouts.public')

@section('title', 'داشبورد یادگیری | تایپیست')

@section('description', 'پیشرفت، تمرین‌ها، دوره‌ها و خریدهای خود را در داشبورد تایپیست دنبال کنید.')

@section('content')
    <main class="mx-auto min-h-[70vh] max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <section class="flex flex-col gap-6 rounded-3xl bg-slate-950 p-6 text-white sm:flex-row sm:items-center sm:justify-between sm:p-9">
            <div>
                <p class="font-bold text-teal-200">داشبورد یادگیری</p>
                <h1 class="mt-2 text-3xl font-black tracking-tight sm:text-4xl">سلام {{ $user->name }}، آمادهٔ تمرینی؟</h1>
                <p class="mt-3 max-w-2xl leading-7 text-slate-300">پیشرفتت را ببین و با یک تمرین کوتاه، مسیرت را ادامه بده.</p>
            </div>
            @if ($continueLesson)
                <a href="{{ route('lessons.show', $continueLesson) }}" wire:navigate class="shrink-0 rounded-xl bg-teal-400 px-5 py-3 text-center font-black text-slate-950 transition hover:bg-teal-300">
                    ادامهٔ یادگیری
                </a>
            @else
                <a href="{{ route('courses.index') }}" wire:navigate class="shrink-0 rounded-xl bg-teal-400 px-5 py-3 text-center font-black text-slate-950 transition hover:bg-teal-300">
                    دیدن دوره‌ها
                </a>
            @endif
        </section>

        <section class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="خلاصهٔ عملکرد">
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm font-semibold text-slate-500">سرعت میانگین</p>
                <p class="mt-2 text-3xl font-black text-slate-950">{{ number_format($averageWpm) }} <span class="text-base font-bold text-slate-500">کلمه/دقیقه</span></p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm font-semibold text-slate-500">دقت میانگین</p>
                <p class="mt-2 text-3xl font-black text-slate-950">{{ number_format($averageAccuracy) }}٪</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm font-semibold text-slate-500">درس‌های گذرانده</p>
                <p class="mt-2 text-3xl font-black text-slate-950">{{ number_format($passedLessonsCount) }}</p>
                <p class="mt-1 text-sm text-slate-500">از {{ number_format($completedAttemptsCount) }} تلاش ثبت‌شده</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <p class="text-sm font-semibold text-slate-500">روزهای پیاپی تمرین</p>
                <p class="mt-2 text-3xl font-black text-slate-950">{{ number_format($learningStreak) }} <span class="text-base font-bold text-slate-500">روز</span></p>
            </article>
        </section>

        <div class="mt-7 grid gap-7 lg:grid-cols-[minmax(0,1.5fr)_minmax(18rem,0.8fr)]">
            <section>
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="font-bold text-teal-700">مسیر یادگیری</p>
                        <h2 class="mt-1 text-2xl font-black text-slate-950">دوره‌های تو</h2>
                    </div>
                    <a href="{{ route('courses.index') }}" wire:navigate class="text-sm font-bold text-teal-800 hover:text-teal-950">همهٔ دوره‌ها</a>
                </div>

                <div class="mt-4 flex flex-col gap-4">
                    @forelse ($courseProgress as $progress)
                        <article wire:key="course-progress-{{ $progress['course']->id }}" class="rounded-2xl border border-slate-200 bg-white p-5">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    <a href="{{ route('courses.show', $progress['course']) }}" wire:navigate class="font-black text-slate-950 hover:text-teal-800">
                                        {{ $progress['course']->title }}
                                    </a>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $progress['completed_lessons_count'] }} از {{ $progress['accessible_lessons_count'] }} درس قابل‌دسترسی گذرانده شده
                                    </p>
                                    @if ($progress['next_lesson'])
                                        <p class="mt-1 text-sm text-teal-800">درس بعدی: {{ $progress['next_lesson']->title }}</p>
                                    @endif
                                </div>
                                @if ($progress['next_lesson'])
                                    <a href="{{ route('lessons.show', $progress['next_lesson']) }}" wire:navigate class="rounded-xl bg-teal-50 px-4 py-2 text-sm font-bold text-teal-900 hover:bg-teal-100">
                                        {{ $progress['completed_lessons_count'] === 0 ? 'شروع درس' : 'ادامهٔ درس' }}
                                    </a>
                                @elseif ($progress['accessible_lessons_count'] > 0)
                                    <span class="rounded-xl bg-emerald-50 px-4 py-2 text-sm font-bold text-emerald-800">تکمیل‌شده</span>
                                @else
                                    <a href="{{ route('courses.show', $progress['course']) }}" wire:navigate class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-200">
                                        مشاهدهٔ دوره
                                    </a>
                                @endif
                            </div>
                            <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="{{ $progress['progress'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="پیشرفت دورهٔ {{ $progress['course']->title }}">
                                <div class="h-full rounded-full bg-teal-600 transition-all" style="width: {{ $progress['progress'] }}%"></div>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-7 text-slate-600">
                            هنوز دوره‌ای منتشر نشده است. به‌زودی مسیرهای یادگیری اینجا نمایش داده می‌شوند.
                        </div>
                    @endforelse
                </div>
            </section>

            <aside class="flex flex-col gap-7">
                <section class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-bold text-teal-700">پیوستگی</p>
                            <h2 class="mt-1 text-xl font-black text-slate-950">فعالیت این هفته</h2>
                        </div>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-sm font-bold text-amber-800">{{ $learningStreak }} روز پیاپی</span>
                    </div>
                    @php($maxDailyAttempts = max($activityDays->max('attempts'), 1))
                    <div class="mt-6 grid h-32 grid-cols-7 items-end gap-2" role="img" aria-label="تعداد تمرین‌ها در هفت روز اخیر">
                        @foreach ($activityDays as $day)
                            <div wire:key="activity-{{ $day['date'] }}" class="flex h-full flex-col items-center justify-end gap-2">
                                <span class="text-xs font-semibold text-slate-500">{{ $day['attempts'] ?: '' }}</span>
                                <div class="w-full rounded-t-md bg-teal-100" style="height: {{ $day['attempts'] ? max(12, (int) (($day['attempts'] / $maxDailyAttempts) * 100)) : 5 }}%">
                                    @if ($day['attempts'])
                                        <div class="h-full rounded-t-md bg-teal-600"></div>
                                    @endif
                                </div>
                                <span class="text-xs text-slate-500">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-bold text-teal-700">دسترسی‌ها</p>
                            <h2 class="mt-1 text-xl font-black text-slate-950">بسته‌های فعال</h2>
                        </div>
                        <a href="{{ route('home') }}#packages" class="text-sm font-bold text-teal-800 hover:text-teal-950">خرید بسته</a>
                    </div>
                    <div class="mt-4 flex flex-col divide-y divide-slate-100">
                        @forelse ($activeOrders as $order)
                            <div wire:key="active-order-{{ $order->id }}" class="py-3 first:pt-0 last:pb-0">
                                <p class="font-bold text-slate-900">{{ $order->package_name }}</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $order->expires_at ? 'فعال تا '.$order->expires_at->format('Y/m/d') : 'دسترسی بدون محدودیت زمانی' }}
                                </p>
                            </div>
                        @empty
                            <p class="pt-4 text-sm leading-6 text-slate-600">هنوز بستهٔ فعالی نداری. درس‌های رایگان را شروع کن یا بسته‌ای را برای دسترسی کامل انتخاب کن.</p>
                        @endforelse
                    </div>
                </section>
            </aside>
        </div>

        <div class="mt-7 grid gap-7 lg:grid-cols-2">
            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-teal-700">گزارش عملکرد</p>
                        <h2 class="mt-1 text-xl font-black text-slate-950">آخرین تمرین‌ها</h2>
                    </div>
                </div>
                <div class="mt-4 flex flex-col divide-y divide-slate-100">
                    @forelse ($recentAttempts as $attempt)
                        <div wire:key="attempt-{{ $attempt->id }}" class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                            <div>
                                <p class="font-bold text-slate-900">{{ $attempt->lesson->title }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $attempt->lesson->module->course->title }} · {{ $attempt->completed_at->format('Y/m/d') }}</p>
                            </div>
                            <div class="text-left text-sm">
                                <p class="font-bold text-slate-900">{{ number_format((int) round($attempt->wpm)) }} کلمه/دقیقه</p>
                                <p class="mt-1 {{ $attempt->passed ? 'text-emerald-700' : 'text-slate-500' }}">{{ number_format((int) round($attempt->accuracy)) }}٪ دقت · {{ $attempt->passed ? 'قبول‌شده' : 'نیاز به تمرین' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="pt-4 text-sm leading-6 text-slate-600">هنوز تمرینی ثبت نشده است. اولین درس را شروع کن تا گزارش عملکردت اینجا نمایش داده شود.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-teal-700">پرداخت‌ها</p>
                        <h2 class="mt-1 text-xl font-black text-slate-950">تراکنش‌های اخیر</h2>
                    </div>
                </div>
                <div class="mt-4 flex flex-col divide-y divide-slate-100">
                    @forelse ($recentOrders as $order)
                        <div wire:key="order-{{ $order->id }}" class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                            <div>
                                <p class="font-bold text-slate-900">{{ $order->package_name }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $order->created_at->format('Y/m/d') }} · {{ number_format(intdiv($order->amount_irr, 10)) }} تومان</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $order->status === \App\Models\Order::STATUS_PAID ? 'bg-emerald-50 text-emerald-800' : ($order->status === \App\Models\Order::STATUS_FAILED ? 'bg-rose-50 text-rose-800' : 'bg-amber-50 text-amber-800') }}">
                                {{ match ($order->status) {
                                    \App\Models\Order::STATUS_PAID => 'پرداخت‌شده',
                                    \App\Models\Order::STATUS_FAILED => 'ناموفق',
                                    default => 'در انتظار پرداخت',
                                } }}
                            </span>
                        </div>
                    @empty
                        <p class="pt-4 text-sm leading-6 text-slate-600">تراکنشی نداری. خریدها و رسیدهای پرداختت بعد از ثبت، در همین بخش نمایش داده می‌شوند.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="mt-7 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5">
            <div>
                <p class="font-black text-slate-950">تنظیمات حساب</p>
                <p class="mt-1 text-sm text-slate-600">اطلاعات شخصی و امنیت حساب خود را مدیریت کن.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('profile.edit') }}" wire:navigate class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">ویرایش حساب</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-xl px-4 py-2.5 text-sm font-bold text-rose-700 hover:bg-rose-50">خروج</button>
                </form>
            </div>
        </div>
    </main>
@endsection
