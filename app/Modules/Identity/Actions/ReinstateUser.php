<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Enums\AccountStatus;

class ReinstateUser
{
    public function __invoke(User $user): void
    {
        $user->forceFill([
            'status' => AccountStatus::Active,
            'suspended_at' => null,
            'suspended_by' => null,
            'suspension_reason' => null,
        ])->save();
    }
}
