<?php

namespace App\Modules\Identity\Enums;

use App\Modules\Identity\Contracts\Workspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use LogicException;

/**
 * The places, other than the platform itself, where people hold roles. Each
 * module registers its model under this name, so Identity depends on neither.
 */
enum WorkspaceType: string
{
    case Organisation = 'organisation';
    case Institution = 'institution';

    /**
     * The column that links a role or invitation to this kind of workspace.
     */
    public function column(): string
    {
        return $this->value.'_id';
    }

    /**
     * @return class-string<Model&Workspace>
     */
    public function model(): string
    {
        $model = Relation::getMorphedModel($this->value);

        if ($model === null || ! is_subclass_of($model, Workspace::class)) {
            throw new LogicException("No workspace model is registered for [{$this->value}].");
        }

        return $model;
    }

    public function staffPermission(): Permission
    {
        return match ($this) {
            self::Organisation => Permission::OrganisationStaffManage,
            self::Institution => Permission::InstitutionStaffManage,
        };
    }

    public function viewPermission(): Permission
    {
        return match ($this) {
            self::Organisation => Permission::OrganisationView,
            self::Institution => Permission::InstitutionView,
        };
    }
}
