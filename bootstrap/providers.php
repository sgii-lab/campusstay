<?php

use App\Modules\Identity\IdentityServiceProvider;
use App\Modules\Institutions\InstitutionsServiceProvider;
use App\Modules\Providers\ProvidersServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\Filament\SgiiPanelProvider;

return [
    AppServiceProvider::class,
    SgiiPanelProvider::class,
    IdentityServiceProvider::class,
    InstitutionsServiceProvider::class,
    ProvidersServiceProvider::class,
];
