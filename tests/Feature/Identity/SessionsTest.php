<?php

namespace Tests\Feature\Identity;

use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use App\Modules\Identity\Actions\ReinstateUser;
use App\Modules\Identity\Actions\SuspendUser;
use App\Modules\Identity\Support\DeviceName;
use DomainException;
use Filament\Actions\Testing\TestAction;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

/**
 * Uses real database sessions and cookies, so each "browser" below behaves
 * like a separate device.
 */
class SessionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['session.driver' => 'database']);
    }

    /**
     * @param  array<string, string>  $cookies
     * @param  array<string, mixed>  $data
     * @return TestResponse<Response>
     */
    private function browse(array &$cookies, string $method, string $path, array $data = []): TestResponse
    {
        // Forget everything held in memory, as between two real requests.
        $this->app['session']->forgetDrivers();
        foreach (['auth.driver', 'session.store', 'redirect', ResponseFactory::class] as $service) {
            $this->app->forgetInstance($service);
        }
        Auth::forgetGuards();
        $this->app['cookie']->flushQueuedCookies();

        $response = $this->call($method, $path, $data, $cookies, [], ['HTTP_USER_AGENT' => 'Mozilla/5.0 (Linux; Android 14) Chrome/140']);

        /** @var Cookie $cookie */
        foreach ($response->headers->getCookies() as $cookie) {
            if ($cookie->isCleared()) {
                unset($cookies[$cookie->getName()]);
            } else {
                $cookies[$cookie->getName()] = (string) $cookie->getValue();
            }
        }

        return $response;
    }

    /**
     * @return array<string, string>
     */
    private function signIn(User $user, bool $remember = false): array
    {
        $this->disableCookieEncryption();
        $cookies = [];
        $this->browse($cookies, 'POST', '/login', ['email' => $user->email, 'password' => 'password', 'remember' => $remember ? 'on' : ''])
            ->assertRedirect('/student/dashboard');
        $this->browse($cookies, 'GET', '/student/dashboard')->assertOk();

        return $cookies;
    }

    public function test_devices_are_listed_for_their_owner_only(): void
    {
        $user = User::factory()->student()->create();
        $this->signIn(User::factory()->student()->create());
        $phone = $this->signIn($user);
        $this->signIn($user);

        $page = $this->browse($phone, 'GET', '/settings/devices')->assertOk();

        $this->assertSame(2, substr_count((string) $page->getContent(), 'Chrome on Android'));
        $page->assertSeeInOrder(['This device']);
    }

    public function test_signing_out_other_devices_keeps_this_one(): void
    {
        $user = User::factory()->student()->create();
        $here = $this->signIn($user);
        $other = $this->signIn($user, remember: true);

        $this->browse($here, 'DELETE', '/settings/devices', ['password' => 'password'])->assertSessionHasNoErrors();

        $this->browse($here, 'GET', '/student/dashboard')->assertOk();
        $this->browse($other, 'GET', '/student/dashboard')->assertRedirect('/login');
    }

    public function test_remember_me_survives_an_ended_session_but_not_a_password_change(): void
    {
        $user = User::factory()->student()->create();
        $device = $this->signIn($user, remember: true);

        DB::table('sessions')->delete();
        $this->browse($device, 'GET', '/student/dashboard')->assertOk();

        DB::table('sessions')->delete();
        $user->fresh()->update(['password' => 'changed-elsewhere']);
        $this->browse($device, 'GET', '/student/dashboard')->assertRedirect('/login');
    }

    public function test_a_live_session_ends_when_the_password_changes_by_any_route(): void
    {
        $user = User::factory()->student()->create();
        $device = $this->signIn($user);

        $user->fresh()->update(['password' => 'changed-elsewhere']);

        $this->browse($device, 'GET', '/student/dashboard')->assertRedirect('/login');
    }

    public function test_signing_out_other_devices_needs_the_password(): void
    {
        $user = User::factory()->student()->create();
        $here = $this->signIn($user);
        $other = $this->signIn($user);

        $this->browse($here, 'DELETE', '/settings/devices', ['password' => 'wrong'])->assertSessionHasErrors('password');

        $this->browse($other, 'GET', '/student/dashboard')->assertOk();
    }

    public function test_changing_the_password_signs_out_other_devices(): void
    {
        $user = User::factory()->student()->create();
        $here = $this->signIn($user);
        $other = $this->signIn($user, remember: true);

        $this->browse($here, 'PUT', '/password', [
            'current_password' => 'password', 'password' => 'new-password', 'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();

        $this->browse($here, 'GET', '/student/dashboard')->assertOk();
        $this->browse($other, 'GET', '/student/dashboard')->assertRedirect('/login');
    }

    public function test_resetting_a_forgotten_password_signs_out_every_device(): void
    {
        $user = User::factory()->student()->create();
        $device = $this->signIn($user, remember: true);
        $visitor = [];

        $this->browse($visitor, 'POST', '/reset-password', [
            'token' => Password::createToken($user), 'email' => strtoupper($user->email),
            'password' => 'new-password', 'password_confirmation' => 'new-password',
        ])->assertRedirect('/login');

        $this->browse($device, 'GET', '/student/dashboard')->assertRedirect('/login');
    }

    public function test_suspension_signs_the_user_out_at_once_and_blocks_sign_in(): void
    {
        $user = User::factory()->student()->create();
        $device = $this->signIn($user, remember: true);

        app(SuspendUser::class)($user, User::factory()->admin()->create(), 'Fraud report');

        $this->assertSame(0, DB::table('sessions')->where('user_id', $user->id)->count());
        $this->browse($device, 'GET', '/student/dashboard')->assertRedirect('/login');

        $visitor = [];
        $this->browse($visitor, 'POST', '/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => trans('auth.suspended')]);
        $this->browse($visitor, 'GET', '/student/dashboard')->assertRedirect('/login');

        app(ReinstateUser::class)($user, User::factory()->admin()->create());
        $this->signIn($user);
    }

    public function test_a_session_that_survives_suspension_is_still_refused(): void
    {
        $user = User::factory()->student()->create();
        $device = $this->signIn($user);

        DB::table('users')->where('id', $user->id)->update(['status' => 'suspended']);

        $this->browse($device, 'GET', '/student/dashboard')->assertRedirect('/login');
    }

    public function test_a_wrong_password_does_not_reveal_a_suspension(): void
    {
        $user = User::factory()->student()->create();
        app(SuspendUser::class)($user, User::factory()->admin()->create(), 'Fraud report');

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => trans('auth.failed')]);
    }

    public function test_a_suspended_admin_cannot_open_the_panel(): void
    {
        $admin = User::factory()->admin()->create();
        app(SuspendUser::class)($admin, User::factory()->admin()->create(), 'Left the team');

        $this->actingAs($admin->fresh())->get('/admin')->assertForbidden();
    }

    public function test_admins_can_suspend_and_reinstate_from_the_panel(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->student()->create();
        $this->actingAs($admin);

        Livewire::test(ListUsers::class)
            ->assertCanSeeTableRecords([$admin, $user])
            ->assertActionHidden(TestAction::make('suspend')->table($admin))
            ->callAction(TestAction::make('suspend')->table($user), ['reason' => ''])
            ->assertHasFormErrors(['reason' => 'required']);
        $this->assertTrue($user->fresh()->isActive());

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('suspend')->table($user), ['reason' => 'Fraud report'])
            ->assertHasNoFormErrors();
        $this->assertFalse($user->fresh()->isActive());
        $this->assertSame($admin->id, $user->fresh()->suspended_by);

        Livewire::test(ListUsers::class)->callAction(TestAction::make('reinstate')->table($user));
        $this->assertTrue($user->fresh()->isActive());
    }

    public function test_nobody_can_suspend_themselves(): void
    {
        $admin = User::factory()->admin()->create();

        $this->expectException(DomainException::class);

        app(SuspendUser::class)($admin, $admin, 'Mistake');
    }

    public function test_account_pages_open_for_every_role(): void
    {
        foreach ([User::factory()->create(), User::factory()->landlord()->create(), User::factory()->unverified()->create()] as $user) {
            foreach (['/profile', '/settings/password', '/settings/devices'] as $path) {
                $this->actingAs($user)->get($path)->assertOk();
            }
        }
    }

    public function test_device_names_are_readable(): void
    {
        $this->assertSame('Safari on iPhone', DeviceName::from('Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Version/18.0 Safari/604.1'));
        $this->assertSame('Edge on Windows', DeviceName::from('Mozilla/5.0 (Windows NT 10.0) Chrome/140 Safari/537.36 Edg/140'));
        $this->assertSame('Unknown device', DeviceName::from(null));
    }

    public function test_passwords_cannot_be_guessed_from_a_signed_in_browser(): void
    {
        foreach (['post' => '/confirm-password', 'delete' => '/profile'] as $method => $path) {
            $this->actingAs(User::factory()->create());

            foreach (range(1, 6) as $attempt) {
                $this->{$method}($path, ['password' => "guess-{$attempt}"])->assertRedirect();
            }

            $this->{$method}($path, ['password' => 'password'])->assertTooManyRequests();
        }
    }
}
