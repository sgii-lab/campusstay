<?php

namespace App\Modules\Identity;

use App\Models\User;
use App\Modules\Identity\Models\Invitation;
use App\Modules\Platform\Actions\RecordAudit;
use Illuminate\Auth\Events\Login;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class IdentityServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Relation::morphMap([
            'user' => User::class,
            'invitation' => Invitation::class,
        ]);

        Event::listen(function (Login $event): void {
            if ($event->user instanceof User && $event->user->isPlatformStaff()) {
                app(RecordAudit::class)('platform.signed_in', $event->user, $event->user);
            }
        });

        Route::middleware('web')->group(__DIR__.'/routes/web.php');
    }
}
