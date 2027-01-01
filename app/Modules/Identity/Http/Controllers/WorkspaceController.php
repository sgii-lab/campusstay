<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Enums\WorkspaceType;
use App\Modules\Identity\Http\Concerns\FindsWorkspace;
use App\Modules\Identity\Models\RoleAssignment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
    use FindsWorkspace;

    public function index(Request $request): View
    {
        $workspaces = $request->user()->currentRoles()->get()
            ->map(fn (RoleAssignment $assignment): array => [
                'workspace' => $assignment->workspace(),
                'role' => $assignment->role,
            ])
            ->filter(fn (array $row): bool => $row['workspace'] !== null)
            ->sortBy(fn (array $row): string => $row['workspace']->workspaceName());

        return view('workspaces.index', ['workspaces' => $workspaces]);
    }

    public function show(Request $request, WorkspaceType $type, string $workspace): View
    {
        $workspace = $this->findWorkspace($request, $type, $workspace, $type->viewPermission());

        return view('workspaces.show', [
            'workspace' => $workspace,
            'role' => $request->user()->roleIn($workspace),
            'routeKey' => [$type->value, $workspace->workspacePublicId()],
            'managesStaff' => $request->user()->hasPermission($type->staffPermission(), $workspace),
            'staffCount' => RoleAssignment::query()->current()->in($workspace)->count(),
        ]);
    }
}
