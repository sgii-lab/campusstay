<?php

namespace Tests\Unit\Identity;

use App\Modules\Identity\Enums\Permission;
use App\Modules\Identity\Enums\Role;
use PHPUnit\Framework\TestCase;

class RolePermissionsTest extends TestCase
{
    /**
     * Written out by hand from docs/PERMISSIONS_MATRIX.md, so that a change to
     * the code alone fails this test.
     */
    private const ALLOWED = [
        'super_admin' => ['users.view', 'users.suspend', 'platform_roles.manage', 'audit.view'],
        'verifier' => ['users.view'],
        'listing_moderator' => ['users.view'],
        'support' => ['users.view', 'users.suspend'],
        'finance' => ['users.view'],
        'analyst' => [],
        'org_owner' => ['organisation.view', 'organisation.staff.manage'],
        'org_manager' => ['organisation.view'],
        'org_staff' => ['organisation.view'],
        'inst_admin' => ['institution.view', 'institution.staff.manage'],
        'inst_officer' => ['institution.view'],
        'inst_moderator' => ['institution.view'],
        'inst_analyst' => ['institution.view'],
    ];

    public function test_every_role_has_exactly_the_documented_permissions(): void
    {
        $this->assertSameSize(self::ALLOWED, Role::cases());

        foreach (Role::cases() as $role) {
            foreach (Permission::cases() as $permission) {
                $this->assertSame(
                    in_array($permission->value, self::ALLOWED[$role->value], true),
                    in_array($permission, $role->permissions(), true),
                    "{$role->value} / {$permission->value}",
                );
            }
        }
    }
}
