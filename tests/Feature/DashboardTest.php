<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('dashboards')]
    public function test_each_role_is_sent_to_a_working_dashboard(string $role, string $path): void
    {
        $user = $role === 'admin'
            ? User::factory()->admin()->create()
            : User::factory()->create(['role' => $role]);

        $this->actingAs($user)->get('/dashboard')->assertRedirect($path);
        $this->actingAs($user)->get($path)->assertOk();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function dashboards(): array
    {
        return [
            'student' => ['student', '/student/dashboard'],
            'landlord' => ['landlord', '/landlord/dashboard'],
            'admin' => ['admin', '/admin'],
        ];
    }

    public function test_students_cannot_open_the_landlord_dashboard(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get('/landlord/dashboard')
            ->assertForbidden();
    }

    #[DataProvider('publicPages')]
    public function test_public_pages_open(string $path): void
    {
        $this->get($path)->assertOk();
    }

    /**
     * @return array<int, array{string}>
     */
    public static function publicPages(): array
    {
        return [['/'], ['/about'], ['/contact'], ['/privacy-policy'], ['/terms'], ['/up']];
    }
}
