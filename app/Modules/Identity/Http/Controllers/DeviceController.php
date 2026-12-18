<?php

namespace App\Modules\Identity\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Actions\EndSessions;
use App\Modules\Identity\Support\DeviceName;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function index(Request $request): View
    {
        $devices = DB::table(config('session.table'))
            ->where('user_id', $request->user()->id)
            ->where('last_activity', '>=', now()->subMinutes((int) config('session.lifetime'))->timestamp)
            ->orderByDesc('last_activity')
            ->get()
            ->map(fn (object $session): array => [
                'name' => DeviceName::from($session->user_agent),
                'ip_address' => $session->ip_address,
                'last_active' => Carbon::createFromTimestamp($session->last_activity)->diffForHumans(),
                'is_current' => $session->id === $request->session()->getId(),
            ]);

        return view('settings.devices', ['devices' => $devices]);
    }

    public function destroyOthers(Request $request, EndSessions $endSessions): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        // Also cancels "remember me" on the other devices.
        Auth::logoutOtherDevices($validated['password']);
        $endSessions($request->user(), except: $request->session()->getId());

        return back()->with('status', 'All your other devices have been signed out.');
    }
}
