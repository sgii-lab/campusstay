<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Models\Invitation;
use App\Modules\Identity\Models\RoleAssignment;
use App\Modules\Identity\Notifications\StaffInvitation;
use App\Modules\Identity\Support\RoleRules;
use App\Modules\Platform\Actions\RecordAudit;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class InviteStaff
{
    public const DAYS_VALID = 7;

    public function __construct(private RecordAudit $audit) {}

    /**
     * Inviting the same address again replaces the earlier invitation.
     */
    public function __invoke(Workspace $workspace, string $email, Role $role, User $by): Invitation
    {
        if ($role->workspaceType() !== $workspace->workspaceType()) {
            throw new DomainException("The role {$role->label()} does not belong here.");
        }

        $email = Str::lower($email);
        $token = Str::random(64);

        $invitation = DB::transaction(function () use ($workspace, $email, $role, $by, $token): Invitation {
            RoleRules::lock($workspace);
            RoleRules::authoriseManaging($by, $workspace);

            if (RoleAssignment::query()->current()->in($workspace)->whereRelation('user', 'email', $email)->exists()) {
                throw new DomainException('This person already has a role here.');
            }

            Invitation::query()
                ->in($workspace)
                ->where('email', $email)
                ->whereNull('accepted_at')
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);

            $columns = Invitation::workspaceColumns($workspace);
            $invitation = Invitation::query()->create([
                'email' => $email,
                'role' => $role,
                'invited_by' => $by->id,
                'token_hash' => Invitation::hashToken($token),
                'expires_at' => now()->addDays(self::DAYS_VALID),
                ...$columns,
            ]);

            ($this->audit)('invitation.sent', $invitation, $by, ['role' => $role->value], $columns['organisation_id'], $columns['institution_id']);

            return $invitation;
        });

        Notification::route('mail', $email)->notify(new StaffInvitation($workspace->workspaceName(), $role, $by->name, $token));

        return $invitation;
    }
}
