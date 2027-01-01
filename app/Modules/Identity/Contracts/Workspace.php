<?php

namespace App\Modules\Identity\Contracts;

use App\Modules\Identity\Enums\WorkspaceType;
use Illuminate\Database\Eloquent\Model;

/**
 * An organisation or an institution: somewhere people hold roles.
 *
 * @phpstan-require-extends Model
 */
interface Workspace
{
    public function workspaceType(): WorkspaceType;

    public function workspaceId(): int;

    public function workspaceName(): string;

    public function workspacePublicId(): string;
}
