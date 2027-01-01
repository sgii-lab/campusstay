<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Modules\Identity\Enums\Role;
use Database\Seeders\AdminUserSeeder;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_panel_in_production(): void
    {
        config(['app.env' => 'production']);

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk();
    }

    public function test_the_main_login_page_never_signs_an_admin_in(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password', 'remember' => 'on'])
            ->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    public function test_the_main_login_page_does_not_reveal_admin_accounts(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/login', ['email' => $admin->email, 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => trans('auth.failed')]);
    }

    public function test_an_admin_without_an_authenticator_app_must_set_one_up(): void
    {
        $this->actingAs(User::factory()->admin()->create(['app_authentication_secret' => null]))
            ->get('/admin/users')
            ->assertRedirect('/admin/multi-factor-authentication/set-up');
    }

    public function test_admin_login_needs_the_authenticator_code(): void
    {
        $admin = User::factory()->admin()->create();
        Filament::setCurrentPanel('admin');

        $login = Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'password'])
            ->call('authenticate');
        $this->assertGuest();

        $login->fillForm(['app' => ['code' => '000000']], 'multiFactorChallengeForm')
            ->call('authenticate')
            ->assertHasFormErrors(['app.code'], 'multiFactorChallengeForm');
        $this->assertGuest();

        $login->fillForm(['app' => ['code' => AppAuthentication::make()->getCurrentCode($admin)]], 'multiFactorChallengeForm')
            ->call('authenticate')
            ->assertHasNoFormErrors([], 'multiFactorChallengeForm');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_authenticator_secrets_are_encrypted_and_hidden(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertNotSame(
            $admin->app_authentication_secret,
            DB::table('users')->where('id', $admin->id)->value('app_authentication_secret'),
        );
        $this->assertArrayNotHasKey('app_authentication_secret', $admin->toArray());
    }

    #[DataProvider('otherRoles')]
    public function test_other_roles_are_refused_in_every_environment(string $role): void
    {
        $user = $role === 'landlord' ? User::factory()->landlord()->create() : User::factory()->student()->create();

        foreach (['local', 'production'] as $environment) {
            config(['app.env' => $environment]);

            $this->actingAs($user)->get('/admin')->assertForbidden();
        }
    }

    /**
     * @return array<string, array{string}>
     */
    public static function otherRoles(): array
    {
        return ['student' => ['student'], 'landlord' => ['landlord']];
    }

    public function test_guests_are_sent_to_the_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_nobody_can_register_as_an_admin(): void
    {
        $this->post('/register', [
            'name' => 'Intruder',
            'email' => 'intruder@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
            'date_of_birth' => '1990-01-01',
            'terms' => '1',
            'privacy' => '1',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_seeder_creates_the_admin_from_configuration(): void
    {
        config(['campusstay.admin' => ['name' => 'Owner', 'email' => 'owner@example.com', 'password' => 'a-long-password']]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'owner@example.com')->firstOrFail();
        $this->assertSame(Role::SuperAdmin, $admin->roleIn(null));
        $this->assertTrue(Hash::check('a-long-password', $admin->password));
    }

    public function test_seeder_never_resets_an_existing_password(): void
    {
        config(['campusstay.admin' => ['name' => 'Owner', 'email' => 'owner@example.com', 'password' => 'a-long-password']]);
        User::factory()->create(['email' => 'owner@example.com', 'password' => 'changed-by-owner']);

        $this->seed(AdminUserSeeder::class);

        $this->assertTrue(Hash::check('changed-by-owner', User::where('email', 'owner@example.com')->value('password')));
    }

    public function test_seeder_refuses_a_missing_password(): void
    {
        config(['campusstay.admin' => ['name' => 'Owner', 'email' => 'owner@example.com', 'password' => null]]);

        $this->expectException(RuntimeException::class);

        $this->seed(AdminUserSeeder::class);
    }
}
