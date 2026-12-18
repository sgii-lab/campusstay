<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',

            // Default role for the test
            'role' => 'student',
            'date_of_birth' => '2000-01-31',
            'terms' => '1',
            'privacy' => '1',
        ]);

        $this->assertAuthenticated();

        $response->assertRedirect(
            route('student.dashboard', absolute: false)
        );
    }
}
