<?php

namespace Tests\Feature\Platform;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TrustedHostsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        // The allowed hosts are remembered for the whole PHP process.
        Request::setTrustedHosts([]);

        parent::tearDown();
    }

    public function test_the_site_answers_to_its_own_address(): void
    {
        config(['app.url' => 'https://campusstay.example']);

        $this->get('https://campusstay.example/forgot-password')->assertOk();
    }

    public function test_a_password_reset_link_cannot_point_at_another_site(): void
    {
        Notification::fake();
        config(['app.url' => 'https://campusstay.example']);
        $user = User::factory()->create();

        $this->post('https://attacker.example/forgot-password', ['email' => $user->email])->assertBadRequest();
        $this->get('https://www.campusstay.example/forgot-password')->assertBadRequest();

        Notification::assertNotSentTo($user, ResetPassword::class);
    }

    public function test_any_address_works_on_a_developers_own_computer(): void
    {
        $this->app['env'] = 'local';
        config(['app.url' => 'https://campusstay.example']);

        $this->get('http://192.168.1.50:8000/forgot-password')->assertOk();
    }
}
