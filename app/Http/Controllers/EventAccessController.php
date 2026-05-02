<?php

namespace App\Http\Controllers;

use App\Models\PlannerEventOwner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EventAccessController extends Controller
{
    public function form(): View
    {
        return view('event-access.form');
    }

    public function access(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'access_token' => 'required|string|min:3',
        ]);

        $token = $validated['access_token'];

        // Try to find an event owner by access token
        $owner = PlannerEventOwner::where('access_token', $token)->first();

        if ($owner) {
            return redirect()->route('event-owner.access', ['token' => $token]);
        }

        // Try to find a private event by access token
        $event = \App\Models\PlannerEvent::where('access_token', $token)->first();

        if ($event) {
            return redirect()->route('events.private.show', ['token' => $token]);
        }

        return back()->with('error', 'Invalid access token. Please check and try again.');
    }
}
