<?php

namespace App\Http\Controllers;

use App\Models\PlannerEvent;
use Illuminate\Contracts\View\View;

class PrivateEventController extends Controller
{
    public function show(string $token): View
    {
        $event = PlannerEvent::query()
            ->with([
                'planner',
                'client',
                'owners',
                'packages.ticketTypes',
                'ticketTypes.attendees',
                'attendees.ticketType',
                'vendorAssignments.serviceVendor',
            ])
            ->privateAccessible()
            ->where('access_token', $token)
            ->firstOrFail();

        return view('events.private', compact('event'));
    }
}