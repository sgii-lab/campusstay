<?php

namespace App\View\Components\Layouts;

use App\Models\User;
use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\WorkspaceType;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * The signed-in layout for students, providers and institutions. The admin
 * portal is Filament's. List only pages that exist.
 */
class Portal extends Component
{
    public string $portal;

    /**
     * @var array<string, list<array{route: string, parameters: list<string>, label: string}>>
     */
    public array $navigation;

    public function __construct(public string $title, public ?Workspace $workspace = null, public ?string $intro = null)
    {
        $user = Auth::user();
        assert($user instanceof User);

        $this->portal = match ($workspace?->workspaceType()) {
            WorkspaceType::Organisation => 'Provider',
            WorkspaceType::Institution => 'Institution',
            null => $user->isStudent() ? 'Student' : 'Account',
        };
        $this->navigation = $this->buildNavigation($user);
    }

    public function render(): View
    {
        return view('components.layouts.portal');
    }

    /**
     * @return array<string, list<array{route: string, parameters: list<string>, label: string}>>
     */
    private function buildNavigation(User $user): array
    {
        $groups = [];

        if ($this->workspace !== null) {
            $type = $this->workspace->workspaceType();
            $key = [$type->value, $this->workspace->workspacePublicId()];
            $links = [$this->link('workspaces.show', 'Overview', $key)];

            if ($user->hasPermission($type->staffPermission(), $this->workspace)) {
                $links[] = $this->link('workspaces.staff.index', 'Staff', $key);
            }

            $groups[$this->workspace->workspaceName()] = $links;
        }

        $general = [];

        if ($user->isStudent()) {
            $general[] = $this->link('student.dashboard', 'Student overview');
        }

        if (! $user->isStudent() || $user->currentRoles()->exists()) {
            $general[] = $this->link('workspaces.index', 'Workspaces');
        }

        $groups['General'] = $general;
        $groups['Account'] = [
            $this->link('profile.edit', 'Profile'),
            $this->link('password.edit', 'Password'),
            $this->link('devices.index', 'Signed-in devices'),
        ];

        return $groups;
    }

    /**
     * @param  list<string>  $parameters
     * @return array{route: string, parameters: list<string>, label: string}
     */
    private function link(string $route, string $label, array $parameters = []): array
    {
        return ['route' => $route, 'parameters' => $parameters, 'label' => $label];
    }
}
