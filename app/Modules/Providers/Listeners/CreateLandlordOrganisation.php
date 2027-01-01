<?php

namespace App\Modules\Providers\Listeners;

use App\Modules\Identity\Actions\GrantRole;
use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Events\LandlordRegistered;
use App\Modules\Providers\Models\Organisation;

class CreateLandlordOrganisation
{
    public function __construct(private GrantRole $grantRole) {}

    public function handle(LandlordRegistered $event): void
    {
        $organisation = Organisation::query()->create([
            'type' => 'individual',
            'name' => $event->user->name,
            'contact_email' => $event->user->email,
        ]);

        ($this->grantRole)($event->user, Role::OrgOwner, $organisation);
    }
}
