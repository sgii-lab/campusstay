<?php

namespace App\Modules\Identity\Concerns;

use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\Permission;
use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Models\RoleAssignment;
use App\Modules\Identity\Models\StudentProfile;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait HasRoles
{
    /**
     * @return HasMany<RoleAssignment, $this>
     */
    public function currentRoles(): HasMany
    {
        return $this->hasMany(RoleAssignment::class)->whereNull('revoked_at');
    }

    /**
     * @return HasOne<StudentProfile, $this>
     */
    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function isStudent(): bool
    {
        return $this->studentProfile()->exists();
    }

    /**
     * The user's role in one workspace, or on the platform if none is given.
     * Always read from the database, so a removed role stops working at once.
     */
    public function roleIn(?Workspace $workspace): ?Role
    {
        return $this->currentRoles()->in($workspace)->first()?->role;
    }

    /**
     * The only question the rest of the application should ask. A role in one
     * workspace never counts in another, and platform roles do not reach into
     * workspaces.
     */
    public function hasPermission(Permission $permission, ?Workspace $workspace = null): bool
    {
        return $this->isActive()
            && in_array($permission, $this->roleIn($workspace)?->permissions() ?? [], true);
    }

    public function isPlatformStaff(): bool
    {
        return $this->roleIn(null) !== null;
    }
}
