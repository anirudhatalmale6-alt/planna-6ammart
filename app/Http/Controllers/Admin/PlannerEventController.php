<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventTicket;
use App\Models\Planner;
use App\Models\PlannerEvent;
use App\Services\PlannerMonetizationService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlannerEventController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $planners = Planner::query()->orderBy('company_name')->orderBy('f_name')->get(['id', 'company_name', 'f_name', 'l_name']);

        $events = PlannerEvent::query()
            ->with(['planner', 'client'])
            ->withCount(['ticketTypes', 'attendees', 'vendorAssignments'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('planner_id'), fn ($query) => $query->where('planner_id', (int) $request->planner_id))
            ->when($request->filled('approval_status'), fn ($query) => $query->where('approval_status', $request->approval_status))
            ->when($request->filled('featured') && in_array($request->featured, ['yes', 'no'], true), fn ($query) => $query->where('is_featured', $request->featured === 'yes'))
            ->latest('event_date')
            ->latest('id')
            ->paginate(config('default_pagination'));

        return view('admin-views.planner-event.list', compact('events', 'planners'));
    }

    public function show(PlannerEvent $plannerEvent)
    {
        $plannerEvent->load([
            'planner.currentSubscription.plan',
            'client',
            'owners',
            'ticketTypes.attendees',
            'vendorAssignments.serviceVendor.category',
            'monetizationTransactions',
        ]);

        return view('admin-views.planner-event.view', [
            'event' => $plannerEvent,
        ]);
    }

    public function review(Request $request, PlannerEvent $plannerEvent, PlannerMonetizationService $monetizationService): RedirectResponse
    {
        $validated = $request->validate([
            'approval_status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'approval_notes' => ['nullable', 'string', 'max:4000'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = [
            'approval_status' => $validated['approval_status'],
            'approval_notes' => $validated['approval_notes'] ?? null,
            'reviewed_by_admin_id' => auth('admin')->id(),
            'reviewed_at' => now(),
        ];

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $path = $file->store('uploads/event-covers', 'public');
            $data['cover_image_url'] = 'storage/' . $path;
        }

        $plannerEvent->update($data);

        if ($validated['approval_status'] === 'approved') {
            $monetizationService->recordEventListingFee($plannerEvent->fresh());
        }

        Toastr::success('Event review updated successfully');

        return back();
    }

    public function feature(PlannerEvent $plannerEvent, int $status): RedirectResponse
    {
        $plannerEvent->update([
            'is_featured' => (bool) $status,
            'featured_by_admin_id' => $status ? auth('admin')->id() : null,
            'featured_at' => $status ? now() : null,
        ]);

        Toastr::success('Featured event status updated');

        return back();
    }

    public function updateTicket(Request $request, PlannerEvent $plannerEvent, EventTicket $ticket): RedirectResponse
    {
        abort_unless((int) $ticket->event_id === (int) $plannerEvent->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'sale_start' => ['nullable', 'date'],
            'sale_end' => ['nullable', 'date', 'after_or_equal:sale_start'],
            'status' => ['required', Rule::in(['draft', 'live', 'sold_out'])],
        ]);

        if ((int) $validated['quantity'] < (int) $ticket->sold) {
            return back()->withErrors(['quantity' => 'Ticket quantity cannot be lower than the tickets already sold.'])->withInput();
        }

        $ticket->update($validated);

        Toastr::success('Ticket updated successfully');

        return back();
    }
}