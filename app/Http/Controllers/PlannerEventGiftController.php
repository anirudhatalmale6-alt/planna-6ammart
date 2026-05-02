<?php

namespace App\Http\Controllers;

use App\Models\PlannerEvent;
use App\Models\PlannerEventGift;
use App\Models\PlannerEventGiftContribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlannerEventGiftController extends Controller
{
    // Show all gifts for an event (planner dashboard)
    public function index($eventId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        $gifts = $event->gifts()->latest()->get();
        return view('planner-views.events.gifts.index', compact('event', 'gifts'));
    }

    // Show create form
    public function create($eventId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        return view('planner-views.events.gifts.create', compact('event'));
    }

    // Store new gift
    public function store(Request $request, $eventId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        $data = $request->validate([
            'gift_product_id' => 'required|exists:gift_products,id',
            'target_amount' => 'nullable|numeric|min:0',
            'contribution_mode' => 'required|string',
        ]);
        $data['planner_event_id'] = $event->id;
        $data['status'] = 'active';
        PlannerEventGift::create($data);
        return redirect()->route('planner.events.gifts.index', $event->id)->with('success', 'Gift added!');
    }

    // Show edit form
    public function edit($eventId, $giftId)
    {
        $event = PlannerEvent::findOrFail($eventId);
        $gift = PlannerEventGift::findOrFail($giftId);
        return view('planner-views.events.gifts.edit', compact('event', 'gift'));
    }

    // Update gift
    public function update(Request $request, $eventId, $giftId)
    {
        $gift = PlannerEventGift::findOrFail($giftId);
        $data = $request->validate([
            'gift_product_id' => 'required|exists:gift_products,id',
            'target_amount' => 'nullable|numeric|min:0',
            'contribution_mode' => 'required|string',
        ]);
        $gift->update($data);
        return redirect()->route('planner.events.gifts.index', $gift->planner_event_id)->with('success', 'Gift updated!');
    }

    // Delete gift
    public function destroy($eventId, $giftId)
    {
        $gift = PlannerEventGift::findOrFail($giftId);
        $gift->delete();
        return redirect()->route('planner.events.gifts.index', $eventId)->with('success', 'Gift deleted.');
    }

    // Show public gift registry for an event
    public function publicIndex($eventSlug)
    {
        $event = PlannerEvent::where('slug', $eventSlug)->firstOrFail();
        $gifts = $event->gifts()->where('status', 'active')->get();
        return view('events.gifts.public-index', compact('event', 'gifts'));
    }

    // Show contribute form
    public function contribute($eventSlug, $giftId)
    {
        $event = PlannerEvent::where('slug', $eventSlug)->firstOrFail();
        $gift = PlannerEventGift::findOrFail($giftId);
        return view('events.gifts.contribute', compact('event', 'gift'));
    }

    // Store contribution
    public function storeContribution(Request $request, $eventSlug, $giftId)
    {
        $event = PlannerEvent::where('slug', $eventSlug)->firstOrFail();
        $gift = PlannerEventGift::findOrFail($giftId);
        $data = $request->validate([
            'contributor_name' => 'required|string|max:255',
            'contributor_email' => 'nullable|email',
            'amount' => 'required|numeric|min:1',
            'note' => 'nullable|string|max:500',
        ]);
        $data['planner_event_gift_id'] = $gift->id;
        PlannerEventGiftContribution::create($data);
        $gift->increment('pledged_amount', $data['amount']);
        return redirect()->route('events.gifts.public-index', $event->slug)->with('success', 'Thank you for your contribution!');
    }
}
