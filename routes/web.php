<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');
Route::livewire('lessons/{lesson:slug}', 'pages::learn.lesson')->name('lessons.show');
Route::get('payments/zarinpal/{order:order_number}/callback', [PaymentController::class, 'callback'])
    ->middleware('throttle:30,1')
    ->name('payments.zarinpal.callback');
Route::get('payments/orders/{order:order_number}', [PaymentController::class, 'result'])
    ->name('payments.result');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::post('packages/{package:slug}/checkout', [PaymentController::class, 'checkout'])
        ->middleware('throttle:10,1')
        ->name('packages.checkout');
});

require __DIR__.'/settings.php';
