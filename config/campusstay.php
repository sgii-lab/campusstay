<?php

return [

    /*
    | The versions people accept when they register. Change a version whenever
    | the matching page changes, so consent records stay accurate.
    */

    'legal' => [
        'terms' => '2026-12-18.2',
        'privacy' => '2026-12-18.2',
    ],

    'support' => [
        'email' => 'support@campusstay.co.zw',
        'phone' => '+263 71 795 8363',
    ],

    /*
    | Ages are worked out on this country's calendar, not in UTC.
    */

    'timezone' => 'Africa/Harare',
    'adult_age' => 18,

    /*
    | The first platform administrator, created by AdminUserSeeder.
    | Leave the password out of version control: set it in .env only.
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Platform Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
