<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_the_panel_in_production(): void
    {
        config(['app.env' => 'production']);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get('/admin')
            ->assertOk();
    }

    public function test_admin_signing_in_on_the_main_login_page_reaches_the_panel(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect('/admin');

        $this->get('/admin')->assertOk();
    }

    #[DataProvider('otherRoles')]
    public function test_other_roles_are_refused_in_every_environment(string $role): void
    {
        $user = User::factory()->create(['role' => $role]);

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
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_seeder_creates_the_admin_from_configuration(): void
    {
        config(['campusstay.admin' => ['name' => 'Owner', 'email' => 'owner@example.com', 'password' => 'a-long-password']]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'owner@example.com')->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('a-long-password', $admin->password));
    }

    public function test_seeder_never_resets_an_existing_password(): void
    {
        config(['campusstay.admin' => ['name' => 'Owner', 'email' => 'owner@example.com', 'password' => 'a-long-password']]);
        User::factory()->create(['email' => 'owner@example.com', 'role' => 'admin', 'password' => 'changed-by-owner']);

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
