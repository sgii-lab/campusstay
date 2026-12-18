<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Enums\AccountStatus;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SuspendUser
{
    public function __construct(private EndSessions $endSessions) {}

    public function __invoke(User $user, User $by, string $reason): void
    {
        if ($user->is($by)) {
            throw new DomainException('You cannot suspend your own account.');
        }

        DB::transaction(function () use ($user, $by, $reason): void {
            $user->forceFill([
                'status' => AccountStatus::Suspended,
                'suspended_at' => now(),
                'suspended_by' => $by->id,
                'suspension_reason' => $reason,
                // Invalidates every "remember me" cookie.
                'remember_token' => Str::random(60),
            ])->save();

            ($this->endSessions)($user);
        });
    }
}
