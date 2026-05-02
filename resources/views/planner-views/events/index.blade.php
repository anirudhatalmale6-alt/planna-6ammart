@extends('layouts.planner.app')

@section('title', 'Planner Events')

@push('css_or_js')
    <style>
        .planner-events-surface { background: radial-gradient(circle at top left, rgba(209, 95, 47, 0.10), transparent 22%), linear-gradient(180deg, #f7efe7 0%, #eef4f5 48%, #f6fafb 100%); margin: -1.5rem -1.5rem 0; padding: 1.5rem; }
        .planner-workspace-grid { display: grid; grid-template-columns: 360px minmax(0, 1fr); gap: 24px; }
        .planner-event-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; }
        .planner-event-card { border-radius: 24px; padding: 22px; background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(245,249,250,0.96)); box-shadow: 0 18px 36px rgba(22, 49, 61, 0.08); border: 1px solid rgba(22,49,61,0.08); }
        .planner-event-card__meta { display: flex; gap: 8px; flex-wrap: wrap; }
        .planner-summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; }
        .planner-summary-card { border-radius: 22px; padding: 18px; background: rgba(255,255,255,0.9); box-shadow: 0 16px 32px rgba(22, 49, 61, 0.07); border: 1px solid rgba(22,49,61,0.08); }
        .planner-summary-card__value { font-size: 26px; font-weight: 700; color: #16313d; }
        .planner-shell-card { border-radius: 28px; border: 1px solid rgba(22,49,61,0.08); box-shadow: 0 22px 44px rgba(22,49,61,0.08); background: rgba(255,255,255,0.88); backdrop-filter: blur(12px); }
        @media (max-width: 991px) {
            .planner-workspace-grid { grid-template-columns: 1fr; }
        }
    </style>
@endpush

@section('content')
    <div class="planner-events-surface">
    <div class="planner-topbar">
        <div>
            <h1 class="h3 mb-1">Event workspace</h1>
            <p class="text-muted mb-0">Create new public or private event boards, track readiness, and jump directly into tasks, tickets, and vendor coordination.</p>
        </div>
    </div>

    <div class="planner-summary-grid mb-4">
        <div class="planner-summary-card">
            <div class="text-muted small mb-2">Total events</div>
            <div class="planner-summary-card__value">{{ $eventSummary['total'] }}</div>
        </div>
        <div class="planner-summary-card">
            <div class="text-muted small mb-2">Active boards</div>
            <div class="planner-summary-card__value">{{ $eventSummary['active'] }}</div>
        </div>
        <div class="planner-summary-card">
            <div class="text-muted small mb-2">Upcoming dates</div>
            <div class="planner-summary-card__value">{{ $eventSummary['upcoming'] }}</div>
        </div>
        <div class="planner-summary-card">
            <div class="text-muted small mb-2">Completed</div>
            <div class="planner-summary-card__value">{{ $eventSummary['completed'] }}</div>
        </div>
    </div>

    <div class="planner-workspace-grid">
        <div>
            <div class="card planner-card planner-shell-card">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Create event</h3>
                    <form method="post" action="{{ route('planner.events.store') }}">
                        @csrf
                        <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" required></div>
                        <div class="form-group"><label>Client</label><select name="planner_client_id" class="form-control"><option value="">Independent event</option>@foreach($clients as $client)<option value="{{ $client->id }}">{{ $client->name }}</option>@endforeach</select></div>
                        <div class="form-group"><label>Event type</label><select name="event_type" class="form-control">@foreach($eventTypeOptions as $eventTypeValue => $eventTypeLabel)<option value="{{ $eventTypeValue }}">{{ $eventTypeLabel }}</option>@endforeach</select></div>
                        <div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="draft">Draft</option><option value="published">Published</option><option value="active">Active</option><option value="completed">Completed</option></select></div>
                        <div class="form-group"><label>Event date</label><input type="date" name="event_date" class="form-control"></div>
                        <div class="form-group"><label>Location</label><input type="text" name="location" class="form-control"></div>
                        <div class="form-group"><label>Guest capacity</label><input type="number" min="1" name="guest_capacity" class="form-control"></div>
                        <div class="form-group"><label>Budget (NGN)</label><input type="number" min="100000" step="100000" name="budget_amount" class="form-control" placeholder="2000000" required></div>
                        <div class="form-group"><label>Notes</label><textarea name="notes" rows="4" class="form-control"></textarea></div>
                        <button type="submit" class="btn btn--primary">Save event</button>
                    </form>
                </div>
            </div>
        </div>
        <div>
            <div class="card planner-card planner-shell-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                        <div>
                            <h3 class="h5 mb-1">Events</h3>
                            <div class="text-muted">Each event board shows status, timeline, budget, and direct links into the planner workflow.</div>
                        </div>
                    </div>
                    @forelse($events as $event)
                        <div class="planner-event-grid mb-3">
                            <div class="planner-event-card">
                                <div class="d-flex justify-content-between gap-3">
                                    <div>
                                        <div class="font-weight-semibold h5 mb-1">{{ $event->title }}</div>
                                        <div class="text-muted">{{ $event->client?->name ?: 'No client assigned' }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="small text-muted">{{ $event->progress_percentage }}% complete</div>
                                        <div class="badge badge-soft-secondary text-capitalize mt-1">{{ $event->status }}</div>
                                    </div>
                                </div>

                                <div class="planner-event-card__meta mt-3">
                                    <span class="badge badge-soft-primary text-capitalize">{{ $event->event_type }}</span>
                                    <span class="badge badge-soft-info">{{ $event->owners->count() }} owners</span>
                                    <span class="badge badge-soft-warning">{{ $event->tasks->count() }} tasks</span>
                                </div>

                                <div class="small text-muted mt-3">{{ $event->event_date ? $event->event_date->format('d M Y') : 'No date' }}{{ $event->location ? ' • ' . $event->location : '' }}</div>
                                <div class="small text-muted">Budget N{{ number_format((float) $event->budget_amount, 0) }}</div>
                                <div class="small text-muted">{{ $event->milestones->count() }} milestones • {{ $event->tasks->where('is_completed', false)->count() }} open tasks</div>
                                @if($event->event_type === 'private' && $event->access_token)
                                    <div class="small mt-2 d-flex gap-2 flex-wrap align-items-center">
                                        <a href="{{ route('events.private.show', $event->access_token) }}" target="_blank">Private link</a>
                                        <form method="post" action="{{ route('planner.events.private-link.rotate', $event) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-link btn-sm p-0 align-baseline">Regenerate</button>
                                        </form>
                                    </div>
                                @elseif($event->event_type !== 'private' && in_array($event->status, ['published', 'active'], true))
                                    <div class="small mt-2"><a href="{{ route('events.public.show', ['slug' => $event->slug]) }}" target="_blank">Public page</a></div>
                                @endif

                                <div class="progress mt-3 mb-2" style="height: 8px; border-radius: 999px;">
                                    <div class="progress-bar bg-info" style="width: {{ $event->progress_percentage }}%"></div>
                                </div>

                                @if($event->notes)
                                    <div class="small text-muted mt-2">{{ $event->notes }}</div>
                                @endif

                                <div class="mt-3 d-flex justify-content-between align-items-center">
                                    <div class="small text-muted">{{ $event->tasks->where('is_completed', true)->count() }}/{{ $event->tasks->count() }} tasks closed</div>
                                    <a href="{{ route('planner.events.show', $event) }}" class="btn btn-sm btn--primary">Open board</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">No events created yet.</div>
                    @endforelse
                    <div class="mt-3">{!! $events->links() !!}</div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection