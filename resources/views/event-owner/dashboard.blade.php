@extends('layouts.event-owner.app')

@section('title', 'Event Owner Dashboard')

@section('content')
    <div class="owner-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h3 mb-2">Event owner dashboard</h1>
                <p class="mb-0 text-white-50">You are recognized as an event owner on your planner-managed events. Review milestones, track task completion, and follow planner updates in one place.</p>
            </div>
            <div>
                <div class="metric-pill">Events: {{ $owners->count() }}</div>
                <div class="metric-pill">Updated by planners: {{ $owners->filter(fn ($owner) => $owner->event->tasks->count() > 0)->count() }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @forelse($owners as $owner)
            <div class="col-lg-6">
                <div class="card owner-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <h2 class="h5 mb-1">{{ $owner->event->title }}</h2>
                                <div class="text-muted">Planner: {{ $owner->event->planner->f_name }} {{ $owner->event->planner->l_name }}</div>
                                <div class="small text-muted">Role: {{ ucfirst($owner->relationship_label) }}</div>
                            </div>
                            <div class="text-right">
                                <div class="badge badge-soft-primary text-capitalize">{{ $owner->event->status }}</div>
                                <div class="small text-muted mt-2">{{ $owner->event->progress_percentage }}% complete</div>
                            </div>
                        </div>

                        <div class="progress mb-3">
                            <div class="progress-bar bg-info" style="width: {{ $owner->event->progress_percentage }}%"></div>
                        </div>

                        <div class="small text-muted mb-2">{{ $owner->event->event_date ? $owner->event->event_date->format('d M Y') : 'Date pending' }}{{ $owner->event->location ? ' • ' . $owner->event->location : '' }}</div>
                        <div class="small text-muted mb-3">{{ $owner->event->milestones->count() }} milestones • {{ $owner->event->tasks->count() }} tasks</div>

                        @if($owner->event->milestones->isNotEmpty())
                            <div class="border rounded p-3 bg-light mb-3">
                                <div class="font-weight-semibold mb-2">Latest milestone</div>
                                @php($milestone = $owner->event->milestones->sortByDesc('updated_at')->first())
                                <div>{{ $milestone->title }}</div>
                                <div class="small text-muted">{{ $milestone->progress_percentage }}% milestone progress • Updated {{ $milestone->updated_at->diffForHumans() }}</div>
                            </div>
                        @endif

                        <a href="{{ route('event-owner.events.show', $owner) }}" class="btn btn--primary">Open event progress</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card owner-card">
                    <div class="card-body p-5 text-center text-muted">
                        No planner event invitations are linked to this account yet.
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection