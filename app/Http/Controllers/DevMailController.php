<?php

namespace App\Http\Controllers;

use App\Support\DevMailbox;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DevMailController extends Controller
{
    public function __invoke(Request $request): View
    {
        // Checked again here in case cached routes reach another server.
        abort_unless(DevMailbox::allows($request), 404);

        return view('dev.mail', ['messages' => DevMailbox::messages()]);
    }
}
