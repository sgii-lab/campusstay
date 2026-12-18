<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Actions\AcceptInvitation;
use App\Modules\Identity\Models\Invitation;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InvitationController extends Controller
{
    public function show(Request $request, string $token): Response
    {
        $invitation = Invitation::findUsable($token);

        if ($invitation !== null) {
            $request->session()->put('invitation_token', $token);
        }

        return response()
            ->view('invitations.show', [
                'token' => $token,
                'invitation' => $invitation,
                'workspace' => $invitation?->workspace(),
            ], $invitation === null ? 410 : 200)
            // The address contains the secret link.
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function accept(Request $request, string $token, AcceptInvitation $acceptInvitation): RedirectResponse
    {
        try {
            $acceptInvitation($token, $request->user());
        } catch (DomainException $exception) {
            return back()->withErrors(['invitation' => $exception->getMessage()]);
        }

        $request->session()->forget('invitation_token');

        return redirect()->route('workspaces.index')->with('status', 'Invitation accepted.');
    }
}
