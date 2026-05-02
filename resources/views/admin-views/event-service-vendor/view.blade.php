@extends('layouts.admin.app')

@section('title', 'Event Vendor Details')

@section('content')
    <div class="content container-fluid">
        <div class="page-header d-flex justify-content-between align-items-center gap-3">
            <h1 class="page-header-title">Event vendor overview</h1>
            <div class="btn--container">
                <a href="{{ route('admin.users.event-service-vendor.edit', $eventServiceVendor) }}" class="btn btn--primary">Edit catalog vendor</a>
                <a href="{{ route('admin.users.event-service-vendor.list') }}" class="btn btn--reset">Back to catalog</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="mb-3">{{ $eventServiceVendor->vendor_name }}</h3>
                        <div class="mb-2"><strong>Category:</strong> {{ $eventServiceVendor->service_category_label }}</div>
                        <div class="mb-2"><strong>Budget range:</strong> {{ $eventServiceVendor->price_range_label }}</div>
                        <div class="mb-2"><strong>Rating:</strong> {{ number_format((float) $eventServiceVendor->rating, 1) }}/5.0</div>
                        <div class="mb-2"><strong>Location:</strong> {{ $eventServiceVendor->service_location ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Contact email:</strong> {{ $eventServiceVendor->contact_email ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Contact phone:</strong> {{ $eventServiceVendor->contact_phone ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Featured:</strong> {{ $eventServiceVendor->is_featured ? 'Yes' : 'No' }}</div>
                        <div class="mb-0"><strong>Description:</strong> {{ $eventServiceVendor->short_description ?: 'No description added yet.' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3"><strong>Status:</strong> <span class="badge {{ $eventServiceVendor->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $eventServiceVendor->is_active ? 'Active' : 'Inactive' }}</span></div>
                        <div class="mb-3"><strong>Linked existing vendor:</strong> {{ $eventServiceVendor->vendor ? $eventServiceVendor->vendor->f_name . ' ' . $eventServiceVendor->vendor->l_name : 'None' }}</div>
                        <div class="mb-3"><strong>Linked store:</strong> {{ $eventServiceVendor->vendor?->store?->name ?: 'No store linked' }}</div>
                        <div class="mb-3"><strong>Total event usages:</strong> {{ $assignmentCounts['total'] }}</div>
                        <div class="mb-3"><strong>Shortlisted:</strong> {{ $assignmentCounts['shortlisted'] }}</div>
                        <div class="mb-3"><strong>Booked:</strong> {{ $assignmentCounts['booked'] }}</div>
                        <div class="mb-0"><strong>Completed:</strong> {{ $assignmentCounts['completed'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-0 py-3">
                <h4 class="mb-0">Planner event usage</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Event</th>
                                <th>Planner</th>
                                <th>Client</th>
                                <th>Budget</th>
                                <th>Event date</th>
                                <th>Task</th>
                                <th>Status</th>
                                <th>Assignment note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($eventServiceVendor->assignments as $key => $assignment)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $assignment->event?->title ?: 'Event deleted' }}</div>
                                        <div class="text-muted font-size-sm">{{ $assignment->event?->location ?: 'No location' }}</div>
                                    </td>
                                    <td>
                                        @if($assignment->event?->planner)
                                            {{ $assignment->event->planner->f_name }} {{ $assignment->event->planner->l_name }}
                                        @else
                                            <span class="text-muted">Planner unavailable</span>
                                        @endif
                                    </td>
                                    <td>{{ $assignment->event?->client?->name ?: 'Independent event' }}</td>
                                    <td>{{ $assignment->event ? 'N' . number_format((float) $assignment->event->budget_amount, 0) : 'N/A' }}</td>
                                    <td>{{ $assignment->event?->event_date ? $assignment->event->event_date->format('d M Y') : 'No date' }}</td>
                                    <td>{{ $assignment->task?->task_name ?: 'General vendor pool' }}</td>
                                    <td><span class="badge badge-soft-info text-capitalize">{{ str_replace('_', ' ', $assignment->status) }}</span></td>
                                    <td>{{ $assignment->notes ?: 'No notes added' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">This catalog vendor has not been shortlisted or assigned to any planner event yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection