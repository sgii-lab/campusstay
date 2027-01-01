<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Enums\AccountType;
use App\Modules\Identity\Events\LandlordRegistered;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;

class RegisterUser
{
    /**
     * Create the account with its consent records and what its type needs,
     * then send the verification email.
     *
     * @param  array<string, mixed>  $details
     */
    public function __invoke(array $details, AccountType $type): User
    {
        $user = DB::transaction(function () use ($details, $type): User {
            $user = User::create($details);

            foreach (config('campusstay.legal') as $document => $version) {
                $user->consents()->create([
                    'document' => $document,
                    'version' => $version,
                    'accepted_at' => now(),
                ]);
            }

            match ($type) {
                AccountType::Student => $user->studentProfile()->create(),
                AccountType::Landlord => event(new LandlordRegistered($user)),
                AccountType::Staff => null,
            };

            return $user;
        });

        event(new Registered($user));

        return $user;
    }
}
