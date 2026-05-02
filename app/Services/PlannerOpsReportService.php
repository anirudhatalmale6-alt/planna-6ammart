<?php

namespace App\Services;

use App\Models\EventServiceCategory;
use App\Models\Planner;
use App\Models\PlannerEvent;
use App\Models\PlannerEventTask;
use App\Models\PlannerEventVendorAssignment;
use App\Models\PlannerHireRequest;
use App\Models\PlannerEventAttendee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class PlannerOpsReportService
{
    public function plannerReport(Planner $planner, array $filters = []): array
    {
        return $this->buildReportData($filters + ['planner_id' => $planner->id], false);
    }

    public function adminReport(array $filters = []): array
    {
        return $this->buildReportData($filters, true);
    }

    private function buildReportData(array $filters, bool $includePlannerLeaderboard): array
    {
        $filters = $this->normalizeFilters($filters);
        $eventFilter = $this->eventFilter($filters);

        $eventQuery = PlannerEvent::query();
        $eventFilter($eventQuery);

        $taskQuery = PlannerEventTask::query()->whereHas('event', $eventFilter);
        $assignmentQuery = PlannerEventVendorAssignment::query()->whereHas('event', $eventFilter);
        $hireRequestQuery = PlannerHireRequest::query()
            ->when($filters['planner_id'], fn (Builder $query, int $plannerId) => $query->where('planner_id', $plannerId))
            ->when($filters['event_type'], fn (Builder $query, string $eventType) => $query->where('event_type', $eventType))
            ->when($filters['date_from'], fn (Builder $query, string $dateFrom) => $query->whereDate('event_date', '>=', $dateFrom))
            ->when($filters['date_to'], fn (Builder $query, string $dateTo) => $query->whereDate('event_date', '<=', $dateTo));

        $summary = $this->buildSummary($eventQuery, $taskQuery, $assignmentQuery, $hireRequestQuery);

        return [
            'filters' => $filters,
            'summary' => $summary,
            'eventTypes' => PlannerEvent::query()->whereNotNull('event_type')->distinct()->orderBy('event_type')->pluck('event_type'),
            'eventProgressRows' => $this->eventProgressRows($eventFilter),
            'vendorProgressRows' => $this->vendorProgressRows($eventFilter),
            'ticketSalesRows' => $this->ticketSalesRows($eventFilter),
            'categoryDemandRows' => $this->categoryDemandRows($eventFilter),
            'plannerLeaderboard' => $includePlannerLeaderboard ? $this->plannerLeaderboard($filters) : collect(),
            'availablePlanners' => $includePlannerLeaderboard ? Planner::query()->orderBy('company_name')->orderBy('f_name')->get(['id', 'f_name', 'l_name', 'company_name']) : collect(),
        ];
    }

    private function normalizeFilters(array $filters): array
    {
        return [
            'planner_id' => !empty($filters['planner_id']) ? (int) $filters['planner_id'] : null,
            'event_type' => !empty($filters['event_type']) ? (string) $filters['event_type'] : null,
            'date_from' => !empty($filters['date_from']) ? (string) $filters['date_from'] : null,
            'date_to' => !empty($filters['date_to']) ? (string) $filters['date_to'] : null,
        ];
    }

    private function eventFilter(array $filters): \Closure
    {
        return function (Builder $query) use ($filters) {
            $query
                ->when($filters['planner_id'], fn (Builder $builder, int $plannerId) => $builder->where('planner_id', $plannerId))
                ->when($filters['event_type'], fn (Builder $builder, string $eventType) => $builder->where('event_type', $eventType))
                ->when($filters['date_from'], fn (Builder $builder, string $dateFrom) => $builder->whereDate('event_date', '>=', $dateFrom))
                ->when($filters['date_to'], fn (Builder $builder, string $dateTo) => $builder->whereDate('event_date', '<=', $dateTo));
        };
    }

    private function buildSummary(Builder $eventQuery, Builder $taskQuery, Builder $assignmentQuery, Builder $hireRequestQuery): array
    {
        $eventsTotal = (clone $eventQuery)->count();
        $tasksTotal = (clone $taskQuery)->count();
        $tasksCompleted = (clone $taskQuery)
            ->where(function (Builder $query) {
                $query->where('status', 'completed')
                    ->orWhere('is_completed', true)
                    ->orWhere('completion_percentage', '>=', 100);
            })
            ->count();
        $tasksInProgress = (clone $taskQuery)->where('status', 'in-progress')->count();
        $vendorsTotal = (clone $assignmentQuery)->count();
        $vendorsBooked = (clone $assignmentQuery)->whereIn('status', ['booked', 'completed'])->count();
        $vendorsCompleted = (clone $assignmentQuery)->where('status', 'completed')->count();
        $hireRequests = (clone $hireRequestQuery)->count();

        $ticketEvents = (clone $eventQuery)->with('ticketTypes')->get();
        $ticketsSold = (int) $ticketEvents->sum(fn (PlannerEvent $event) => $event->ticketTypes->sum('sold'));
        $ticketRevenueEstimate = (float) $ticketEvents->sum(fn (PlannerEvent $event) => $event->ticketTypes->sum(fn ($ticket) => (float) $ticket->price * (int) $ticket->sold));
        $eventIds = (clone $eventQuery)->pluck('id');
        $pendingAttendeeProfiles = PlannerEventAttendee::query()
            ->whereHas('event', function (Builder $query) use ($eventIds) {
                $query->whereIn('id', $eventIds);
            })
            ->where('profile_completed', false)
            ->count();

        return [
            'events_total' => $eventsTotal,
            'tasks_total' => $tasksTotal,
            'tasks_completed' => $tasksCompleted,
            'tasks_in_progress' => $tasksInProgress,
            'task_completion_rate' => $this->percentage($tasksCompleted, $tasksTotal),
            'vendors_total' => $vendorsTotal,
            'vendors_booked' => $vendorsBooked,
            'vendors_completed' => $vendorsCompleted,
            'vendor_booking_rate' => $this->percentage($vendorsBooked, $vendorsTotal),
            'tickets_sold' => $ticketsSold,
            'ticket_revenue_estimate' => $ticketRevenueEstimate,
            'pending_attendee_profiles' => $pendingAttendeeProfiles,
            'hire_requests' => $hireRequests,
        ];
    }

    private function eventProgressRows(\Closure $eventFilter): Collection
    {
        $events = PlannerEvent::query()
            ->with(['planner', 'client'])
            ->withCount([
                'tasks as tasks_total',
                'tasks as tasks_completed_count' => function (Builder $query) {
                    $query->where(function (Builder $builder) {
                        $builder->where('status', 'completed')
                            ->orWhere('is_completed', true)
                            ->orWhere('completion_percentage', '>=', 100);
                    });
                },
                'tasks as tasks_in_progress_count' => fn (Builder $query) => $query->where('status', 'in-progress'),
            ]);

        $eventFilter($events);

        return $events->latest()->limit(10)->get()->map(function (PlannerEvent $event) {
            $pending = max(0, (int) $event->tasks_total - (int) $event->tasks_completed_count - (int) $event->tasks_in_progress_count);

            return [
                'event' => $event,
                'tasks_total' => (int) $event->tasks_total,
                'tasks_completed' => (int) $event->tasks_completed_count,
                'tasks_in_progress' => (int) $event->tasks_in_progress_count,
                'tasks_pending' => $pending,
                'completion_rate' => $this->percentage((int) $event->tasks_completed_count, (int) $event->tasks_total),
            ];
        });
    }

    private function vendorProgressRows(\Closure $eventFilter): Collection
    {
        $events = PlannerEvent::query()
            ->with(['planner', 'client'])
            ->withCount([
                'vendorAssignments as assignments_total',
                'vendorAssignments as assignments_prospect_count' => fn (Builder $query) => $query->where('status', 'prospect'),
                'vendorAssignments as assignments_shortlisted_count' => fn (Builder $query) => $query->where('status', 'shortlisted'),
                'vendorAssignments as assignments_booked_count' => fn (Builder $query) => $query->where('status', 'booked'),
                'vendorAssignments as assignments_completed_count' => fn (Builder $query) => $query->where('status', 'completed'),
            ]);

        $eventFilter($events);

        return $events->latest()->limit(10)->get()->map(function (PlannerEvent $event) {
            $bookedOrCompleted = (int) $event->assignments_booked_count + (int) $event->assignments_completed_count;

            return [
                'event' => $event,
                'assignments_total' => (int) $event->assignments_total,
                'prospect' => (int) $event->assignments_prospect_count,
                'shortlisted' => (int) $event->assignments_shortlisted_count,
                'booked' => (int) $event->assignments_booked_count,
                'completed' => (int) $event->assignments_completed_count,
                'booking_rate' => $this->percentage($bookedOrCompleted, (int) $event->assignments_total),
            ];
        });
    }

    private function ticketSalesRows(\Closure $eventFilter): Collection
    {
        $events = PlannerEvent::query()
            ->with(['client', 'ticketTypes', 'attendees'])
            ->whereHas('ticketTypes');

        $eventFilter($events);

        return $events->latest()->limit(10)->get()->map(function (PlannerEvent $event) {
            $ticketsSold = (int) $event->ticketTypes->sum('sold');
            $ticketInventory = (int) $event->ticketTypes->sum('quantity');
            $ticketRevenueEstimate = (float) $event->ticketTypes->sum(fn ($ticket) => (float) $ticket->price * (int) $ticket->sold);

            return [
                'event' => $event,
                'ticket_types' => $event->ticketTypes->count(),
                'tickets_sold' => $ticketsSold,
                'ticket_inventory' => $ticketInventory,
                'ticket_revenue_estimate' => $ticketRevenueEstimate,
                'attendees_registered' => $event->attendees->where('profile_completed', true)->count(),
                'attendees_pending' => $event->attendees->where('profile_completed', false)->count(),
                'sell_through_rate' => $this->percentage($ticketsSold, $ticketInventory),
            ];
        });
    }

    private function categoryDemandRows(\Closure $eventFilter): Collection
    {
        return EventServiceCategory::query()
            ->where('is_active', true)
            ->withCount([
                'tasks as task_count' => fn (Builder $query) => $query->whereHas('event', $eventFilter),
                'assignments as assignment_count' => fn (Builder $query) => $query->whereHas('event', $eventFilter),
                'assignments as booked_count' => fn (Builder $query) => $query->whereHas('event', $eventFilter)->whereIn('status', ['booked', 'completed']),
            ])
            ->orderByDesc('task_count')
            ->orderByDesc('assignment_count')
            ->get()
            ->map(function (EventServiceCategory $category) use ($eventFilter) {
                $taskScope = $category->tasks()->whereHas('event', $eventFilter);

                return [
                    'category' => $category,
                    'task_count' => (int) $category->task_count,
                    'assignment_count' => (int) $category->assignment_count,
                    'booked_count' => (int) $category->booked_count,
                    'fill_rate' => $this->percentage((int) $category->booked_count, max(1, (int) $category->task_count)),
                    'average_min_price' => (float) ($taskScope->avg('min_price') ?? 0),
                    'average_max_price' => (float) ($taskScope->avg('max_price') ?? 0),
                ];
            });
    }

    private function plannerLeaderboard(array $filters): Collection
    {
        $eventFilters = $filters;
        unset($eventFilters['planner_id']);
        $eventFilter = $this->eventFilter($eventFilters);

        $planners = Planner::query()
            ->when($filters['planner_id'], fn (Builder $query, int $plannerId) => $query->where('id', $plannerId))
            ->whereHas('events', $eventFilter)
            ->withCount([
                'events as events_count' => $eventFilter,
                'hireRequests as hire_requests_count' => function (Builder $query) use ($filters) {
                    $query
                        ->when($filters['event_type'], fn (Builder $builder, string $eventType) => $builder->where('event_type', $eventType))
                        ->when($filters['date_from'], fn (Builder $builder, string $dateFrom) => $builder->whereDate('event_date', '>=', $dateFrom))
                        ->when($filters['date_to'], fn (Builder $builder, string $dateTo) => $builder->whereDate('event_date', '<=', $dateTo));
                },
            ])
            ->orderByDesc('events_count')
            ->limit(8)
            ->get();

        return $planners->map(function (Planner $planner) use ($eventFilters) {
            $filters = $eventFilters + ['planner_id' => $planner->id];
            $eventFilter = $this->eventFilter($filters);
            $taskTotal = PlannerEventTask::query()->whereHas('event', $eventFilter)->count();
            $taskCompleted = PlannerEventTask::query()
                ->whereHas('event', $eventFilter)
                ->where(function (Builder $query) {
                    $query->where('status', 'completed')
                        ->orWhere('is_completed', true)
                        ->orWhere('completion_percentage', '>=', 100);
                })
                ->count();
            $assignmentsTotal = PlannerEventVendorAssignment::query()->whereHas('event', $eventFilter)->count();
            $assignmentsBooked = PlannerEventVendorAssignment::query()
                ->whereHas('event', $eventFilter)
                ->whereIn('status', ['booked', 'completed'])
                ->count();

            return [
                'planner' => $planner,
                'events_count' => (int) $planner->events_count,
                'hire_requests_count' => (int) $planner->hire_requests_count,
                'task_completion_rate' => $this->percentage($taskCompleted, $taskTotal),
                'vendor_booking_rate' => $this->percentage($assignmentsBooked, $assignmentsTotal),
            ];
        });
    }

    private function percentage(int $part, int $total): int
    {
        if ($total <= 0) {
            return 0;
        }

        return (int) round(($part / $total) * 100);
    }
}