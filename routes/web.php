<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');
Route::view('/privacy-policy', 'privacy')->name('privacy');
Route::view('/terms', 'terms')->name('terms');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::view('/student/dashboard', 'student.dashboard')->name('student.dashboard');
    Route::get('/student/change-password', [ProfileController::class, 'editPassword'])->name('student.changePassword');
    Route::patch('/student/change-password', [ProfileController::class, 'updatePassword'])->name('student.updatePassword');

    Route::view('/landlord/dashboard', 'landlord.dashboard')
        ->middleware('landlord')
        ->name('landlord.dashboard');
});

require __DIR__.'/auth.php';
