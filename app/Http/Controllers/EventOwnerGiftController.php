<?php

namespace App\Http\Controllers;

use App\Models\PlannerEvent;
use App\Models\PlannerEventGift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventOwnerGiftController extends Controller
{
    // Show all gifts for a private event (event owner dashboard)
    public function index($eventId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        // Only allow if current user is the event owner
        if ($event->client_id !== Auth::id()) {
            abort(403);
        }
        $gifts = $event->gifts()->latest()->get();
        return view('event-owner.gifts.index', compact('event', 'gifts'));
    }

    // Show create form
    public function create($eventId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        if ($event->client_id !== Auth::id()) {
            abort(403);
        }
        return view('event-owner.gifts.create', compact('event'));
    }

    // Store new gift
    public function store(Request $request, $eventId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        if ($event->client_id !== Auth::id()) {
            abort(403);
        }
        $data = $request->validate([
            'gift_product_id' => 'required|exists:gift_products,id',
            'target_amount' => 'nullable|numeric|min:0',
            'contribution_mode' => 'required|string',
        ]);
        $data['planner_event_id'] = $event->id;
        $data['status'] = 'active';
        PlannerEventGift::create($data);
        return redirect()->route('event-owner.gifts.index', $event->id)->with('success', 'Gift added!');
    }

    // Show edit form
    public function edit($eventId, $giftId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        $gift = PlannerEventGift::findOrFail($giftId);
        if ($event->client_id !== Auth::id() || $gift->planner_event_id !== $event->id) {
            abort(403);
        }
        return view('event-owner.gifts.edit', compact('event', 'gift'));
    }

    // Update gift
    public function update(Request $request, $eventId, $giftId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        $gift = PlannerEventGift::findOrFail($giftId);
        if ($event->client_id !== Auth::id() || $gift->planner_event_id !== $event->id) {
            abort(403);
        }
        $data = $request->validate([
            'gift_product_id' => 'required|exists:gift_products,id',
            'target_amount' => 'nullable|numeric|min:0',
            'contribution_mode' => 'required|string',
        ]);
        $gift->update($data);
        return redirect()->route('event-owner.gifts.index', $event->id)->with('success', 'Gift updated!');
    }

    // Delete gift
    public function destroy($eventId, $giftId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        $gift = PlannerEventGift::findOrFail($giftId);
        if ($event->client_id !== Auth::id() || $gift->planner_event_id !== $event->id) {
            abort(403);
        }
        $gift->delete();
        return redirect()->route('event-owner.gifts.index', $event->id)->with('success', 'Gift deleted.');
    }
}
