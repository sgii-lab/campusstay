<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Modules\Identity\Actions\RegisterUser;
use App\Modules\Identity\Models\Invitation;
use App\Modules\Identity\Support\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        return view('auth.register', [
            'invitation' => Invitation::findUsable($request->session()->get('invitation_token')),
        ]);
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(RegisterRequest $request, RegisterUser $registerUser): RedirectResponse
    {
        $user = $registerUser(
            $request->safe()->except(['terms', 'privacy', 'role']),
            $request->accountType(),
        );

        Auth::login($user);

        return redirect()->to(Destination::for($request));
    }
}
