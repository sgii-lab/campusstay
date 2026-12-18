<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Models\RoleAssignment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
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
}
