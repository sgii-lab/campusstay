<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Actions\CancelInvitation;
use App\Modules\Identity\Actions\GrantRole;
use App\Modules\Identity\Actions\InviteStaff;
use App\Modules\Identity\Actions\RevokeRole;
use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Enums\WorkspaceType;
use App\Modules\Identity\Models\Invitation;
use App\Modules\Identity\Models\RoleAssignment;
use App\Modules\Identity\Support\RoleRules;
use Closure;
use DomainException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request, WorkspaceType $type, string $workspace): View
    {
        $workspace = $this->find($request, $type, $workspace);

        return view('workspaces.staff', [
            'workspace' => $workspace,
            'routeKey' => [$type->value, $workspace->workspacePublicId()],
            'roles' => Role::optionsFor($type),
            'staff' => RoleAssignment::query()->current()->in($workspace)->with('user')->orderBy('id')->get(),
            'invitations' => Invitation::query()->open()->in($workspace)->orderBy('email')->get(),
        ]);
    }

    public function invite(Request $request, WorkspaceType $type, string $workspace, InviteStaff $inviteStaff): RedirectResponse
    {
        $workspace = $this->find($request, $type, $workspace);
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'role' => ['required', 'string', Rule::in(array_keys(Role::optionsFor($type)))],
        ]);

        return $this->attempt($request, $workspace,
            fn () => $inviteStaff($workspace, $data['email'], Role::from($data['role']), $request->user()),
            "Invitation sent to {$data['email']}.",
        );
    }

    public function changeRole(Request $request, WorkspaceType $type, string $workspace, int $assignment, GrantRole $grantRole): RedirectResponse
    {
        $workspace = $this->find($request, $type, $workspace);
        $member = RoleAssignment::query()->current()->in($workspace)->with('user')->findOrFail($assignment);
        $data = $request->validate([
            'new_role' => ['required', 'string', Rule::in(array_keys(Role::optionsFor($type)))],
        ]);

        return $this->attempt($request, $workspace,
            fn () => $grantRole($member->user, Role::from($data['new_role']), $workspace, $request->user()),
            "Role changed for {$member->user->name}.",
        );
    }

    public function remove(Request $request, WorkspaceType $type, string $workspace, int $assignment, RevokeRole $revokeRole): RedirectResponse
    {
        $workspace = $this->find($request, $type, $workspace);
        $member = RoleAssignment::query()->current()->in($workspace)->with('user')->findOrFail($assignment);

        return $this->attempt($request, $workspace,
            fn () => $revokeRole($member->user, $workspace, $request->user()),
            "{$member->user->name} no longer has access.",
        );
    }

    public function cancelInvitation(Request $request, WorkspaceType $type, string $workspace, int $invitation, CancelInvitation $cancelInvitation): RedirectResponse
    {
        $workspace = $this->find($request, $type, $workspace);
        $invitation = Invitation::query()->open()->in($workspace)->findOrFail($invitation);

        return $this->attempt($request, $workspace, fn () => $cancelInvitation($invitation, $request->user()), 'Invitation cancelled.');
    }

    /**
     * Outsiders get a 404, so they cannot learn that the workspace exists.
     * Members who may not manage staff get a 403.
     */
    private function find(Request $request, WorkspaceType $type, string $publicId): Model&Workspace
    {
        $workspace = $type->model()::query()->where('public_id', $publicId)->firstOrFail();

        abort_if($request->user()->roleIn($workspace) === null, 404);
        RoleRules::authoriseManaging($request->user(), $workspace);

        return $workspace;
    }

    /**
     * People may step down when someone else is in charge, and then can no
     * longer open the staff page.
     */
    private function attempt(Request $request, Workspace $workspace, Closure $action, string $success): RedirectResponse
    {
        try {
            $action();
        } catch (DomainException $exception) {
            return back()->withInput()->withErrors(['staff' => $exception->getMessage()]);
        }

        return $request->user()->hasPermission($workspace->workspaceType()->staffPermission(), $workspace)
            ? back()->with('status', $success)
            : redirect()->route('workspaces.index')->with('status', $success);
    }
}
