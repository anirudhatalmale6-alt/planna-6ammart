@extends('layouts.planner.app')

@section('title', translate('messages.dashboard'))

@push('css_or_js')
    <style>
        .planner-surface { background: radial-gradient(circle at top left, rgba(209, 95, 47, 0.10), transparent 22%), linear-gradient(180deg, #f7efe7 0%, #eef4f5 48%, #f6fafb 100%); margin: -1.5rem -1.5rem 0; padding: 1.5rem; }
        .planner-hero {
            background: radial-gradient(circle at top left, rgba(255, 255, 255, 0.12), transparent 36%), linear-gradient(145deg, #17313c, #204c61 62%, #2f6f76);
            color: #fff;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 28px;
            box-shadow: 0 26px 60px rgba(22, 49, 61, 0.16);
        }
        .planner-hero__eyebrow { text-transform: uppercase; letter-spacing: .14em; font-size: 12px; opacity: .72; }
        .planner-stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; }
        .planner-stat-card { padding: 20px; border-radius: 22px; background: rgba(255,255,255,0.9); box-shadow: 0 18px 36px rgba(22, 49, 61, 0.08); border: 1px solid rgba(22,49,61,0.08); }
        .planner-stat-card__value { font-size: 28px; font-weight: 700; color: #16313d; }
        .planner-board { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .planner-board__column { background: rgba(255,255,255,0.74); border: 1px solid rgba(22,49,61,0.08); border-radius: 24px; padding: 18px; min-height: 240px; backdrop-filter: blur(10px); }
        .planner-board__event { background: #fff; border-radius: 18px; padding: 18px; box-shadow: 0 12px 26px rgba(22, 49, 61, 0.08); margin-bottom: 14px; border: 1px solid rgba(22,49,61,0.06); }
        .planner-deadline-item { display: flex; justify-content: space-between; gap: 12px; padding: 14px 0; border-bottom: 1px solid rgba(16, 58, 82, 0.08); }
        .planner-deadline-item:last-child { border-bottom: 0; padding-bottom: 0; }
        .planner-chip { display: inline-flex; align-items: center; border-radius: 999px; padding: 6px 12px; font-size: 12px; font-weight: 600; background: rgba(255,255,255,0.12); color: #fff; }
        .planner-budget-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; }
        .planner-event-insights { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        .planner-event-insight { border-radius: 22px; padding: 20px; background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(246,250,251,0.92)); border: 1px solid rgba(22,49,61,0.08); box-shadow: 0 16px 32px rgba(22,49,61,0.08); }
        .planner-event-insight__meta { display: flex; justify-content: space-between; gap: 12px; align-items: flex-start; }
        .planner-event-insight__metrics { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 16px; }
        .planner-event-insight__metric { padding: 12px 14px; border-radius: 16px; background: rgba(23,49,60,0.04); }
        .planner-event-insight__metric-value { color: #16313d; font-size: 22px; font-weight: 700; line-height: 1; margin-bottom: 6px; }
        .planner-event-insight__metric-label { color: #5f6f78; font-size: 12px; text-transform: uppercase; letter-spacing: .08em; font-weight: 600; }
        .planner-panel-card { border-radius: 24px; border: 1px solid rgba(22,49,61,0.08); box-shadow: 0 20px 40px rgba(22,49,61,0.08); background: rgba(255,255,255,0.88); backdrop-filter: blur(12px); }
        @media (max-width: 991px) {
            .planner-board { grid-template-columns: 1fr; }
        }
        @media (max-width: 767px) {
            .planner-surface { margin: -1rem -1rem 0; padding: 1rem; }
            .planner-hero { border-radius: 22px; }
            .planner-stat-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .planner-stat-card { padding: 16px; border-radius: 18px; }
            .planner-stat-card__value { font-size: 22px; }
            .planner-event-insights { grid-template-columns: 1fr; gap: 12px; }
            .planner-event-insight { padding: 16px; border-radius: 18px; }
            .planner-event-insight__metrics { gap: 10px; }
            .planner-event-insight__metric { padding: 10px 12px; }
            .planner-event-insight__metric-value { font-size: 19px; }
        }
        @media (max-width: 575px) {
            .planner-stat-grid { grid-template-columns: 1fr; }
            .planner-event-insight__meta { flex-direction: column; }
            .planner-event-insight__metrics { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 390px) {
            .planner-surface { margin: -.75rem -.75rem 0; padding: .75rem; }
            .planner-hero { border-radius: 18px; }
            .planner-stat-card,
            .planner-event-insight,
            .planner-board__column,
            .planner-board__event { padding: 14px; border-radius: 16px; }
            .planner-stat-card__value { font-size: 20px; }
            .planner-event-insight__metric-value { font-size: 17px; }
            .planner-event-insight__metrics { grid-template-columns: 1fr; }
            .planner-chip { padding: 5px 10px; font-size: 11px; }
        }
    </style>
@endpush

@section('content')
    <div class="planner-surface">
    <div class="planner-topbar">
        <div>
            <h1 class="h3 mb-1">{{ translate('messages.dashboard') }}</h1>
            <p class="text-muted mb-0">Operations board for event progress, planner demand, vendor commitments, and upcoming deadlines.</p>
        </div>
        <div class="badge badge-soft-success px-3 py-2">{{ translate('messages.active') }}</div>
    </div>

    <div class="card planner-card planner-hero mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8 mb-3 mb-md-0">
                    <div class="planner-hero__eyebrow mb-2">Planner cockpit</div>
                    <h2 class="h4 mb-2">{{ $planner->f_name }} {{ $planner->l_name }}</h2>
                    <p class="mb-3 text-white-50">Run public launches and private experiences from one workspace, with attendee visibility, vendor progress, and event readiness all in view.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="planner-chip">{{ $planner->email }}</span>
                        @if($planner->phone)
                            <span class="planner-chip">{{ $planner->phone }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-4 text-md-right">
                    <div class="small text-white-50">{{ translate('messages.account_status') }}</div>
                    <div class="h5 mb-2">{{ $planner->status ? translate('messages.active') : translate('messages.inactive') }}</div>
                    <div class="small text-white-50">{{ $stats['my_events'] }} events • {{ $stats['open_tasks'] }} open tasks • {{ $stats['booked_vendors'] }} booked vendors</div>
                </div>
            </div>
        </div>
    </div>

    <div class="planner-stat-grid mb-4">
        <div class="planner-stat-card">
            <div class="text-muted small mb-2">My events</div>
            <div class="planner-stat-card__value">{{ $stats['my_events'] }}</div>
            <div class="small text-muted">{{ $stats['published_events'] }} published • {{ $stats['events_this_month'] }} this month</div>
        </div>
        <div class="planner-stat-card">
            <div class="text-muted small mb-2">Open tasks</div>
            <div class="planner-stat-card__value">{{ $stats['open_tasks'] }}</div>
            <div class="small text-muted">{{ $budgetSummary['due_this_week'] }} due in the next 7 days</div>
        </div>
        <div class="planner-stat-card">
            <div class="text-muted small mb-2">Booked vendors</div>
            <div class="planner-stat-card__value">{{ $stats['booked_vendors'] }}</div>
            <div class="small text-muted">Across active task assignments</div>
        </div>
        <div class="planner-stat-card">
            <div class="text-muted small mb-2">Hire requests</div>
            <div class="planner-stat-card__value">{{ $stats['hire_requests'] }}</div>
            <div class="small text-muted">Fresh inbound demand from the public profile</div>
        </div>
        <div class="planner-stat-card">
            <div class="text-muted small mb-2">Tickets sold</div>
            <div class="planner-stat-card__value">{{ $ticketSalesSummary['tickets_sold'] }}</div>
            <div class="small text-muted">{{ $ticketSalesSummary['pending_attendee_profiles'] }} attendee profiles still pending</div>
        </div>
    </div>

    <div class="card planner-card planner-panel-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <h2 class="h4 mb-1">Event stats</h2>
                    <p class="text-muted mb-0">Track event visibility, tickets sold, reservations, revenue, and fill rate across your busiest events.</p>
                </div>
                <a href="{{ route('planner.events.index') }}" class="btn btn--primary">Manage events</a>
            </div>

            <div class="planner-event-insights">
                @forelse($eventPerformanceSummary as $eventSummary)
                    <div class="planner-event-insight">
                        <div class="planner-event-insight__meta">
                            <div>
                                <div class="font-weight-semibold">{{ $eventSummary['title'] }}</div>
                                <div class="small text-muted mt-1">{{ $eventSummary['client_name'] }} • {{ $eventSummary['date_label'] }}</div>
                            </div>
                            <span class="badge badge-soft-info text-capitalize px-3 py-2">{{ $eventSummary['status_label'] }}</span>
                        </div>

                        <div class="planner-event-insight__metrics">
                            <div class="planner-event-insight__metric">
                                <div class="planner-event-insight__metric-value">{{ number_format($eventSummary['views_count']) }}</div>
                                <div class="planner-event-insight__metric-label">Views</div>
                            </div>
                            <div class="planner-event-insight__metric">
                                <div class="planner-event-insight__metric-value">{{ number_format($eventSummary['tickets_sold']) }}</div>
                                <div class="planner-event-insight__metric-label">Tickets sold</div>
                            </div>
                            <div class="planner-event-insight__metric">
                                <div class="planner-event-insight__metric-value">{{ number_format($eventSummary['reservations_count']) }}</div>
                                <div class="planner-event-insight__metric-label">Joins / reservations</div>
                            </div>
                            <div class="planner-event-insight__metric">
                                <div class="planner-event-insight__metric-value">N{{ number_format($eventSummary['revenue_estimate'], 0) }}</div>
                                <div class="planner-event-insight__metric-label">Revenue estimate</div>
                            </div>
                            <div class="planner-event-insight__metric">
                                <div class="planner-event-insight__metric-value">
                                    @if(!is_null($eventSummary['fill_rate']))
                                        {{ $eventSummary['fill_rate'] }}%
                                    @else
                                        --
                                    @endif
                                </div>
                                <div class="planner-event-insight__metric-label">Capacity filled</div>
                            </div>
                            <div class="planner-event-insight__metric">
                                <div class="planner-event-insight__metric-value">{{ number_format($eventSummary['gallery_uploads']) }}</div>
                                <div class="planner-event-insight__metric-label">Gallery uploads</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
                            <div class="small text-muted">{{ number_format($eventSummary['ticket_inventory']) }} tickets listed{{ $eventSummary['guest_capacity'] > 0 ? ' • ' . number_format($eventSummary['guest_capacity']) . ' guest capacity' : '' }}</div>
                            <a href="{{ route('planner.events.show', $eventSummary['event']) }}" class="btn btn-sm btn-outline-primary">Open event</a>
                        </div>
                    </div>
                @empty
                    <div class="text-muted">No event stats yet. Publish an event or start taking reservations to populate this panel.</div>
                @endforelse
            </div>

            @if(!$hasEventViewTracking)
                <div class="small text-muted mt-3">Views are ready to display here once event view tracking is enabled in the event data layer.</div>
            @endif
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card planner-card planner-panel-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                        <div>
                            <h2 class="h4 mb-1">Event board</h2>
                            <p class="text-muted mb-0">A Trello-style snapshot of what needs attention, what is actively moving, and what is nearing completion.</p>
                        </div>
                        <a href="{{ route('planner.events.index') }}" class="btn btn--primary">Open event workspace</a>
                    </div>

                    <div class="planner-board">
                        @foreach($eventBoards as $label => $boardEvents)
                            <div class="planner-board__column">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="h6 mb-0">{{ $label }}</h3>
                                    <span class="badge badge-soft-secondary">{{ $boardEvents->count() }}</span>
                                </div>

                                @forelse($boardEvents as $event)
                                    <div class="planner-board__event">
                                        <div class="font-weight-semibold">{{ $event->title }}</div>
                                        <div class="small text-muted mb-2">{{ $event->client?->name ?: 'Independent event' }}</div>
                                        <div class="small text-muted">{{ $event->event_date ? $event->event_date->format('d M Y') : 'No date yet' }}{{ $event->location ? ' • ' . $event->location : '' }}</div>
                                        <div class="small text-muted">{{ $event->tasks->where('is_completed', false)->count() }} open tasks • {{ $event->vendorAssignments->where('status', 'booked')->count() }} booked vendors</div>
                                        <div class="progress mt-3" style="height: 8px; border-radius: 999px;">
                                            <div class="progress-bar bg-info" style="width: {{ $event->progress_percentage }}%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="small text-muted">{{ $event->progress_percentage }}% complete</span>
                                            <a href="{{ route('planner.events.show', $event) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="small text-muted">No events in this lane right now.</div>
                                @endforelse
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card planner-card planner-panel-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <h2 class="h4 mb-1">Upcoming deadlines</h2>
                            <p class="text-muted mb-0">Next tasks due across every planner event.</p>
                        </div>
                        <span class="badge badge-soft-info">{{ $upcomingDeadlines->count() }}</span>
                    </div>

                    @forelse($upcomingDeadlines as $task)
                        <div class="planner-deadline-item">
                            <div>
                                <div class="font-weight-semibold">{{ $task->task_name }}</div>
                                <div class="small text-muted">{{ $task->event?->title ?: 'Event workspace' }}{{ $task->service_category_label ? ' • ' . $task->service_category_label : '' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="small font-weight-semibold">{{ $task->due_date?->format('d M') }}</div>
                                <div class="small text-muted">{{ $task->completion_percentage }}%</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">No upcoming deadlines yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card planner-card planner-panel-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="h4 mb-1">Budget and delivery pulse</h2>
                    <p class="text-muted mb-0">Budget coverage, projected vendor commitments, and overall delivery completion in one glance.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('planner.clients.index') }}" class="btn btn--primary">Open clients</a>
                    <a href="{{ route('planner.events.index') }}" class="btn btn--primary">Open events</a>
                </div>
            </div>

            <div class="planner-budget-grid mt-4">
                <div class="planner-stat-card">
                    <div class="text-muted small mb-2">Event budget total</div>
                    <div class="planner-stat-card__value">N{{ number_format($budgetSummary['event_budget_total'], 0) }}</div>
                </div>
                <div class="planner-stat-card">
                    <div class="text-muted small mb-2">Booked vendor estimate</div>
                    <div class="planner-stat-card__value">N{{ number_format($budgetSummary['booked_vendor_estimate'], 0) }}</div>
                </div>
                <div class="planner-stat-card">
                    <div class="text-muted small mb-2">Task completion rate</div>
                    <div class="planner-stat-card__value">{{ $budgetSummary['completion_rate'] }}%</div>
                </div>
                <div class="planner-stat-card">
                    <div class="text-muted small mb-2">My clients</div>
                    <div class="planner-stat-card__value">{{ $stats['my_clients'] }}</div>
                </div>
                <div class="planner-stat-card">
                    <div class="text-muted small mb-2">Ticket revenue estimate</div>
                    <div class="planner-stat-card__value">N{{ number_format($ticketSalesSummary['ticket_revenue_estimate'], 0) }}</div>
                </div>
                <div class="planner-stat-card">
                    <div class="text-muted small mb-2">Shared gallery uploads</div>
                    <div class="planner-stat-card__value">{{ $ticketSalesSummary['shared_uploads'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card planner-card planner-panel-card mt-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h2 class="h4 mb-1">Recent marketplace requests</h2>
                    <p class="text-muted mb-0">New event inquiries submitted from your public planner profile.</p>
                </div>
                @if($planner->slug)
                    <a href="{{ route('planners.show', $planner->slug) }}" target="_blank" class="btn btn--primary">Open public profile</a>
                @endif
            </div>

            @forelse($recentHireRequests as $hireRequest)
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                        <div>
                            <div class="font-weight-semibold">{{ $hireRequest->contact_name }}{{ $hireRequest->event_title ? ' • ' . $hireRequest->event_title : '' }}</div>
                            <div class="text-muted small">{{ $hireRequest->contact_email }}{{ $hireRequest->contact_phone ? ' • ' . $hireRequest->contact_phone : '' }}</div>
                        </div>
                        <div class="text-right">
                            <span class="badge badge-soft-info text-capitalize px-3 py-2">{{ $hireRequest->status }}</span>
                            <div class="text-muted small mt-1">{{ \App\CentralLogics\Helpers::date_format($hireRequest->created_at) }}</div>
                        </div>
                    </div>
                    <div class="row mt-3 g-3">
                        <div class="col-md-3"><strong>Type:</strong> {{ $hireRequest->event_type ?: 'Custom' }}</div>
                        <div class="col-md-3"><strong>Date:</strong> {{ $hireRequest->event_date ? $hireRequest->event_date->format('d M Y') : 'TBD' }}</div>
                        <div class="col-md-3"><strong>Budget:</strong> {{ $hireRequest->budget_amount ? 'N' . number_format((float) $hireRequest->budget_amount, 2) : 'Discussing' }}</div>
                        <div class="col-md-3"><strong>Location:</strong> {{ $hireRequest->location ?: 'Flexible' }}</div>
                    </div>
                    @if($hireRequest->message)
                        <p class="text-muted mb-0 mt-3">{{ $hireRequest->message }}</p>
                    @endif
                </div>
            @empty
                <div class="text-muted">No event inquiries yet. Publish your planner profile to start receiving new planning requests.</div>
            @endforelse
        </div>
    </div>
    </div>
@endsection