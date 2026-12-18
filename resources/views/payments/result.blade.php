@extends('layouts.public')

@section('title', 'نتیجهٔ پرداخت | تایپیست')

@section('content')
    <main class="mx-auto flex min-h-[65vh] max-w-3xl items-center px-4 py-14 sm:px-6 lg:px-8">
        <section class="w-full rounded-3xl border border-slate-200 bg-white p-7 shadow-sm sm:p-10">
            @if (session('payment_message'))
                <div role="alert" class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-7 text-amber-900">{{ session('payment_message') }}</div>
            @endif

            @if ($order->isPaid())
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-800">پرداخت موفق</span>
                <h1 class="mt-5 text-3xl font-black text-slate-950">دسترسی دوره فعال شد</h1>
                <p class="mt-3 leading-8 text-slate-600">بستهٔ «{{ $order->package_name }}» برای حساب کاربری خریدار فعال شده است.</p>
                <dl class="mt-7 grid gap-4 rounded-2xl bg-slate-50 p-5 sm:grid-cols-2">
                    <div><dt class="text-sm text-slate-500">شماره سفارش</dt><dd class="mt-1 font-bold text-slate-900">{{ $order->order_number }}</dd></div>
                    <div><dt class="text-sm text-slate-500">شماره پیگیری زرین‌پال</dt><dd class="mt-1 font-bold text-slate-900">{{ $order->reference_id }}</dd></div>
                    <div><dt class="text-sm text-slate-500">مبلغ</dt><dd class="mt-1 font-bold text-slate-900">{{ number_format((int) ($order->amount_irr / 10)) }} تومان</dd></div>
                    <div><dt class="text-sm text-slate-500">دسترسی</dt><dd class="mt-1 font-bold text-slate-900">{{ $order->expires_at ? $order->expires_at->format('Y/m/d') : 'نامحدود' }}</dd></div>
                </dl>
                <a href="{{ route('courses.index') }}" class="mt-7 inline-flex rounded-xl bg-teal-700 px-5 py-3 font-bold text-white hover:bg-teal-800" wire:navigate>رفتن به دوره‌ها</a>
            @elseif ($order->status === \App\Models\Order::STATUS_FAILED)
                <span class="rounded-full bg-rose-50 px-3 py-1 text-sm font-bold text-rose-800">پرداخت ناموفق</span>
                <h1 class="mt-5 text-3xl font-black text-slate-950">پرداخت تکمیل نشد</h1>
                <p class="mt-3 leading-8 text-slate-600">هیچ دسترسی‌ای برای این سفارش فعال نشده است. می‌توانید دوباره از صفحهٔ بسته‌ها اقدام کنید.</p>
                <a href="{{ route('home') }}#packages" class="mt-7 inline-flex rounded-xl bg-teal-700 px-5 py-3 font-bold text-white hover:bg-teal-800">بازگشت به بسته‌ها</a>
            @else
                <span class="rounded-full bg-amber-50 px-3 py-1 text-sm font-bold text-amber-800">در انتظار تأیید</span>
                <h1 class="mt-5 text-3xl font-black text-slate-950">وضعیت پرداخت هنوز نهایی نشده است</h1>
                <p class="mt-3 leading-8 text-slate-600">تا دریافت تأیید از زرین‌پال، دسترسی دوره فعال نمی‌شود. اگر مبلغی از حسابتان کسر شده، شمارهٔ سفارش را برای پیگیری نگه دارید.</p>
                <p class="mt-5 rounded-xl bg-slate-50 p-4 text-sm font-bold text-slate-700">شماره سفارش: {{ $order->order_number }}</p>
            @endif
        </section>
    </main>
@endsection
