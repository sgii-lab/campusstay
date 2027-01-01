<?php

namespace App\Modules\Identity\Support;

use App\Models\User;
use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\Permission;
use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Models\RoleAssignment;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

/**
 * Checks shared by every action that changes who can do what.
 */
class RoleRules
{
    public static function authorise(User $actor, Permission $permission, ?Workspace $workspace = null): void
    {
        if (! $actor->hasPermission($permission, $workspace)) {
            throw new AuthorizationException;
        }
    }

    public static function authoriseManaging(User $actor, ?Workspace $workspace): void
    {
        self::authorise(
            $actor,
            $workspace?->workspaceType()->staffPermission() ?? Permission::PlatformRolesManage,
            $workspace,
        );
    }

    /**
     * Makes role changes in one place wait for each other until the end of the
     * transaction. Without this, two owners could remove each other at the
     * same moment and leave nobody in charge.
     */
    public static function lock(?Workspace $workspace): void
    {
        $key = $workspace === null
            ? 'roles:platform'
            : "roles:{$workspace->workspaceType()->value}:{$workspace->workspaceId()}";

        DB::select('SELECT pg_advisory_xact_lock(hashtextextended(?, 0))', [$key]);
    }

    /**
     * Call after lock().
     */
    public static function ensureAnotherLead(User $leaving, Role $role, ?Workspace $workspace): void
    {
        if (! $role->isLead()) {
            return;
        }

        $another = RoleAssignment::query()
            ->current()
            ->in($workspace)
            ->where('role', $role)
            ->where('user_id', '!=', $leaving->id)
            ->whereRelation('user', 'status', 'active')
            ->exists();

        if (! $another) {
            throw new DomainException(sprintf(
                '%s must keep at least one active %s. Give someone else that role first.',
                $workspace?->workspaceName() ?? 'The platform',
                strtolower($role->label()),
            ));
        }
    }
}
