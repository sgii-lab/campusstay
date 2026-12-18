<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Identity\Actions\GrantRole;
use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\Role;
use App\Modules\Providers\Models\Organisation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function student(): static
    {
        return $this->afterCreating(fn (User $user) => $user->studentProfile()->create());
    }

    /**
     * Platform staff who have already set up an authenticator app.
     */
    public function platform(Role $role = Role::SuperAdmin): static
    {
        return $this
            ->state(['app_authentication_secret' => 'JBSWY3DPEHPK3PXPJBSWY3DPEHPK3PXP'])
            ->afterCreating(fn (User $user) => app(GrantRole::class)($user, $role));
    }

    public function admin(): static
    {
        return $this->platform();
    }

    public function withRole(Role $role, Workspace $workspace): static
    {
        return $this
            ->state(['date_of_birth' => '1990-01-01'])
            ->afterCreating(fn (User $user) => app(GrantRole::class)($user, $role, $workspace));
    }

    public function landlord(): static
    {
        return $this->withRole(Role::OrgOwner, Organisation::factory()->create());
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
