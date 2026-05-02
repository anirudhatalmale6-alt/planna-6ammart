<?php

namespace App\Http\Controllers;

use App\Models\PlannerEvent;
use App\Models\PlannerEventOwner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PrivateEventCreationController extends Controller
{
    public function form(): View
    {
        return view('create-private-event.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'event_type' => 'required|in:private,public',
            'event_name' => 'required|string|max:255',
            'host_name' => 'required|string|max:255',
            'host_email' => 'required|email|max:255',
            'host_phone' => 'nullable|string|max:30',
            'event_date' => 'nullable|date|after_or_equal:today',
            'location' => 'nullable|string|max:255',
            'expected_guests' => 'nullable|integer|min:1|max:50000',
            'budget_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
            'event_description' => 'nullable|string|max:5000',
            'public_event_category' => 'required_if:event_type,public|nullable|string|max:100',
            'ticket_price' => 'nullable|numeric|min:0',
            'ticket_sales_enabled' => 'nullable|boolean',
        ]);

        $ownerToken = Str::random(32);
        $isPublic = $validated['event_type'] === 'public';

        $event = PlannerEvent::create([
            'title' => $validated['event_name'],
            'event_type' => $validated['event_type'],
            'event_date' => $validated['event_date'] ?? null,
            'location' => $validated['location'] ?? null,
            'guest_capacity' => $validated['expected_guests'] ?? null,
            'budget_amount' => $validated['budget_amount'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'event_description' => $validated['event_description'] ?? null,
            'public_event_category' => $isPublic ? ($validated['public_event_category'] ?? null) : null,
            'ticket_price' => $isPublic && ! empty($validated['ticket_sales_enabled']) ? ($validated['ticket_price'] ?? null) : null,
            'ticket_sales_enabled' => $isPublic && ! empty($validated['ticket_sales_enabled']),
            'status' => $isPublic ? 'draft' : 'draft',
            'approval_status' => $isPublic ? 'pending' : 'approved',
        ]);

        $owner = PlannerEventOwner::create([
            'planner_event_id' => $event->id,
            'name' => $validated['host_name'],
            'email' => $validated['host_email'],
            'phone' => $validated['host_phone'] ?? null,
            'access_token' => $ownerToken,
            'owner_role' => 'client',
            'status' => 'active',
        ]);

        return redirect()->route('create-private-event.success')
            ->with([
                'event_token' => $event->access_token,
                'owner_token' => $ownerToken,
                'event_name' => $event->title,
                'event_type' => $event->event_type,
            ]);
    }

    public function success(): View
    {
        return view('create-private-event.success');
    }
}
