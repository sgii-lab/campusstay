<?php

return [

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
