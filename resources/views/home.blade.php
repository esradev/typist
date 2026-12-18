@extends('layouts.public')

@section('title', 'تایپیست | آکادمی تایپ فارسی')
@section('description', 'با تمرین‌های مرحله‌ای و تعاملی، تایپ فارسی ده‌انگشتی را اصولی یاد بگیرید.')

@section('content')
    <main>
        <section class="relative overflow-hidden bg-slate-950 text-white">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(13,148,136,0.28),_transparent_52%)]"></div>
            <div class="relative mx-auto grid max-w-7xl gap-12 px-4 py-20 sm:px-6 sm:py-28 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:px-8">
                <div class="flex flex-col items-start gap-7">
                    <span class="rounded-full border border-teal-300/30 bg-teal-300/10 px-4 py-2 text-sm font-semibold text-teal-200">آکادمی آنلاین تایپ فارسی</span>
                    <h1 class="max-w-3xl text-4xl font-black leading-[1.4] tracking-tight sm:text-5xl lg:text-6xl">
                        سریع‌تر تایپ کن؛
                        <span class="text-teal-300">با دقت و اعتمادبه‌نفس.</span>
                    </h1>
                    <p class="max-w-2xl text-lg leading-9 text-slate-300">
                        تایپ ده‌انگشتی را از پایه و با تمرین‌های کوتاه و هدفمند یاد بگیر. پیشرفتت را ببین و هر روز یک قدم جلوتر برو.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('courses.index') }}" class="rounded-xl bg-teal-500 px-6 py-3.5 font-bold text-slate-950 transition hover:bg-teal-400" wire:navigate>دیدن مسیرهای یادگیری</a>
                        @if ($firstFreeLesson)
                            <a href="{{ route('lessons.show', $firstFreeLesson) }}" class="rounded-xl border border-white/20 px-6 py-3.5 font-bold text-white transition hover:bg-white/10" wire:navigate>امتحان یک درس رایگان</a>
                        @endif
                    </div>
                    <p class="text-sm text-slate-400">برای درس‌های رایگان، ثبت‌نام لازم نیست.</p>
                </div>
                <div class="rounded-[2rem] border border-white/10 bg-white/[0.06] p-5 shadow-2xl shadow-teal-950/30 backdrop-blur sm:p-8">
                    <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-5">
                        <div>
                            <p class="text-sm text-slate-400">تمرین امروز</p>
                            <p class="mt-1 text-xl font-bold">ردیف پایهٔ فارسی</p>
                        </div>
                        <span class="rounded-xl bg-teal-400/15 px-3 py-2 text-sm font-bold text-teal-200">آمادهٔ شروع</span>
                    </div>
                    <div dir="rtl" class="mt-6 rounded-2xl bg-slate-900 p-5 text-center text-2xl leading-[2.3] tracking-wide text-slate-400 sm:p-7">
                        <span class="rounded bg-teal-300/20 px-1 text-teal-100">تمرین</span>
                        آرام و پیوسته
                        <span class="rounded bg-white/10 px-1 text-white">نتیجه</span>
                        می‌دهد
                    </div>
                    <div class="mt-5 flex flex-wrap justify-center gap-2" dir="rtl">
                        @foreach (['ش', 'س', 'ی', 'ب', 'ل', 'ا', 'ت', 'ن', 'م', 'ک'] as $key)
                            <kbd wire:key="hero-key-{{ $loop->index }}" class="flex size-9 items-center justify-center rounded-lg border border-white/10 bg-slate-900 text-sm font-bold text-slate-200">{{ $key }}</kbd>
                        @endforeach
                    </div>
                    <p class="mt-5 text-center text-sm text-slate-400">بازخورد لحظه‌ای برای هر نویسه و انگشت مناسب</p>
                </div>
            </div>
        </section>

        <section id="method" class="mx-auto grid max-w-7xl gap-5 px-4 py-16 sm:px-6 md:grid-cols-3 lg:px-8">
            @foreach ([
                ['number' => '۰۱', 'title' => 'از جای درست شروع کن', 'body' => 'مسیر یادگیری از ردیف پایه آغاز می‌شود و قدم‌به‌قدم پیش می‌رود.'],
                ['number' => '۰۲', 'title' => 'با تمرین واقعی یاد بگیر', 'body' => 'هر درس متن و تمرین مشخص دارد؛ بازخورد سرعت، دقت و خطاها را می‌بینی.'],
                ['number' => '۰۳', 'title' => 'پیشرفتت را دنبال کن', 'body' => 'بعد از ورود، نتیجهٔ تمرین‌ها و درس‌های گذرانده‌شده در حساب تو می‌ماند.'],
            ] as $step)
                <article wire:key="method-{{ $step['number'] }}" class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                    <span class="text-sm font-black text-teal-700">{{ $step['number'] }}</span>
                    <h2 class="mt-4 text-xl font-black text-slate-950">{{ $step['title'] }}</h2>
                    <p class="mt-3 leading-8 text-slate-600">{{ $step['body'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="bg-white py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="font-bold text-teal-700">مسیرهای یادگیری</p>
                        <h2 class="mt-2 text-3xl font-black text-slate-950">از اولین کلید تا تایپ حرفه‌ای</h2>
                    </div>
                    <a href="{{ route('courses.index') }}" class="font-bold text-teal-800 hover:text-teal-950" wire:navigate>همهٔ دوره‌ها ←</a>
                </div>

                <div class="mt-8 grid gap-5 md:grid-cols-3">
                    @forelse ($courses as $course)
                        <a href="{{ route('courses.show', $course) }}" wire:key="course-{{ $course->id }}" wire:navigate class="group rounded-3xl border border-slate-200 bg-slate-50 p-6 transition hover:-translate-y-1 hover:border-teal-300 hover:bg-white hover:shadow-lg">
                            <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-bold text-teal-800">{{ ['beginner' => 'مقدماتی', 'intermediate' => 'متوسط', 'advanced' => 'پیشرفته'][$course->level] ?? $course->level }}</span>
                            <h3 class="mt-5 text-xl font-black text-slate-950 group-hover:text-teal-800">{{ $course->title }}</h3>
                            <p class="mt-3 min-h-16 leading-7 text-slate-600">{{ $course->summary }}</p>
                            <p class="mt-5 text-sm font-semibold text-slate-500">{{ $course->modules_count }} بخش · حدود {{ $course->estimated_minutes }} دقیقه</p>
                        </a>
                    @empty
                        <div class="rounded-3xl border border-dashed border-slate-300 p-8 text-slate-600 md:col-span-3">دوره‌ها به‌زودی در این بخش قرار می‌گیرند.</div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="packages" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="font-bold text-teal-700">دسترسی به دوره‌ها</p>
                <h2 class="mt-2 text-3xl font-black text-slate-950">بسته‌ای متناسب با هدفت انتخاب کن</h2>
                <p class="mt-4 leading-8 text-slate-600">درس‌های مقدماتی رایگان‌اند؛ برای ادامهٔ مسیر می‌توانی یکی از بسته‌های دسترسی را تهیه کنی.</p>
            </div>
            <div class="mx-auto mt-8 grid max-w-4xl gap-5 md:grid-cols-2">
                @error('checkout')
                    <p role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-800 md:col-span-2">{{ $message }}</p>
                @enderror
                @forelse ($packages as $package)
                    <article wire:key="package-{{ $package->id }}" class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                        <h3 class="text-xl font-black text-slate-950">{{ $package->name }}</h3>
                        <p class="mt-3 min-h-14 leading-7 text-slate-600">{{ $package->description }}</p>
                        <p class="mt-6 text-3xl font-black text-slate-950">{{ number_format((int) ($package->price_irr / 10)) }} <span class="text-base font-semibold text-slate-500">تومان</span></p>
                        <p class="mt-2 text-sm text-slate-500">{{ $package->access_days ? $package->access_days.' روز دسترسی' : 'دسترسی نامحدود' }} · {{ $package->courses_count }} دوره</p>
                        @auth
                            <form method="POST" action="{{ route('packages.checkout', $package) }}" class="mt-6">
                                @csrf
                                <button type="submit" class="w-full rounded-xl bg-teal-700 px-5 py-3 font-bold text-white transition hover:bg-teal-800">خرید با زرین‌پال</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="mt-6 block rounded-xl bg-teal-700 px-5 py-3 text-center font-bold text-white transition hover:bg-teal-800" wire:navigate>برای خرید وارد شوید</a>
                        @endauth
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-300 p-8 text-slate-600 md:col-span-2">بسته‌های آموزشی هنوز منتشر نشده‌اند.</div>
                @endforelse
            </div>
        </section>

        <section class="border-t border-slate-200 bg-white py-16">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-center text-3xl font-black text-slate-950">پرسش‌های رایج</h2>
                <div class="mt-8 divide-y divide-slate-200">
                    <details class="group py-5">
                        <summary class="cursor-pointer list-none font-bold text-slate-900">برای شروع باید ثبت‌نام کنم؟<span class="float-left text-teal-700">＋</span></summary>
                        <p class="mt-3 leading-8 text-slate-600">نه؛ درس‌های رایگان را می‌توانی بدون ساخت حساب تمرین کنی. برای ذخیرهٔ نتایج و دسترسی به دوره‌های کامل، حساب بساز.</p>
                    </details>
                    <details class="group py-5">
                        <summary class="cursor-pointer list-none font-bold text-slate-900">نتیجهٔ تمرین چطور محاسبه می‌شود؟<span class="float-left text-teal-700">＋</span></summary>
                        <p class="mt-3 leading-8 text-slate-600">سرعت بر پایهٔ نویسه‌های تایپ‌شده در دقیقه و دقت بر پایهٔ تطبیق متن ورودی با متن تمرین محاسبه می‌شود؛ خطاها هم جداگانه نمایش داده می‌شوند.</p>
                    </details>
                    <details class="group py-5">
                        <summary class="cursor-pointer list-none font-bold text-slate-900">با چه صفحه‌کلیدی تمرین کنم؟<span class="float-left text-teal-700">＋</span></summary>
                        <p class="mt-3 leading-8 text-slate-600">تمرین‌ها برای چیدمان رایج فارسی طراحی شده‌اند. صفحه‌کلید تصویری، کلید هدف و انگشت پیشنهادی را هنگام تمرین نشان می‌دهد.</p>
                    </details>
                </div>
            </div>
        </section>
    </main>
@endsection
