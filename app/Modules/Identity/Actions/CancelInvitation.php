<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Models\Invitation;
use App\Modules\Identity\Support\RoleRules;
use App\Modules\Platform\Actions\RecordAudit;
use Illuminate\Support\Facades\DB;

class CancelInvitation
{
    public function __construct(private RecordAudit $audit) {}

    public function __invoke(Invitation $invitation, User $by): void
    {
        DB::transaction(function () use ($invitation, $by): void {
            $workspace = $invitation->workspace();
            RoleRules::lock($workspace);
            RoleRules::authoriseManaging($by, $workspace);

            $cancelled = Invitation::query()->whereKey($invitation->id)->open()->update(['revoked_at' => now()]);

            if ($cancelled) {
                ($this->audit)('invitation.cancelled', $invitation, $by, [], $invitation->organisation_id, $invitation->institution_id);
            }
        });
    }
}
