<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DevMailboxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_the_verification_link_in_the_mailbox_works(): void
    {
        $user = User::factory()->unverified()->student()->create();
        $this->actingAs($user)->post('/email/verification-notification');

        $page = $this->get('/dev/mail')->assertOk()->assertSee($user->email)->getContent();
        preg_match('#href="([^"]+/verify-email/[^"]+)"#', (string) $page, $link);

        $this->get(html_entity_decode($link[1]))->assertRedirect();
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_other_computers_cannot_open_it(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.1.50'])->get('/dev/mail')->assertNotFound();
    }

    public function test_in_production_it_keeps_nothing_and_shows_nothing(): void
    {
        $user = User::factory()->unverified()->create();
        $this->app['env'] = 'production';

        $user->sendEmailVerificationNotification();

        $this->assertSame([], Storage::disk('local')->allFiles());
        $this->get('/dev/mail')->assertNotFound();
    }
}
