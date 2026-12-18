<?php

use App\Modules\Identity\Http\Controllers\DeviceController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('settings')->group(function () {
    Route::view('/password', 'settings.password')->name('password.edit');
    Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
    Route::delete('/devices', [DeviceController::class, 'destroyOthers'])
        ->middleware('throttle:6,1')
        ->name('devices.destroy-others');
});
