<?php

use App\Modules\Identity\IdentityServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\Filament\SgiiPanelProvider;

return [
    AppServiceProvider::class,
    SgiiPanelProvider::class,
    IdentityServiceProvider::class,
];
