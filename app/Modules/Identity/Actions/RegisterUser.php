<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;

class RegisterUser
{
    /**
     * Create the account together with its consent records, then send the
     * verification email.
     *
     * @param  array<string, mixed>  $details
     */
    public function __invoke(array $details): User
    {
        $user = DB::transaction(function () use ($details): User {
            $user = User::create($details);

            foreach (config('campusstay.legal') as $document => $version) {
                $user->consents()->create([
                    'document' => $document,
                    'version' => $version,
                    'accepted_at' => now(),
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        return $user;
    }
}
