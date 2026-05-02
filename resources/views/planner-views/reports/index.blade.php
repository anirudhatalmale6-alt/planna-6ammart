@extends('layouts.planner.app')

@section('title', 'Planner Reports')

@push('css_or_js')
    <style>
        .report-card { border-radius: 18px; border: 1px solid rgba(16, 58, 82, 0.08); }
        .report-kpi { font-size: 2rem; font-weight: 700; color: #103a52; }
        .report-subtle { color: #6c7b88; }
    </style>
@endpush

@section('content')
    <div class="planner-topbar flex-wrap gap-3">
        <div>
            <h1 class="h3 mb-1">Operations reports</h1>
            <p class="text-muted mb-0">Track task completion, vendor booking momentum, and which service categories are carrying the most demand.</p>
        </div>
        <a href="{{ route('planner.events.index') }}" class="btn btn--primary">Open events</a>
    </div>

    <div class="card planner-card mb-4">
        <div class="card-body p-4">
            <form class="row g-3">
                <div class="col-md-4">
                    <label>Event type</label>
                    <select name="event_type" class="form-control">
                        <option value="">All event types</option>
                        @foreach($eventTypes as $eventType)
                            <option value="{{ $eventType }}" {{ $filters['event_type'] === $eventType ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $eventType)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>From date</label>
                    <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] }}">
                </div>
                <div class="col-md-3">
                    <label>To date</label>
                    <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] }}">
                </div>
                <div class="col-md-2 d-flex align-items-end justify-content-end gap-2">
                    <button type="submit" class="btn btn--primary">Apply</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="card planner-card report-card h-100"><div class="card-body p-4"><div class="report-subtle small mb-2">Task completion rate</div><div class="report-kpi">{{ $summary['task_completion_rate'] }}%</div><div class="small text-muted">{{ $summary['tasks_completed'] }} of {{ $summary['tasks_total'] }} tasks completed</div></div></div></div>
        <div class="col-md-3"><div class="card planner-card report-card h-100"><div class="card-body p-4"><div class="report-subtle small mb-2">Vendor booking rate</div><div class="report-kpi">{{ $summary['vendor_booking_rate'] }}%</div><div class="small text-muted">{{ $summary['vendors_booked'] }} of {{ $summary['vendors_total'] }} vendors booked or completed</div></div></div></div>
        <div class="col-md-3"><div class="card planner-card report-card h-100"><div class="card-body p-4"><div class="report-subtle small mb-2">Events in view</div><div class="report-kpi">{{ $summary['events_total'] }}</div><div class="small text-muted">{{ $summary['tasks_in_progress'] }} tasks currently in progress</div></div></div></div>
        <div class="col-md-3"><div class="card planner-card report-card h-100"><div class="card-body p-4"><div class="report-subtle small mb-2">Hire requests</div><div class="report-kpi">{{ $summary['hire_requests'] }}</div><div class="small text-muted">Marketplace leads matching the current filters</div></div></div></div>
        <div class="col-md-3"><div class="card planner-card report-card h-100"><div class="card-body p-4"><div class="report-subtle small mb-2">Tickets sold</div><div class="report-kpi">{{ $summary['tickets_sold'] }}</div><div class="small text-muted">N{{ number_format($summary['ticket_revenue_estimate'], 0) }} estimated revenue</div></div></div></div>
        <div class="col-md-3"><div class="card planner-card report-card h-100"><div class="card-body p-4"><div class="report-subtle small mb-2">Pending attendee profiles</div><div class="report-kpi">{{ $summary['pending_attendee_profiles'] }}</div><div class="small text-muted">Orders still awaiting attendee names</div></div></div></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Task completion by event</h2>
                    <div class="table-responsive">
                        <table class="table table-borderless table-hover mb-0">
                            <thead class="thead-light"><tr><th>Event</th><th>Tasks</th><th>Progress</th><th>Rate</th></tr></thead>
                            <tbody>
                                @forelse($eventProgressRows as $row)
                                    <tr>
                                        <td><div class="font-weight-semibold">{{ $row['event']->title }}</div><div class="small text-muted">{{ $row['event']->client?->name ?: 'Independent event' }}</div></td>
                                        <td><div>{{ $row['tasks_completed'] }}/{{ $row['tasks_total'] }}</div><div class="small text-muted">{{ $row['tasks_in_progress'] }} active • {{ $row['tasks_pending'] }} pending</div></td>
                                        <td><div class="progress" style="height: 8px;"><div class="progress-bar bg-info" style="width: {{ $row['completion_rate'] }}%"></div></div></td>
                                        <td>{{ $row['completion_rate'] }}%</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">No event task data for the selected filters.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Vendor booking progress</h2>
                    <div class="table-responsive">
                        <table class="table table-borderless table-hover mb-0">
                            <thead class="thead-light"><tr><th>Event</th><th>Pipeline</th><th>Booked</th><th>Rate</th></tr></thead>
                            <tbody>
                                @forelse($vendorProgressRows as $row)
                                    <tr>
                                        <td><div class="font-weight-semibold">{{ $row['event']->title }}</div><div class="small text-muted">{{ $row['event']->location ?: 'No location' }}</div></td>
                                        <td><div>{{ $row['assignments_total'] }} vendors</div><div class="small text-muted">{{ $row['prospect'] }} prospect • {{ $row['shortlisted'] }} shortlisted</div></td>
                                        <td><div>{{ $row['booked'] + $row['completed'] }}</div><div class="small text-muted">{{ $row['completed'] }} completed</div></td>
                                        <td>{{ $row['booking_rate'] }}%</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">No vendor booking data for the selected filters.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Ticket sales by event</h2>
                    <div class="table-responsive">
                        <table class="table table-borderless table-hover mb-0">
                            <thead class="thead-light"><tr><th>Event</th><th>Ticketing</th><th>Attendees</th><th>Revenue</th><th>Sell-through</th></tr></thead>
                            <tbody>
                                @forelse($ticketSalesRows as $row)
                                    <tr>
                                        <td><div class="font-weight-semibold">{{ $row['event']->title }}</div><div class="small text-muted">{{ $row['event']->client?->name ?: 'Independent event' }}</div></td>
                                        <td><div>{{ $row['tickets_sold'] }}/{{ $row['ticket_inventory'] }}</div><div class="small text-muted">{{ $row['ticket_types'] }} ticket types</div></td>
                                        <td><div>{{ $row['attendees_registered'] }} registered</div><div class="small text-muted">{{ $row['attendees_pending'] }} pending profile completion</div></td>
                                        <td>N{{ number_format($row['ticket_revenue_estimate'], 0) }}</td>
                                        <td>{{ $row['sell_through_rate'] }}%</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No ticket sales data for the selected filters.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Service category demand</h2>
                    <div class="table-responsive">
                        <table class="table table-borderless table-hover mb-0">
                            <thead class="thead-light"><tr><th>Category</th><th>Tasks</th><th>Assignments</th><th>Booked</th><th>Fill rate</th><th>Average quote</th></tr></thead>
                            <tbody>
                                @forelse($categoryDemandRows as $row)
                                    <tr>
                                        <td><div class="font-weight-semibold">{{ $row['category']->name }}</div><div class="small text-muted">{{ $row['category']->description ?: 'No description' }}</div></td>
                                        <td>{{ $row['task_count'] }}</td>
                                        <td>{{ $row['assignment_count'] }}</td>
                                        <td>{{ $row['booked_count'] }}</td>
                                        <td>{{ $row['fill_rate'] }}%</td>
                                        <td>{{ $row['average_min_price'] > 0 || $row['average_max_price'] > 0 ? 'N' . number_format($row['average_min_price'], 0) . ' - N' . number_format($row['average_max_price'], 0) : 'Awaiting quotes' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">No category demand data for the selected filters.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection