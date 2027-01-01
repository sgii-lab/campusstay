<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Enums\AccountStatus;
use App\Modules\Identity\Enums\Permission;
use App\Modules\Identity\Support\RoleRules;
use App\Modules\Platform\Actions\RecordAudit;
use Illuminate\Support\Facades\DB;

class ReinstateUser
{
    public function __construct(private RecordAudit $audit) {}

    public function __invoke(User $user, User $by): void
    {
        DB::transaction(function () use ($user, $by): void {
            RoleRules::authorise($by, Permission::UsersSuspend);

            if ($user->isPlatformStaff()) {
                RoleRules::authorise($by, Permission::PlatformRolesManage);
            }

            $user->forceFill([
                'status' => AccountStatus::Active,
                'suspended_at' => null,
                'suspended_by' => null,
                'suspension_reason' => null,
            ])->save();

            ($this->audit)('user.reinstated', $user, $by);
        });
    }
}
