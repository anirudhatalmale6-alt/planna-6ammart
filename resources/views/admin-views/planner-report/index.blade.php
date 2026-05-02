@extends('layouts.admin.app')

@section('title', 'Planner Operations Reports')

@section('content')
    <div class="content container-fluid">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <h1 class="page-header-title mb-0">
                <span class="page-header-icon"><i class="tio-chart-bar-4"></i></span>
                <span>Planner operations reports</span>
            </h1>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-3">
                        <label>Planner</label>
                        <select name="planner_id" class="form-control">
                            <option value="">All planners</option>
                            @foreach($availablePlanners as $planner)
                                <option value="{{ $planner->id }}" {{ (string) $filters['planner_id'] === (string) $planner->id ? 'selected' : '' }}>{{ $planner->company_name ?: trim($planner->f_name . ' ' . $planner->l_name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Event type</label>
                        <select name="event_type" class="form-control">
                            <option value="">All event types</option>
                            @foreach($eventTypes as $eventType)
                                <option value="{{ $eventType }}" {{ $filters['event_type'] === $eventType ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $eventType)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>From date</label>
                        <input type="date" name="date_from" class="form-control" value="{{ $filters['date_from'] }}">
                    </div>
                    <div class="col-md-2">
                        <label>To date</label>
                        <input type="date" name="date_to" class="form-control" value="{{ $filters['date_to'] }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end justify-content-end gap-2">
                        <button class="btn btn--primary" type="submit">Apply</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-muted small mb-2">Events in view</div><div class="h1 mb-1">{{ $summary['events_total'] }}</div><div class="small text-muted">{{ $summary['hire_requests'] }} hire requests</div></div></div></div>
            <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-muted small mb-2">Task completion</div><div class="h1 mb-1">{{ $summary['task_completion_rate'] }}%</div><div class="small text-muted">{{ $summary['tasks_completed'] }}/{{ $summary['tasks_total'] }} tasks complete</div></div></div></div>
            <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-muted small mb-2">Vendor booking</div><div class="h1 mb-1">{{ $summary['vendor_booking_rate'] }}%</div><div class="small text-muted">{{ $summary['vendors_booked'] }}/{{ $summary['vendors_total'] }} booked or completed</div></div></div></div>
            <div class="col-md-3"><div class="card h-100"><div class="card-body"><div class="text-muted small mb-2">Active delivery</div><div class="h1 mb-1">{{ $summary['tasks_in_progress'] }}</div><div class="small text-muted">Tasks currently in progress</div></div></div></div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header border-0"><h4 class="mb-0">Planner leaderboard</h4></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless table-hover mb-0">
                                <thead class="thead-light"><tr><th>Planner</th><th>Events</th><th>Task rate</th><th>Vendor rate</th></tr></thead>
                                <tbody>
                                    @forelse($plannerLeaderboard as $row)
                                        <tr>
                                            <td><div class="font-weight-semibold">{{ $row['planner']->display_name }}</div><div class="small text-muted">{{ $row['planner']->email }}</div></td>
                                            <td><div>{{ $row['events_count'] }}</div><div class="small text-muted">{{ $row['hire_requests_count'] }} hire requests</div></td>
                                            <td>{{ $row['task_completion_rate'] }}%</td>
                                            <td>{{ $row['vendor_booking_rate'] }}%</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted py-4">No planner data for the selected filters.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header border-0"><h4 class="mb-0">Service category demand</h4></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless table-hover mb-0">
                                <thead class="thead-light"><tr><th>Category</th><th>Tasks</th><th>Assignments</th><th>Booked</th><th>Fill rate</th></tr></thead>
                                <tbody>
                                    @forelse($categoryDemandRows as $row)
                                        <tr>
                                            <td><div class="font-weight-semibold">{{ $row['category']->name }}</div><div class="small text-muted">{{ $row['average_min_price'] > 0 || $row['average_max_price'] > 0 ? 'N' . number_format($row['average_min_price'], 0) . ' - N' . number_format($row['average_max_price'], 0) : 'Awaiting quotes' }}</div></td>
                                            <td>{{ $row['task_count'] }}</td>
                                            <td>{{ $row['assignment_count'] }}</td>
                                            <td>{{ $row['booked_count'] }}</td>
                                            <td>{{ $row['fill_rate'] }}%</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-muted py-4">No category demand data for the selected filters.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header border-0"><h4 class="mb-0">Task completion by event</h4></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless table-hover mb-0">
                                <thead class="thead-light"><tr><th>Event</th><th>Planner</th><th>Tasks</th><th>Rate</th></tr></thead>
                                <tbody>
                                    @forelse($eventProgressRows as $row)
                                        <tr>
                                            <td><div class="font-weight-semibold">{{ $row['event']->title }}</div><div class="small text-muted">{{ $row['event']->client?->name ?: 'Independent event' }}</div></td>
                                            <td>{{ $row['event']->planner?->display_name ?: 'Planner unavailable' }}</td>
                                            <td><div>{{ $row['tasks_completed'] }}/{{ $row['tasks_total'] }}</div><div class="small text-muted">{{ $row['tasks_in_progress'] }} active • {{ $row['tasks_pending'] }} pending</div></td>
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
                <div class="card h-100">
                    <div class="card-header border-0"><h4 class="mb-0">Vendor booking pipeline by event</h4></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless table-hover mb-0">
                                <thead class="thead-light"><tr><th>Event</th><th>Prospect</th><th>Shortlisted</th><th>Booked</th><th>Rate</th></tr></thead>
                                <tbody>
                                    @forelse($vendorProgressRows as $row)
                                        <tr>
                                            <td><div class="font-weight-semibold">{{ $row['event']->title }}</div><div class="small text-muted">{{ $row['event']->planner?->display_name ?: 'Planner unavailable' }}</div></td>
                                            <td>{{ $row['prospect'] }}</td>
                                            <td>{{ $row['shortlisted'] }}</td>
                                            <td>{{ $row['booked'] + $row['completed'] }}</td>
                                            <td>{{ $row['booking_rate'] }}%</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center text-muted py-4">No vendor booking data for the selected filters.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection