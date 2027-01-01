<?php

namespace App\Modules\Identity\Models;

use App\Models\User;
use App\Modules\Identity\Concerns\BelongsToWorkspace;
use App\Modules\Identity\Enums\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Created and ended only by GrantRole and RevokeRole.
 *
 * @property int $id
 * @property int $user_id
 * @property Role $role
 * @property Carbon|null $revoked_at
 */
class RoleAssignment extends Model
{
    use BelongsToWorkspace;

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['role' => Role::class, 'revoked_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeCurrent(Builder $query): void
    {
        $query->whereNull('revoked_at');
    }
}
