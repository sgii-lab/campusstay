<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Models\Invitation;
use App\Modules\Identity\Support\RoleRules;
use App\Modules\Platform\Actions\RecordAudit;
use DomainException;
use Illuminate\Support\Facades\DB;

class AcceptInvitation
{
    public function __construct(private GrantRole $grantRole, private RecordAudit $audit) {}

    /**
     * The link alone is not enough: the user must own the invited address.
     */
    public function __invoke(string $token, User $user): Invitation
    {
        return DB::transaction(function () use ($token, $user): Invitation {
            $invitation = Invitation::findUsable($token);
            $workspace = $invitation?->workspace();

            if ($invitation === null || $workspace === null) {
                throw new DomainException('This invitation is no longer valid. Ask for a new one.');
            }

            RoleRules::lock($workspace);

            if (! $user->isActive() || ! $user->hasVerifiedEmail() || $user->email !== $invitation->email) {
                throw new DomainException('Sign in with the invited email address, and verify it, to accept.');
            }

            if ($user->roleIn($workspace) !== null) {
                throw new DomainException('You already have a role here.');
            }

            // Decides the winner if the link is used twice at the same moment.
            $accepted = Invitation::query()->whereKey($invitation->id)->open()->update(['accepted_at' => now()]);

            if (! $accepted) {
                throw new DomainException('This invitation is no longer valid. Ask for a new one.');
            }

            ($this->grantRole)($user, $invitation->role, $workspace, $invitation->inviter);
            ($this->audit)('invitation.accepted', $invitation, $user, [], $invitation->organisation_id, $invitation->institution_id);

            return $invitation;
        });
    }
}
