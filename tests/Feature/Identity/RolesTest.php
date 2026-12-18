<?php

namespace Tests\Feature\Identity;

use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use App\Modules\Identity\Actions\GrantRole;
use App\Modules\Identity\Actions\RevokeRole;
use App\Modules\Identity\Actions\SuspendUser;
use App\Modules\Identity\Enums\Permission;
use App\Modules\Identity\Enums\Role;
use App\Modules\Institutions\Models\Institution;
use App\Modules\Platform\Models\AuditLog;
use App\Modules\Providers\Models\Organisation;
use DomainException;
use Filament\Actions\Testing\TestAction;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_role_counts_only_in_its_own_workspace(): void
    {
        [$mine, $other] = Organisation::factory()->count(2)->create();
        $owner = User::factory()->withRole(Role::OrgOwner, $mine)->create();

        $this->assertTrue($owner->hasPermission(Permission::OrganisationStaffManage, $mine));
        $this->assertFalse($owner->hasPermission(Permission::OrganisationStaffManage, $other));
        $this->assertFalse($owner->hasPermission(Permission::OrganisationStaffManage));
        $this->assertFalse($owner->hasPermission(Permission::UsersView));
    }

    public function test_the_same_number_in_another_kind_of_workspace_is_not_confused(): void
    {
        $organisation = Organisation::factory()->create();
        $institution = Institution::factory()->create();
        DB::table('institutions')->where('id', $institution->id)->update(['id' => $organisation->id]);
        $institution = Institution::query()->findOrFail($organisation->id);

        $owner = User::factory()->withRole(Role::OrgOwner, $organisation)->create();

        $this->assertNull($owner->roleIn($institution));
    }

    public function test_platform_admins_do_not_reach_into_workspaces(): void
    {
        $this->assertFalse(
            User::factory()->admin()->create()->hasPermission(Permission::OrganisationView, Organisation::factory()->create()),
        );
    }

    public function test_suspended_users_have_no_permissions(): void
    {
        $support = User::factory()->platform(Role::Support)->create();
        $this->assertTrue($support->hasPermission(Permission::UsersView));

        app(SuspendUser::class)($support, User::factory()->admin()->create(), 'Left');

        $this->assertFalse($support->fresh()->hasPermission(Permission::UsersView));
    }

    public function test_a_role_cannot_be_given_in_the_wrong_place(): void
    {
        $this->expectException(DomainException::class);

        app(GrantRole::class)(User::factory()->create(), Role::SuperAdmin, Organisation::factory()->create());
    }

    public function test_the_database_also_refuses_a_role_in_the_wrong_place(): void
    {
        $this->expectException(QueryException::class);

        DB::table('role_assignments')->insert([
            'user_id' => User::factory()->create()->id,
            'role' => 'super_admin',
            'organisation_id' => Organisation::factory()->create()->id,
        ]);
    }

    public function test_the_database_refuses_two_current_roles_in_one_place(): void
    {
        $admin = User::factory()->admin()->create();

        $this->expectException(QueryException::class);

        DB::table('role_assignments')->insert(['user_id' => $admin->id, 'role' => 'support']);
    }

    public function test_only_super_admins_can_give_platform_roles(): void
    {
        $user = User::factory()->create();
        $support = User::factory()->platform(Role::Support)->create();

        try {
            app(GrantRole::class)($user, Role::SuperAdmin, null, $support);
            $this->fail('A support agent gave out a platform role.');
        } catch (AuthorizationException) {
            $this->assertNull($user->roleIn(null));
        }

        app(GrantRole::class)($user, Role::Finance, null, User::factory()->admin()->create());
        $this->assertSame(Role::Finance, $user->roleIn(null));
    }

    public function test_support_cannot_suspend_platform_staff(): void
    {
        $support = User::factory()->platform(Role::Support)->create();
        $admin = User::factory()->admin()->create();
        User::factory()->admin()->create();

        $this->expectException(AuthorizationException::class);

        app(SuspendUser::class)($admin, $support, 'Mischief');
    }

    public function test_the_last_lead_cannot_leave(): void
    {
        $organisation = Organisation::factory()->create();
        $owner = User::factory()->withRole(Role::OrgOwner, $organisation)->create();
        $manager = User::factory()->withRole(Role::OrgManager, $organisation)->create();

        foreach ([
            fn () => app(RevokeRole::class)($owner, $organisation, $owner),
            fn () => app(GrantRole::class)($owner, Role::OrgStaff, $organisation, $owner),
        ] as $leave) {
            try {
                $leave();
                $this->fail('The last owner left.');
            } catch (DomainException) {
                $this->assertSame(Role::OrgOwner, $owner->roleIn($organisation));
            }
        }

        app(GrantRole::class)($manager, Role::OrgOwner, $organisation, $owner);
        app(RevokeRole::class)($owner, $organisation, $owner);

        $this->assertNull($owner->roleIn($organisation));
        $this->assertSame(Role::OrgOwner, $manager->roleIn($organisation));
    }

    public function test_a_suspended_lead_does_not_count_as_someone_in_charge(): void
    {
        [$staying, $suspended] = User::factory()->admin()->count(2)->create();
        app(SuspendUser::class)($suspended, $staying, 'Left');

        $this->expectException(DomainException::class);

        app(RevokeRole::class)($staying, null, $staying);
    }

    public function test_a_new_platform_role_ends_sessions_started_without_a_code(): void
    {
        $user = User::factory()->create();
        DB::table('sessions')->insert(['id' => 'old', 'user_id' => $user->id, 'payload' => '', 'last_activity' => time()]);

        app(GrantRole::class)($user, Role::Support, null, User::factory()->admin()->create());

        $this->assertDatabaseMissing('sessions', ['id' => 'old']);
    }

    /**
     * @param  list<string>  $open
     */
    #[DataProvider('adminPages')]
    public function test_admin_pages_follow_the_role(Role $role, array $open): void
    {
        $this->actingAs(User::factory()->platform($role)->create());

        $this->get('/admin')->assertOk();

        foreach (['/admin/users', '/admin/audit-log'] as $path) {
            in_array($path, $open, true)
                ? $this->get($path)->assertOk()
                : $this->get($path)->assertForbidden();
        }
    }

    /**
     * @return array<string, array{Role, list<string>}>
     */
    public static function adminPages(): array
    {
        return [
            'super admin' => [Role::SuperAdmin, ['/admin/users', '/admin/audit-log']],
            'support' => [Role::Support, ['/admin/users']],
            'verifier' => [Role::Verifier, ['/admin/users']],
            'listing moderator' => [Role::ListingModerator, ['/admin/users']],
            'finance' => [Role::Finance, ['/admin/users']],
            'analyst' => [Role::Analyst, []],
        ];
    }

    public function test_admin_buttons_follow_the_role(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs(User::factory()->platform(Role::Verifier)->create());
        Livewire::test(ListUsers::class)
            ->assertActionHidden(TestAction::make('suspend')->table($user))
            ->assertActionHidden(TestAction::make('platformRole')->table($user));

        $this->actingAs(User::factory()->platform(Role::Support)->create());
        Livewire::test(ListUsers::class)
            ->assertActionVisible(TestAction::make('suspend')->table($user))
            ->assertActionHidden(TestAction::make('suspend')->table($admin))
            ->assertActionHidden(TestAction::make('platformRole')->table($user));
    }

    public function test_a_super_admin_can_set_and_remove_a_platform_role(): void
    {
        $user = User::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('platformRole')->table($user), ['role' => 'support', 'password' => 'wrong'])
            ->assertHasFormErrors(['password']);
        $this->assertNull($user->roleIn(null));

        Livewire::test(ListUsers::class)
            ->callAction(TestAction::make('platformRole')->table($user), ['role' => 'support', 'password' => 'password'])
            ->assertHasNoFormErrors();
        $this->assertSame(Role::Support, $user->roleIn(null));

        Livewire::test(ListUsers::class)->callAction(TestAction::make('platformRole')->table($user), ['role' => null, 'password' => 'password']);
        $this->assertNull($user->roleIn(null));

        Livewire::test(ListAuditLogs::class)
            ->assertCanSeeTableRecords(AuditLog::query()->where('subject_id', $user->id)->get())
            ->assertSee('role.revoked');
    }
}
