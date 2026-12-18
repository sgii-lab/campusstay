<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Enums\WorkspaceType;
use App\Modules\Identity\Models\RoleAssignment;
use App\Modules\Identity\Support\RoleRules;
use App\Modules\Platform\Actions\RecordAudit;
use Illuminate\Support\Facades\DB;

class DeleteAccount
{
    public function __construct(private EndSessions $endSessions, private RecordAudit $audit) {}

    /**
     * An organisation with nobody else in it goes too. Otherwise the last
     * owner or administrator must hand over first.
     */
    public function __invoke(User $user): void
    {
        DB::transaction(function () use ($user): void {
            foreach ($user->currentRoles()->orderBy('id')->get() as $assignment) {
                $workspace = $assignment->workspace();
                RoleRules::lock($workspace);

                $isAlone = RoleAssignment::query()->current()->in($workspace)
                    ->where('user_id', '!=', $user->id)->doesntExist();

                if ($isAlone && $workspace?->workspaceType() === WorkspaceType::Organisation) {
                    ($this->audit)('organisation.deleted', $workspace, $user, [], $workspace->workspaceId());
                    $workspace->delete();

                    continue;
                }

                RoleRules::ensureAnotherLead($user, $assignment->role, $workspace);
            }

            ($this->audit)('user.deleted', $user, $user);
            ($this->endSessions)($user);
            $user->delete();
        });
    }
}
