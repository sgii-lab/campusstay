<?php

namespace Tests\Feature\Identity;

use App\Models\User;
use App\Modules\Identity\Actions\InviteStaff;
use App\Modules\Identity\Actions\RevokeRole;
use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Models\Invitation;
use App\Modules\Identity\Notifications\StaffInvitation;
use App\Modules\Institutions\Models\Institution;
use App\Modules\Providers\Models\Organisation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class StaffTest extends TestCase
{
    use RefreshDatabase;

    private Organisation $organisation;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        $this->organisation = Organisation::factory()->create();
        $this->owner = User::factory()->withRole(Role::OrgOwner, $this->organisation)->create();
        $this->withSession(['auth.password_confirmed_at' => time()]);
    }

    private function staffUrl(Workspace $workspace, string $path = ''): string
    {
        return "/workspaces/{$workspace->workspaceType()->value}/{$workspace->workspacePublicId()}/staff{$path}";
    }

    /**
     * Sends an invitation and returns the secret from its email.
     */
    private function invite(string $email, string $role = 'org_manager'): string
    {
        $this->actingAs($this->owner)
            ->post($this->staffUrl($this->organisation, '/invitations'), ['email' => $email, 'role' => $role])
            ->assertSessionHasNoErrors();

        $token = '';
        Notification::assertSentTo(new AnonymousNotifiable, StaffInvitation::class, function (StaffInvitation $notification, array $channels, object $notifiable) use ($email, &$token): bool {
            if ($notifiable instanceof AnonymousNotifiable && $notifiable->routes['mail'] === strtolower($email)) {
                $token = $notification->token;
            }

            return true;
        });
        Auth::logout();

        return $token;
    }

    public function test_a_landlord_registers_with_an_organisation_of_their_own(): void
    {
        $this->post('/register', [
            'name' => 'Rudo Ncube', 'email' => 'rudo@example.com', 'role' => 'landlord', 'date_of_birth' => '1980-05-05',
            'password' => 'password', 'password_confirmation' => 'password', 'terms' => '1', 'privacy' => '1',
        ])->assertRedirect('/workspaces');

        $rudo = User::query()->where('email', 'rudo@example.com')->sole();
        $workspace = $rudo->currentRoles()->sole()->workspace();

        $this->assertInstanceOf(Organisation::class, $workspace);
        $this->assertSame('Rudo Ncube', $workspace->name);
        $this->assertSame(Role::OrgOwner, $rudo->roleIn($workspace));
        $this->assertFalse($rudo->isStudent());
    }

    public function test_outsiders_cannot_tell_that_a_workspace_exists(): void
    {
        $outsider = User::factory()->landlord()->create();
        $member = $this->owner->currentRoles()->sole();

        $this->actingAs($outsider);
        $this->get($this->staffUrl($this->organisation))->assertNotFound();
        $this->post($this->staffUrl($this->organisation, '/invitations'), ['email' => 'x@example.com', 'role' => 'org_owner'])->assertNotFound();
        $this->patch($this->staffUrl($this->organisation, "/{$member->id}"), ['new_role' => 'org_staff'])->assertNotFound();
        $this->delete($this->staffUrl($this->organisation, "/{$member->id}"))->assertNotFound();

        $this->actingAs(User::factory()->admin()->create())->get($this->staffUrl($this->organisation))->assertNotFound();
        Auth::logout();
        $this->get($this->staffUrl($this->organisation))->assertRedirect('/login');
    }

    public function test_managing_staff_asks_for_the_password_again(): void
    {
        $this->withSession(['auth.password_confirmed_at' => 0]);

        $this->actingAs($this->owner)->get($this->staffUrl($this->organisation))->assertRedirect('/confirm-password');
        $this->post($this->staffUrl($this->organisation, '/invitations'), ['email' => 'x@example.com', 'role' => 'org_owner'])
            ->assertRedirect('/confirm-password');

        $this->assertDatabaseEmpty('invitations');
    }

    public function test_members_without_permission_are_refused(): void
    {
        foreach ([Role::OrgManager, Role::OrgStaff] as $role) {
            $member = User::factory()->withRole($role, $this->organisation)->create();

            $this->actingAs($member)->get($this->staffUrl($this->organisation))->assertForbidden();
            $this->actingAs($member)
                ->post($this->staffUrl($this->organisation, '/invitations'), ['email' => 'x@example.com', 'role' => 'org_owner'])
                ->assertForbidden();
        }

        $institution = Institution::factory()->create();
        foreach ([Role::InstOfficer, Role::InstModerator, Role::InstAnalyst] as $role) {
            $this->actingAs(User::factory()->withRole($role, $institution)->create())
                ->get($this->staffUrl($institution))->assertForbidden();
        }
        $this->actingAs(User::factory()->withRole(Role::InstAdmin, $institution)->create())
            ->get($this->staffUrl($institution))->assertOk();
    }

    public function test_an_owner_cannot_act_on_another_organisation_through_their_own(): void
    {
        $victim = User::factory()->landlord()->create();
        $theirs = $victim->currentRoles()->sole();

        $this->actingAs($this->owner);
        $this->delete($this->staffUrl($this->organisation, "/{$theirs->id}"))->assertNotFound();
        $this->patch($this->staffUrl($this->organisation, "/{$theirs->id}"), ['new_role' => 'org_staff'])->assertNotFound();

        $this->assertSame(Role::OrgOwner, $victim->roleIn($theirs->workspace()));
    }

    public function test_roles_from_elsewhere_cannot_be_offered(): void
    {
        $this->actingAs($this->owner);

        foreach (['super_admin', 'inst_admin', 'nonsense'] as $role) {
            $this->post($this->staffUrl($this->organisation, '/invitations'), ['email' => 'x@example.com', 'role' => $role])
                ->assertSessionHasErrors('role');
        }
    }

    public function test_a_new_person_registers_verifies_and_accepts(): void
    {
        $token = $this->invite('New@Example.com');

        $this->get("/invitations/{$token}")->assertOk()->assertSee($this->organisation->name);
        $this->get('/register')->assertSee('new@example.com');
        $this->post('/register', [
            'name' => 'New Person', 'email' => 'new@example.com', 'date_of_birth' => '1995-05-05',
            'password' => 'password', 'password_confirmation' => 'password', 'terms' => '1', 'privacy' => '1',
        ])->assertRedirect("/invitations/{$token}");

        $person = User::query()->where('email', 'new@example.com')->sole();
        $this->assertFalse($person->isStudent());

        $this->post("/invitations/{$token}")->assertSessionHasErrors('invitation');
        $this->assertNull($person->roleIn($this->organisation));

        $this->get(URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $person->id, 'hash' => sha1($person->email)]));
        $this->get('/dashboard')->assertRedirect("/invitations/{$token}");
        $this->post("/invitations/{$token}")->assertRedirect('/workspaces');

        $this->assertSame(Role::OrgManager, $person->roleIn($this->organisation));
        $this->get('/workspaces')->assertOk()->assertSee($this->organisation->name)->assertDontSee('Manage staff');
    }

    public function test_a_forwarded_link_is_useless_to_anyone_else(): void
    {
        $token = $this->invite('invited@example.com');
        $thief = User::factory()->student()->create();

        $this->actingAs($thief)->get("/invitations/{$token}")->assertDontSee('Accept invitation');
        $this->post("/invitations/{$token}")->assertSessionHasErrors('invitation');

        $this->assertNull($thief->roleIn($this->organisation));
    }

    public function test_an_invitation_works_once(): void
    {
        $token = $this->invite('invited@example.com');
        $person = User::factory()->create(['email' => 'invited@example.com']);

        $this->actingAs($person)->post("/invitations/{$token}")->assertSessionHasNoErrors();
        app(RevokeRole::class)($person, $this->organisation, $this->owner);

        $this->post("/invitations/{$token}")->assertSessionHasErrors('invitation');
        $this->assertNull($person->roleIn($this->organisation));
    }

    public function test_expired_cancelled_and_replaced_invitations_stop_working(): void
    {
        $replaced = $this->invite('a@example.com');
        $this->invite('a@example.com', 'org_staff');
        $this->get("/invitations/{$replaced}")->assertStatus(410);

        $cancelled = $this->invite('b@example.com');
        $invitation = Invitation::query()->where('email', 'b@example.com')->sole();
        $this->actingAs($this->owner)->delete($this->staffUrl($this->organisation, "/invitations/{$invitation->id}"));
        $this->get("/invitations/{$cancelled}")->assertStatus(410);

        $expired = $this->invite('c@example.com');
        $this->travel(InviteStaff::DAYS_VALID)->days();
        $this->get("/invitations/{$expired}")->assertStatus(410);
    }

    public function test_an_invitation_dies_when_its_sender_loses_their_role(): void
    {
        $token = $this->invite('friend@example.com', 'org_owner');
        $second = User::factory()->withRole(Role::OrgOwner, $this->organisation)->create();
        app(RevokeRole::class)($this->owner, $this->organisation, $second);

        $friend = User::factory()->create(['email' => 'friend@example.com', 'date_of_birth' => '1990-01-01']);
        $this->actingAs($friend)->post("/invitations/{$token}")->assertSessionHasErrors('invitation');

        $this->assertNull($friend->roleIn($this->organisation));
    }

    public function test_the_secret_is_not_stored(): void
    {
        $token = $this->invite('invited@example.com');

        $this->assertDatabaseMissing('invitations', ['token_hash' => $token]);
        $this->assertDatabaseHas('invitations', ['token_hash' => hash('sha256', $token)]);
    }

    public function test_someone_under_18_cannot_become_an_owner(): void
    {
        $token = $this->invite('young@example.com', 'org_owner');
        $young = User::factory()->create(['email' => 'young@example.com', 'date_of_birth' => now()->subYears(17)]);

        $this->actingAs($young)->post("/invitations/{$token}")->assertSessionHasErrors('invitation');

        $this->assertNull($young->roleIn($this->organisation));
        $this->assertDatabaseHas('invitations', ['email' => 'young@example.com', 'accepted_at' => null]);
    }

    public function test_an_owner_can_change_and_remove_staff(): void
    {
        $member = User::factory()->withRole(Role::OrgStaff, $this->organisation)->create();
        $assignment = $member->currentRoles()->sole();

        $this->actingAs($this->owner)
            ->patch($this->staffUrl($this->organisation, "/{$assignment->id}"), ['new_role' => 'org_owner'])
            ->assertSessionHasNoErrors();
        $this->assertSame(Role::OrgOwner, $member->roleIn($this->organisation));

        $own = $this->owner->currentRoles()->sole();
        $this->delete($this->staffUrl($this->organisation, "/{$own->id}"))->assertRedirect('/workspaces');
        $this->get($this->staffUrl($this->organisation))->assertNotFound();
    }

    public function test_the_last_owner_sees_why_they_cannot_leave(): void
    {
        $own = $this->owner->currentRoles()->sole();

        $this->actingAs($this->owner)
            ->delete($this->staffUrl($this->organisation, "/{$own->id}"))
            ->assertSessionHasErrors('staff');
    }

    public function test_deleting_an_account_respects_ownership(): void
    {
        User::factory()->withRole(Role::OrgStaff, $this->organisation)->create();
        $this->actingAs($this->owner)->delete('/profile', ['password' => 'password'])
            ->assertSessionHasErrorsIn('userDeletion', 'password');
        $this->assertModelExists($this->owner);

        $alone = User::factory()->landlord()->create();
        $theirs = $alone->currentRoles()->sole()->workspace();
        $this->actingAs($alone)->delete('/profile', ['password' => 'password'])->assertRedirect('/');
        $this->assertModelMissing($alone);
        $this->assertModelMissing($theirs);
        $this->assertGuest();
    }
}
