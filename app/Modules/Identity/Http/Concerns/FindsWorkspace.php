<?php

namespace App\Modules\Identity\Http\Concerns;

use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\Permission;
use App\Modules\Identity\Enums\WorkspaceType;
use App\Modules\Identity\Support\RoleRules;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

trait FindsWorkspace
{
    /**
     * Outsiders get a 404, so they cannot learn that the workspace exists.
     * Members without the permission get a 403.
     */
    private function findWorkspace(Request $request, WorkspaceType $type, string $publicId, Permission $permission): Model&Workspace
    {
        $workspace = $type->model()::query()->where('public_id', $publicId)->firstOrFail();

        abort_if($request->user()->roleIn($workspace) === null, 404);
        RoleRules::authorise($request->user(), $permission, $workspace);

        return $workspace;
    }
}
