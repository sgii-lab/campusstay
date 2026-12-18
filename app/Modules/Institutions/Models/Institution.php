<?php

namespace App\Modules\Institutions\Models;

use App\Modules\Identity\Contracts\Workspace;
use App\Modules\Identity\Enums\WorkspaceType;
use Database\Factories\InstitutionFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $public_id
 * @property string $name
 */
class Institution extends Model implements Workspace
{
    /** @use HasFactory<InstitutionFactory> */
    use HasFactory, HasUlids;

    protected $fillable = ['name'];

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['public_id'];
    }

    public function workspaceType(): WorkspaceType
    {
        return WorkspaceType::Institution;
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

    protected static function newFactory(): InstitutionFactory
    {
        return InstitutionFactory::new();
    }
}
