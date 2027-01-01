<?php

namespace App\Modules\Identity\Concerns;

use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\WorkspaceType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * For records held in one organisation, one institution, or the platform.
 *
 * @property int|null $organisation_id
 * @property int|null $institution_id
 */
trait BelongsToWorkspace
{
    /**
     * Null means the whole platform.
     */
    public function workspace(): (Model&Workspace)|null
    {
        foreach (WorkspaceType::cases() as $type) {
            $id = $this->getAttribute($type->column());

            if ($id !== null) {
                return $type->model()::query()->findOrFail($id);
            }
        }

        return null;
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeIn(Builder $query, ?Workspace $workspace): void
    {
        $query->where(self::workspaceColumns($workspace));
    }

    /**
     * @return array<string, int|null>
     */
    public static function workspaceColumns(?Workspace $workspace): array
    {
        $columns = [];

        foreach (WorkspaceType::cases() as $type) {
            $columns[$type->column()] = $workspace?->workspaceType() === $type ? $workspace->workspaceId() : null;
        }

        return $columns;
    }
}
