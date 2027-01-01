<?php

use App\Modules\Identity\Http\Controllers\DeviceController;
use App\Modules\Identity\Http\Controllers\InvitationController;
use App\Modules\Identity\Http\Controllers\StaffController;
use App\Modules\Identity\Http\Controllers\WorkspaceController;
use Illuminate\Support\Facades\Route;

Route::get('/invitations/{token}', [InvitationController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('invitations.show');

Route::middleware('auth')->group(function () {
    Route::post('/invitations/{token}', [InvitationController::class, 'accept'])
        ->middleware('throttle:10,1')
        ->name('invitations.accept');

    Route::prefix('settings')->group(function () {
        Route::view('/password', 'settings.password')->name('password.edit');
        Route::get('/devices', [DeviceController::class, 'index'])->name('devices.index');
        Route::delete('/devices', [DeviceController::class, 'destroyOthers'])
            ->middleware('throttle:6,1')
            ->name('devices.destroy-others');
    });

    Route::middleware('verified')->prefix('workspaces')->name('workspaces.')->group(function () {
        Route::get('/', [WorkspaceController::class, 'index'])->name('index');
        Route::get('/{type}/{workspace}', [WorkspaceController::class, 'show'])->name('show');

        Route::prefix('{type}/{workspace}/staff')
            ->name('staff.')
            ->middleware('password.confirm')
            ->whereNumber(['assignment', 'invitation'])
            ->group(function () {
                Route::get('/', [StaffController::class, 'index'])->name('index');
                Route::post('/invitations', [StaffController::class, 'invite'])->middleware('throttle:20,60')->name('invite');
                Route::delete('/invitations/{invitation}', [StaffController::class, 'cancelInvitation'])->name('invitations.cancel');
                Route::patch('/{assignment}', [StaffController::class, 'changeRole'])->name('change-role');
                Route::delete('/{assignment}', [StaffController::class, 'remove'])->name('remove');
            });
    });
});
