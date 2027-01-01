<?php

namespace App\Modules\Platform\Actions;

use App\Models\User;
use App\Modules\Platform\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class RecordAudit
{
    /**
     * Call inside the same transaction as the change, so that neither can be
     * saved without the other. Entries are permanent: never pass passwords,
     * tokens or contact details.
     *
     * @param  array<string, mixed>  $changes
     */
    public function __invoke(
        string $action,
        Model $subject,
        ?User $actor = null,
        array $changes = [],
        ?int $organisationId = null,
        ?int $institutionId = null,
    ): void {
        AuditLog::query()->create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'organisation_id' => $organisationId,
            'institution_id' => $institutionId,
            'changes' => $changes,
            'ip_address' => app()->runningInConsole() && ! app()->runningUnitTests() ? null : request()->ip(),
            'occurred_at' => now(),
        ]);
    }
}
