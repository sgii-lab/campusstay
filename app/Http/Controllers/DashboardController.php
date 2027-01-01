<?php

namespace App\Http\Controllers;

use App\Modules\Identity\Support\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Send each signed-in user to the dashboard for their role.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        return redirect()->to(Destination::for($request));
    }
}
