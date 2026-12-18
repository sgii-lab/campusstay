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
 * @property int $id
 * @property string $email
 * @property Role $role
 * @property User|null $inviter
 * @property Carbon $expires_at
 */
class Invitation extends Model
{
    use BelongsToWorkspace;

    protected $guarded = [];

    protected $hidden = ['token_hash'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => Role::class,
            'expires_at' => 'datetime',
            'accepted_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    /**
     * Not yet accepted, cancelled or expired.
     *
     * @param  Builder<static>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $query->whereNull('accepted_at')->whereNull('revoked_at')->where('expires_at', '>', now());
    }

    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Finds an invitation that can still be used. It stops working if the
     * person who sent it may no longer manage staff there.
     */
    public static function findUsable(?string $token): ?self
    {
        if (blank($token)) {
            return null;
        }

        $invitation = self::query()->open()->where('token_hash', self::hashToken($token))->first();

        return $invitation?->inviterStillAllowed() ? $invitation : null;
    }

    public function inviterStillAllowed(): bool
    {
        $workspace = $this->workspace();

        return $workspace !== null
            && (bool) $this->inviter?->hasPermission($workspace->workspaceType()->staffPermission(), $workspace);
    }
}
