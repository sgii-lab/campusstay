<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Support\RoleRules;
use App\Modules\Platform\Actions\RecordAudit;
use Illuminate\Support\Facades\DB;

class RevokeRole
{
    public function __construct(private RecordAudit $audit) {}

    public function __invoke(User $user, ?Workspace $workspace, User $by): void
    {
        DB::transaction(function () use ($user, $workspace, $by): void {
            RoleRules::lock($workspace);
            RoleRules::authoriseManaging($by, $workspace);

            $assignment = $user->currentRoles()->in($workspace)->first();

            if ($assignment === null) {
                return;
            }

            RoleRules::ensureAnotherLead($user, $assignment->role, $workspace);

            $assignment->update(['revoked_at' => now()]);

            ($this->audit)('role.revoked', $user, $by, [
                'role' => ['from' => $assignment->role->value, 'to' => null],
            ], $assignment->organisation_id, $assignment->institution_id);
        });
    }
}
