<?php

namespace App\Modules\Identity\Support;

use App\Modules\Identity\Models\Invitation;
use Illuminate\Http\Request;

class Destination
{
    /**
     * Where to send someone after signing in, registering or verifying: back
     * to the invitation they came from, or else to their dashboard.
     */
    public static function for(Request $request): string
    {
        $token = $request->session()->get('invitation_token');

        if ($token !== null && Invitation::findUsable($token) !== null) {
            return route('invitations.show', $token);
        }

        $request->session()->forget('invitation_token');

        return route($request->user()->dashboardRoute());
    }
}
