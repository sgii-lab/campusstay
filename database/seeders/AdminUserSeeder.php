<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the first administrator. An existing account is never changed.
     */
    public function run(): void
    {
        $email = config('campusstay.admin.email');
        $password = config('campusstay.admin.password');

        if (blank($email) || strlen((string) $password) < 12) {
            throw new RuntimeException(
                'Set ADMIN_EMAIL and an ADMIN_PASSWORD of at least 12 characters in .env before seeding.'
            );
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => config('campusstay.admin.name'),
                'password' => $password,
                'role' => 'admin',
            ],
        );
    }
}
