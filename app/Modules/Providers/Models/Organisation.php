<?php

namespace App\Modules\Providers\Models;

use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\WorkspaceType;
use Database\Factories\OrganisationFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $public_id
 * @property string $name
 */
class Organisation extends Model implements Workspace
{
    /** @use HasFactory<OrganisationFactory> */
    use HasFactory, HasUlids;

    protected $fillable = ['type', 'name', 'contact_email'];

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['public_id'];
    }

    public function workspaceType(): WorkspaceType
    {
        return WorkspaceType::Organisation;
    }

    public function workspaceId(): int
    {
        return $this->id;
    }

    public function workspaceName(): string
    {
        return $this->name;
    }

    public function workspacePublicId(): string
    {
        return $this->public_id;
    }

    protected static function newFactory(): OrganisationFactory
    {
        return OrganisationFactory::new();
    }
}
