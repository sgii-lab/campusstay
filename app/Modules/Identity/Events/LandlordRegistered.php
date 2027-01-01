<?php

namespace App\Modules\Identity\Events;

use App\Models\User;

/**
 * Raised inside the registration transaction, so listeners that fail undo it.
 */
class LandlordRegistered
{
    public function __construct(public readonly User $user) {}
}
