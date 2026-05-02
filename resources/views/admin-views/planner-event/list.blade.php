@extends('layouts.admin.app')

@section('title', 'Planner Events')

@push('css_or_js')
    <style>
        .planner-admin-surface { background: radial-gradient(circle at top left, rgba(209, 95, 47, 0.10), transparent 22%), linear-gradient(180deg, #f7efe7 0%, #eef4f5 48%, #f6fafb 100%); margin: -1.5rem -1.5rem 0; padding: 1.5rem; }
        .planner-admin-hero { border-radius: 28px; padding: 28px; background: linear-gradient(145deg, #17313c, #204c61 62%, #2f6f76); color: #fffaf4; box-shadow: 0 26px 60px rgba(22,49,61,0.16); }
        .planner-admin-shell { border-radius: 24px; border: 1px solid rgba(22,49,61,0.08); box-shadow: 0 22px 44px rgba(22,49,61,0.08); background: rgba(255,255,255,0.9); backdrop-filter: blur(12px); }
        .planner-admin-table tr td, .planner-admin-table tr th { vertical-align: middle; }
        .planner-admin-kpi { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; }
        .planner-admin-kpi__card { border-radius: 20px; padding: 18px; background: rgba(255,255,255,0.92); border: 1px solid rgba(22,49,61,0.08); box-shadow: 0 16px 32px rgba(22,49,61,0.07); }
        .planner-admin-kpi__value { font-size: 28px; font-weight: 700; color: #16313d; }
    </style>
@endpush

@section('content')
    <div class="content container-fluid planner-admin-surface">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="planner-admin-hero flex-grow-1 d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div>
                    <p class="text-uppercase mb-2" style="letter-spacing:.18em; opacity:.72; font-size:12px;">Admin planner oversight</p>
                    <h1 class="page-header-title mb-1 text-white">Planner event control</h1>
                    <p class="mb-0 text-white-50">Review public visibility, approval status, ticket readiness, and monetization from a single event-control surface.</p>
                </div>
                <a href="{{ route('admin.planner-subscriptions.index') }}" class="btn btn-light">Planner monetization</a>
            </div>
        </div>

        <div class="planner-admin-kpi mb-3">
            <div class="planner-admin-kpi__card"><div class="text-muted small mb-2">Total events</div><div class="planner-admin-kpi__value">{{ $events->total() }}</div></div>
            <div class="planner-admin-kpi__card"><div class="text-muted small mb-2">Pending approvals</div><div class="planner-admin-kpi__value">{{ $events->getCollection()->where('approval_status', 'pending')->count() }}</div></div>
            <div class="planner-admin-kpi__card"><div class="text-muted small mb-2">Featured listings</div><div class="planner-admin-kpi__value">{{ $events->getCollection()->where('is_featured', true)->count() }}</div></div>
            <div class="planner-admin-kpi__card"><div class="text-muted small mb-2">Ticketed events on page</div><div class="planner-admin-kpi__value">{{ $events->getCollection()->where('ticket_types_count', '>', 0)->count() }}</div></div>
        </div>

        <div class="card planner-admin-shell mb-3">
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by title, slug, or location">
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" name="planner_id">
                            <option value="">All planners</option>
                            @foreach($planners as $planner)
                                <option value="{{ $planner->id }}" {{ (string) request('planner_id') === (string) $planner->id ? 'selected' : '' }}>
                                    {{ $planner->company_name ?: trim($planner->f_name . ' ' . $planner->l_name) ?: 'Planner #' . $planner->id }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" name="approval_status">
                            <option value="">All approvals</option>
                            @foreach(['pending', 'approved', 'rejected'] as $status)
                                <option value="{{ $status }}" {{ request('approval_status') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <select class="form-control" name="featured">
                            <option value="">All</option>
                            <option value="yes" {{ request('featured') === 'yes' ? 'selected' : '' }}>Featured</option>
                            <option value="no" {{ request('featured') === 'no' ? 'selected' : '' }}>Standard</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex justify-content-end gap-2">
                        <button class="btn btn--primary" type="submit">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card planner-admin-shell">
            <div class="card-header border-0 py-3">
                <h3 class="mb-0">Events <span class="badge badge-soft-dark ml-2">{{ $events->total() }}</span></h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless table-hover planner-admin-table">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Event</th>
                                <th>Planner</th>
                                <th>Visibility</th>
                                <th>Approval</th>
                                <th>Commerce</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($events as $key => $event)
                                <tr>
                                    <td>{{ $events->firstItem() + $key }}</td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $event->title }}</div>
                                        <div class="text-muted font-size-sm">{{ $event->slug }}{{ $event->event_date ? ' • ' . $event->event_date->format('d M Y') : '' }}</div>
                                    </td>
                                    <td>{{ $event->planner?->company_name ?: $event->planner?->display_name ?: 'Planner #' . $event->planner_id }}</td>
                                    <td>
                                        <div class="text-capitalize">{{ $event->event_type }}</div>
                                        <div class="text-muted font-size-sm">{{ ucfirst($event->status) }}</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-soft-{{ $event->approval_status === 'approved' ? 'success' : ($event->approval_status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($event->approval_status) }}</span>
                                        <div class="text-muted font-size-sm">{{ $event->is_featured ? 'Featured event' : 'Standard listing' }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $event->ticket_types_count }} tickets • {{ $event->attendees_count }} attendees</div>
                                        <div class="text-muted font-size-sm">Listing fee: N{{ number_format((float) $event->listing_fee_amount, 2) }} ({{ $event->listing_fee_status }})</div>
                                    </td>
                                    <td>
                                        <div class="btn--container justify-content-end">
                                            <a class="btn action-btn btn--warning" href="{{ route('admin.planner-events.show', $event) }}"><i class="tio-visible-outlined"></i></a>
                                            <a class="btn action-btn {{ $event->is_featured ? 'btn--danger' : 'btn--success' }}" href="{{ route('admin.planner-events.feature', [$event, $event->is_featured ? 0 : 1]) }}">
                                                <i class="{{ $event->is_featured ? 'tio-star-outlined' : 'tio-add-circle-outlined' }}"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">No planner events found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="page-area">
                {!! $events->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection