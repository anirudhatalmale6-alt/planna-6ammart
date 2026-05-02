<?php

namespace App\Http\Controllers\Planner;

use App\Http\Controllers\Controller;
use App\Models\Planner;
use App\Models\PlannerClient;
use App\Models\PlannerEvent;
use App\Models\PlannerHireRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $planner = auth('planner')->user();

        $events = PlannerEvent::with([
            'client',
            'ticketTypes',
            'attendees',
            'approvedMedia',
            'tasks.vendorAssignment.serviceVendor',
            'milestones.tasks',
            'vendorAssignments.serviceVendor',
        ])
            ->where('planner_id', $planner->id)
            ->orderByRaw('case when event_date is null then 1 else 0 end')
            ->orderBy('event_date')
            ->get();

        $tasks = $events->flatMap(fn (PlannerEvent $event) => $event->tasks);
        $vendorAssignments = $events->flatMap(fn (PlannerEvent $event) => $event->vendorAssignments);

        $stats = [
            'active_planners' => Planner::where('status', true)->count(),
            'linked_accounts' => Planner::whereNotNull('user_id')->count(),
            'new_this_month' => Planner::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'my_clients' => PlannerClient::where('planner_id', $planner->id)->count(),
            'my_events' => $events->count(),
            'published_events' => $events->where('status', 'published')->count(),
            'hire_requests' => PlannerHireRequest::where('planner_id', $planner->id)->count(),
            'open_tasks' => $tasks->where('is_completed', false)->count(),
            'booked_vendors' => $vendorAssignments->where('status', 'booked')->count(),
            'events_this_month' => $events->filter(fn (PlannerEvent $event) => $event->event_date && $event->event_date->isSameMonth(now()))->count(),
        ];

        $upcomingDeadlines = $tasks
            ->filter(fn ($task) => !$task->is_completed && $task->due_date)
            ->sortBy('due_date')
            ->take(6)
            ->values();

        $eventBoards = [
            'Needs attention' => $events->filter(function (PlannerEvent $event) {
                $hasOverdueTask = $event->tasks->contains(fn ($task) => !$task->is_completed && $task->due_date && $task->due_date->isPast());

                return $hasOverdueTask || ($event->event_date && $event->event_date->isPast() && $event->progress_percentage < 100);
            })->take(4)->values(),
            'In motion' => $events->filter(fn (PlannerEvent $event) => in_array($event->status, ['draft', 'published', 'active'], true) && $event->progress_percentage < 100)->take(4)->values(),
            'Wrapping up' => $events->filter(function (PlannerEvent $event) {
                return $event->progress_percentage >= 70 || ($event->event_date && $event->event_date->between(now(), now()->copy()->addDays(21)));
            })->take(4)->values(),
        ];

        $budgetSummary = [
            'event_budget_total' => (float) $events->sum('budget_amount'),
            'booked_vendor_estimate' => (float) $vendorAssignments->where('status', 'booked')->sum(function ($assignment) {
                $serviceVendor = $assignment->serviceVendor;
                if ($serviceVendor && $serviceVendor->min_price !== null && $serviceVendor->max_price !== null) {
                    return ((float) $serviceVendor->min_price + (float) $serviceVendor->max_price) / 2;
                }

                $task = $assignment->task;
                if ($task && $task->min_price !== null && $task->max_price !== null) {
                    return ((float) $task->min_price + (float) $task->max_price) / 2;
                }

                return 0;
            }),
            'due_this_week' => $tasks->filter(fn ($task) => !$task->is_completed && $task->due_date && $task->due_date->between(now()->startOfDay(), now()->copy()->addDays(7)->endOfDay()))->count(),
            'completion_rate' => $tasks->isEmpty() ? 0 : (int) round($tasks->avg('completion_percentage')),
        ];

        $ticketSalesSummary = [
            'tickets_sold' => (int) $events->sum(fn (PlannerEvent $event) => $event->ticketTypes->sum('sold')),
            'ticket_inventory' => (int) $events->sum(fn (PlannerEvent $event) => $event->ticketTypes->sum('quantity')),
            'ticket_revenue_estimate' => (float) $events->sum(fn (PlannerEvent $event) => $event->ticketTypes->sum(fn ($ticketType) => (float) $ticketType->price * (int) $ticketType->sold)),
            'pending_attendee_profiles' => (int) $events->sum(fn (PlannerEvent $event) => $event->attendees->where('profile_completed', false)->count()),
            'shared_uploads' => (int) $events->sum(fn (PlannerEvent $event) => $event->approvedMedia->count()),
        ];

        $eventPerformanceSummary = $events
            ->map(function (PlannerEvent $event) {
                $ticketsSold = (int) $event->ticketTypes->sum('sold');
                $ticketInventory = (int) $event->ticketTypes->sum('quantity');
                $reservationsCount = (int) $event->attendees->count();
                $guestCapacity = (int) ($event->guest_capacity ?? 0);

                return [
                    'event' => $event,
                    'title' => $event->title ?: 'Untitled event',
                    'client_name' => $event->client?->name ?: 'Independent event',
                    'status_label' => ucfirst(str_replace('_', ' ', $event->status ?: 'draft')),
                    'date_label' => $event->event_date ? $event->event_date->format('d M Y') : 'No date yet',
                    'views_count' => (int) ($event->getAttribute('views_count') ?? 0),
                    'tickets_sold' => $ticketsSold,
                    'ticket_inventory' => $ticketInventory,
                    'reservations_count' => $reservationsCount,
                    'guest_capacity' => $guestCapacity,
                    'gallery_uploads' => (int) $event->approvedMedia->count(),
                    'revenue_estimate' => (float) $event->ticketTypes->sum(fn ($ticketType) => (float) $ticketType->price * (int) $ticketType->sold),
                    'fill_rate' => $guestCapacity > 0 ? min(100, (int) round(($reservationsCount / max(1, $guestCapacity)) * 100)) : null,
                ];
            })
            ->sortByDesc(fn (array $summary) => ($summary['tickets_sold'] * 3) + ($summary['reservations_count'] * 2) + $summary['views_count'])
            ->take(6)
            ->values();

        $hasEventViewTracking = $eventPerformanceSummary->sum('views_count') > 0;

        $recentHireRequests = PlannerHireRequest::where('planner_id', $planner->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('planner-views.dashboard', compact('planner', 'stats', 'recentHireRequests', 'upcomingDeadlines', 'eventBoards', 'budgetSummary', 'ticketSalesSummary', 'eventPerformanceSummary', 'hasEventViewTracking', 'events'));
    }
}