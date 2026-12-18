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
        $user = match ($role) {
            'admin' => User::factory()->admin()->create(),
            'landlord' => User::factory()->landlord()->create(),
            default => User::factory()->student()->create(),
        };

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
            'landlord' => ['landlord', '/workspaces'],
            'admin' => ['admin', '/admin'],
        ];
    }

    public function test_landlords_cannot_open_the_student_dashboard(): void
    {
        $this->actingAs(User::factory()->landlord()->create())
            ->get('/student/dashboard')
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
