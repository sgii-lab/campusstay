<?php

namespace App\Modules\Institutions;

use App\Modules\Institutions\Models\Institution;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class InstitutionsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Relation::morphMap(['institution' => Institution::class]);
    }
}
