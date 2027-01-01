<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DevMailController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::view('/privacy-policy', 'privacy')->name('privacy');
Route::view('/terms', 'terms')->name('terms');

// For development only: every component on one page, and a test mailbox.
if (app()->environment('local', 'testing')) {
    Route::view('/design-system', 'design-system')->name('design-system');
    Route::get('/dev/mail', DevMailController::class)->name('dev.mail');
}

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->middleware('throttle:6,1')
        ->name('profile.destroy');

    Route::middleware('verified')->group(function () {
        Route::view('/student/dashboard', 'student.dashboard')
            ->middleware('student')
            ->name('student.dashboard');
    });
});

require __DIR__.'/auth.php';
