<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class EndSessions
{
    /**
     * End the user's sessions, keeping one if its ID is given.
     */
    public function __invoke(User $user, ?string $except = null): void
    {
        DB::table(config('session.table'))
            ->where('user_id', $user->id)
            ->when($except, fn ($query) => $query->where('id', '!=', $except))
            ->delete();
    }
}
