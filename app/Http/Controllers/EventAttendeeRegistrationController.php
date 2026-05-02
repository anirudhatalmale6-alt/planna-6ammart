<?php

namespace App\Http\Controllers;

use App\Models\PlannerEvent;
use App\Models\PlannerEventAttendee;
use Illuminate\Http\Request;

class EventAttendeeRegistrationController extends Controller
{
    // Show registration form for a public event
    public function create($eventSlug)
    {
        $event = PlannerEvent::where('slug', $eventSlug)->firstOrFail();
        return view('events.attendees.register', compact('event'));
    }

    // Store attendee registration
    public function store(Request $request, $eventSlug)
    {
        $event = PlannerEvent::where('slug', $eventSlug)->firstOrFail();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:32',
        ]);
        $data['planner_event_id'] = $event->id;
        $data['status'] = 'registered';
        PlannerEventAttendee::create($data);
        return redirect()->route('events.public.show', $event->slug)->with('success', 'Registration successful!');
    }
}
