<?php

namespace App\Modules\Providers;

use App\Modules\Identity\Events\LandlordRegistered;
use App\Modules\Providers\Listeners\CreateLandlordOrganisation;
use App\Modules\Providers\Models\Organisation;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class ProvidersServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Relation::morphMap(['organisation' => Organisation::class]);

        Event::listen(LandlordRegistered::class, CreateLandlordOrganisation::class);
    }
}
