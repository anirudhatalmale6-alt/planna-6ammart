<?php

namespace App\Http\Controllers;

use App\Models\PlannerEvent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicEventController extends Controller
{
    public function index(Request $request): View
    {
        $events = PlannerEvent::query()
            ->publiclyListed()
            ->applyPublicFilters($request->only(['location', 'date', 'event_type']))
            ->with(['planner', 'client'])
            ->orderByRaw('event_date is null')
            ->orderBy('event_date')
            ->paginate(12);

        $events->appends($request->query());

        $filterOptions = [
            'locations' => PlannerEvent::query()
                ->publiclyListed()
                ->whereNotNull('location')
                ->where('location', '!=', '')
                ->orderBy('location')
                ->distinct()
                ->pluck('location'),
            'event_types' => PlannerEvent::query()
                ->publiclyListed()
                ->orderBy('event_type')
                ->distinct()
                ->pluck('event_type'),
        ];

        return view('events.public-index', compact('events', 'filterOptions'));
    }

    public function show(string $slug): View
    {
        $event = PlannerEvent::query()
            ->publiclyListed()
            ->where('slug', $slug)
            ->firstOrFail();

        $event->load([
            'planner',
            'client',
            'packages.ticketTypes',
            'ticketTypes.attendees',
            'attendees.ticketType',
            'vendorAssignments.serviceVendor',
        ]);

        return view('events.public-show', compact('event'));
    }

    public function legacyShow(PlannerEvent $event): RedirectResponse
    {
        abort_unless($event->event_type !== 'private' && in_array($event->status, ['published', 'active'], true), 404);

        return redirect()->route('events.public.show', ['slug' => $event->slug], 301);
    }
}