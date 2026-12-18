<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Enums\AccountStatus;
use App\Modules\Identity\Enums\Permission;
use App\Modules\Identity\Support\RoleRules;
use App\Modules\Platform\Actions\RecordAudit;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SuspendUser
{
    public function __construct(private EndSessions $endSessions, private RecordAudit $audit) {}

    public function __invoke(User $user, User $by, string $reason): void
    {
        if ($user->is($by)) {
            throw new DomainException('You cannot suspend your own account.');
        }

        DB::transaction(function () use ($user, $by, $reason): void {
            RoleRules::lock(null);
            RoleRules::authorise($by, Permission::UsersSuspend);

            $platformRole = $user->roleIn(null);

            // Otherwise a support agent could lock out the people above them.
            if ($platformRole !== null) {
                RoleRules::authorise($by, Permission::PlatformRolesManage);
                RoleRules::ensureAnotherLead($user, $platformRole, null);
            }

            $user->forceFill([
                'status' => AccountStatus::Suspended,
                'suspended_at' => now(),
                'suspended_by' => $by->id,
                'suspension_reason' => $reason,
                // Invalidates every "remember me" cookie.
                'remember_token' => Str::random(60),
            ])->save();

            ($this->endSessions)($user);
            ($this->audit)('user.suspended', $user, $by, ['reason' => $reason]);
        });
    }
}
