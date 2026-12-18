<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Models\RoleAssignment;
use App\Modules\Identity\Support\RoleRules;
use App\Modules\Platform\Actions\RecordAudit;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GrantRole
{
    public function __construct(private RecordAudit $audit, private EndSessions $endSessions) {}

    /**
     * Gives someone a role, replacing any role they hold in the same place.
     * Leave $by empty only when the system itself is acting.
     */
    public function __invoke(User $user, Role $role, ?Workspace $workspace = null, ?User $by = null): RoleAssignment
    {
        if ($role->workspaceType() !== $workspace?->workspaceType()) {
            throw new DomainException("The role {$role->label()} does not belong here.");
        }

        return DB::transaction(function () use ($user, $role, $workspace, $by): RoleAssignment {
            RoleRules::lock($workspace);

            if ($by !== null) {
                RoleRules::authoriseManaging($by, $workspace);
            }

            if ($role === Role::OrgOwner && ! $user->isAdult()) {
                throw new DomainException('An owner must be 18 or over.');
            }

            $current = $user->currentRoles()->in($workspace)->first();

            if ($current?->role === $role) {
                return $current;
            }

            if ($current !== null) {
                RoleRules::ensureAnotherLead($user, $current->role, $workspace);
                $current->update(['revoked_at' => now()]);
            }

            $columns = RoleAssignment::workspaceColumns($workspace);
            $assignment = RoleAssignment::query()->create([
                'user_id' => $user->id,
                'role' => $role,
                'granted_by' => $by?->id,
                ...$columns,
            ]);

            // Platform staff must come back through the authenticator check.
            if ($workspace === null) {
                $user->forceFill(['remember_token' => Str::random(60)])->save();
                ($this->endSessions)($user);
            }

            ($this->audit)('role.granted', $user, $by, [
                'role' => ['from' => $current?->role->value, 'to' => $role->value],
            ], $columns['organisation_id'], $columns['institution_id']);

            return $assignment;
        });
    }
}
