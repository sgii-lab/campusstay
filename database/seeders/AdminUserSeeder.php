<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Identity\Actions\GrantRole;
use App\Modules\Identity\Enums\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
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

        if (User::where('email', Str::lower($email))->exists()) {
            return;
        }

        DB::transaction(function () use ($email, $password): void {
            $admin = User::create([
                'name' => config('campusstay.admin.name'),
                'email' => $email,
                'password' => $password,
            ]);

            app(GrantRole::class)($admin, Role::SuperAdmin);
        });
    }
}
