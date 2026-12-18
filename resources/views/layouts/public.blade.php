<!DOCTYPE html>
<html lang="fa" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('description', 'با تمرین‌های مرحله‌ای و تعاملی، تایپ فارسی ده‌انگشتی را اصولی یاد بگیرید.')">
        <title>@yield('title', $title ?? 'تایپیست | آکادمی تایپ فارسی')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <header class="border-b border-slate-200 bg-white">
            <nav class="mx-auto flex min-h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8" aria-label="ناوبری اصلی">
                <a href="{{ route('home') }}" class="flex items-center gap-3 font-black text-slate-950" wire:navigate>
                    <span class="flex size-10 items-center justify-center rounded-2xl bg-teal-700 text-xl text-white">ت</span>
                    <span class="text-lg">تایپیست</span>
                </a>
                <div class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex">
                    <a href="{{ route('courses.index') }}" class="transition hover:text-teal-800" wire:navigate>دوره‌ها</a>
                    <a href="{{ route('home') }}#method" class="transition hover:text-teal-800">روش یادگیری</a>
                    <a href="{{ route('home') }}#packages" class="transition hover:text-teal-800">بسته‌ها</a>
                </div>
                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-teal-800" wire:navigate>داشبورد من</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl px-3 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-100" wire:navigate>ورود</a>
                        <a href="{{ route('register') }}" class="rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-teal-800" wire:navigate>شروع رایگان</a>
                    @endauth
                </div>
            </nav>
        </header>

        @if (isset($slot))
            {{ $slot }}
        @else
            @yield('content')
        @endif

        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <p>تایپیست؛ مسیر آرام و اصولی برای تایپ فارسی.</p>
                <a href="{{ route('courses.index') }}" class="font-semibold text-teal-800 hover:text-teal-950" wire:navigate>مشاهدهٔ همهٔ دوره‌ها</a>
            </div>
        </footer>

        @livewireScripts
    </body>
</html>
