<?php

namespace Tests\Feature\Identity;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationRulesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function details(array $changes = []): array
    {
        return [
            'name' => 'Tari Moyo',
            'email' => 'tari@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'student',
            'date_of_birth' => '2000-01-31',
            'terms' => '1',
            'privacy' => '1',
            ...$changes,
        ];
    }

    public function test_consent_is_recorded_with_version_and_date(): void
    {
        config(['campusstay.legal' => ['terms' => 'T2', 'privacy' => 'P3']]);
        $this->freezeSecond();

        $this->post('/register', $this->details())->assertSessionHasNoErrors();

        $consents = User::sole()->consents()->orderBy('document')->get();
        $this->assertSame(['privacy' => 'P3', 'terms' => 'T2'], $consents->pluck('version', 'document')->all());
        $this->assertTrue($consents->every(fn ($consent) => $consent->accepted_at->equalTo(now())));
    }

    #[DataProvider('missing')]
    public function test_consent_and_date_of_birth_are_required(string $field): void
    {
        $this->post('/register', $this->details([$field => null]))->assertSessionHasErrors($field);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    /**
     * @return array<int, array{string}>
     */
    public static function missing(): array
    {
        return [['terms'], ['privacy'], ['date_of_birth']];
    }

    public function test_a_verification_email_is_sent_and_dashboards_wait_for_it(): void
    {
        Notification::fake();

        $this->post('/register', $this->details());

        $user = User::sole();
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->get('/student/dashboard')->assertRedirect('/verify-email');

        $user->markEmailAsVerified();
        $this->actingAs($user)->get('/student/dashboard')->assertOk();
    }

    public function test_a_minor_can_register_as_a_student_but_is_not_an_adult(): void
    {
        $this->travelTo('2026-12-18 10:00:00');

        $this->post('/register', $this->details(['date_of_birth' => '2009-06-01']))->assertSessionHasNoErrors();

        $this->assertFalse(User::sole()->isAdult());
    }

    public function test_a_minor_cannot_register_as_a_landlord(): void
    {
        $this->travelTo('2026-12-18 10:00:00');

        $this->post('/register', $this->details(['role' => 'landlord', 'date_of_birth' => '2008-12-19']))
            ->assertSessionHasErrors('date_of_birth');

        $this->post('/register', $this->details(['role' => 'landlord', 'date_of_birth' => '2008-12-18']))
            ->assertSessionHasNoErrors();
    }

    public function test_the_eighteenth_birthday_follows_zimbabwe_time(): void
    {
        $user = User::factory()->make(['date_of_birth' => '2008-12-19']);

        $this->travelTo('2026-12-18 21:59:00'); // 23:59 in Harare
        $this->assertFalse($user->isAdult());

        $this->travelTo('2026-12-18 22:00:00'); // midnight in Harare
        $this->assertTrue($user->isAdult());

        $this->assertFalse(User::factory()->make(['date_of_birth' => null])->isAdult());
    }

    public function test_email_addresses_ignore_letter_case(): void
    {
        $this->post('/register', $this->details(['email' => 'Tari@Example.com']))->assertSessionHasNoErrors();
        $this->assertSame('tari@example.com', User::sole()->email);
        $this->post('/logout');

        $this->post('/register', $this->details(['email' => 'TARI@example.com']))->assertSessionHasErrors('email');

        $this->post('/login', ['email' => 'TARI@EXAMPLE.COM', 'password' => 'password']);
        $this->assertAuthenticated();
    }

    public function test_the_database_refuses_mixed_case_emails(): void
    {
        $user = User::factory()->create();

        $this->expectException(QueryException::class);

        DB::table('users')->where('id', $user->id)->update(['email' => 'Mixed@example.com']);
    }

    public function test_changing_email_needs_verifying_again(): void
    {
        Notification::fake();
        $user = User::factory()->student()->create();

        $this->actingAs($user)->patch('/profile', ['name' => $user->name, 'email' => 'new@example.com']);

        Notification::assertSentTo($user, VerifyEmail::class);
        $this->get('/student/dashboard')->assertRedirect('/verify-email');
    }
}
