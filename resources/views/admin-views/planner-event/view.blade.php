@extends('layouts.admin.app')

@section('title', 'Planner Event Review')

@push('css_or_js')
    <style>
        .planner-admin-surface { background: radial-gradient(circle at top left, rgba(209, 95, 47, 0.10), transparent 22%), linear-gradient(180deg, #f7efe7 0%, #eef4f5 48%, #f6fafb 100%); margin: -1.5rem -1.5rem 0; padding: 1.5rem; }
        .planner-admin-review-hero { border-radius: 28px; padding: 28px; background: linear-gradient(145deg, #17313c, #204c61 62%, #2f6f76); color: #fffaf4; box-shadow: 0 26px 60px rgba(22,49,61,0.16); }
        .planner-admin-review-card { border-radius: 24px; border: 1px solid rgba(22,49,61,0.08); box-shadow: 0 22px 44px rgba(22,49,61,0.08); background: rgba(255,255,255,0.9); backdrop-filter: blur(12px); }
        .planner-admin-meta-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; }
        .planner-admin-meta-card { border-radius: 18px; padding: 18px; border: 1px solid rgba(22,49,61,0.08); background: #fff; box-shadow: 0 14px 28px rgba(22,49,61,0.06); }
        .planner-admin-meta-card strong { display:block; font-size: 26px; color:#16313d; }
    </style>
@endpush

@section('content')
    <div class="content container-fluid planner-admin-surface">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="planner-admin-review-hero flex-grow-1 d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div>
                    <p class="text-uppercase mb-2" style="letter-spacing:.18em; opacity:.72; font-size:12px;">Admin review</p>
                    <h1 class="page-header-title mb-1 text-white">{{ $event->title }}</h1>
                    <p class="mb-0 text-white-50">{{ $event->planner?->company_name ?: $event->planner?->display_name }} • {{ ucfirst($event->event_type) }} • {{ ucfirst($event->status) }}</p>
                </div>
                <a href="{{ route('admin.planner-events.index') }}" class="btn btn-light">Back to event control</a>
            </div>
        </div>

        <div class="planner-admin-meta-grid mb-3">
            <div class="planner-admin-meta-card"><div class="text-muted small mb-2">Approval</div><strong>{{ ucfirst($event->approval_status) }}</strong></div>
            <div class="planner-admin-meta-card"><div class="text-muted small mb-2">Tickets</div><strong>{{ $event->ticketTypes->count() }}</strong></div>
            <div class="planner-admin-meta-card"><div class="text-muted small mb-2">Attendees</div><strong>{{ $event->attendees->count() }}</strong></div>
            <div class="planner-admin-meta-card"><div class="text-muted small mb-2">Vendor assignments</div><strong>{{ $event->vendorAssignments->count() }}</strong></div>
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="card planner-admin-review-card mb-3">
                    <div class="card-header"><h4 class="mb-0">Approval control</h4></div>
                    <div class="card-body">
                        <form action="{{ route('admin.planner-events.review', $event) }}" method="post" class="row g-3" enctype="multipart/form-data">
                                                        <div class="col-12">
                                                            <label class="form-label">Cover image</label>
                                                            @if($event->cover_image_url)
                                                                <div class="mb-2">
                                                                    <img src="{{ asset($event->cover_image_url) }}" alt="Cover Image" style="max-width: 320px; max-height: 180px; border-radius: 8px;">
                                                                </div>
                                                            @endif
                                                            <input type="file" name="cover_image" class="form-control" accept="image/*">
                                                            <small class="form-text text-muted">Upload a cover image for this event (JPG, PNG, max 2MB).</small>
                                                        </div>
                            @csrf
                            <div class="col-md-4">
                                <label class="form-label">Approval status</label>
                                <select name="approval_status" class="form-control">
                                    @foreach(['pending', 'approved', 'rejected'] as $status)
                                        <option value="{{ $status }}" {{ $event->approval_status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Admin notes</label>
                                <textarea name="approval_notes" rows="2" class="form-control" placeholder="Optional approval or rejection notes">{{ old('approval_notes', $event->approval_notes) }}</textarea>
                            </div>
                            <div class="col-12 d-flex gap-2 align-items-center">
                                <button class="btn btn--primary" type="submit">Save review</button>
                                <a class="btn {{ $event->is_featured ? 'btn--danger' : 'btn--success' }}" href="{{ route('admin.planner-events.feature', [$event, $event->is_featured ? 0 : 1]) }}">
                                    {{ $event->is_featured ? 'Remove featured flag' : 'Feature event' }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card planner-admin-review-card mb-3">
                    <div class="card-header"><h4 class="mb-0">Tickets</h4></div>
                    <div class="card-body">
                        @forelse($event->ticketTypes as $ticket)
                            <form action="{{ route('admin.planner-events.tickets.update', [$event, $ticket]) }}" method="post" class="border rounded p-3 mb-3">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Ticket name</label>
                                        <input type="text" name="name" class="form-control" value="{{ $ticket->name }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Price</label>
                                        <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ $ticket->price }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Quantity</label>
                                        <input type="number" min="{{ $ticket->sold }}" name="quantity" class="form-control" value="{{ $ticket->quantity }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control">
                                            @foreach(['draft', 'live', 'sold_out'] as $status)
                                                <option value="{{ $status }}" {{ $ticket->status === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Sold</label>
                                        <input type="text" class="form-control" value="{{ $ticket->sold }}" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Sale start</label>
                                        <input type="datetime-local" name="sale_start" class="form-control" value="{{ optional($ticket->sale_start)->format('Y-m-d\TH:i') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Sale end</label>
                                        <input type="datetime-local" name="sale_end" class="form-control" value="{{ optional($ticket->sale_end)->format('Y-m-d\TH:i') }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" rows="2" class="form-control">{{ $ticket->description }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn--primary" type="submit">Update ticket</button>
                                    </div>
                                </div>
                            </form>
                        @empty
                            <div class="text-muted">No tickets have been created for this event yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card planner-admin-review-card mb-3">
                    <div class="card-header"><h4 class="mb-0">Event overview</h4></div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-5">Slug</dt><dd class="col-sm-7">{{ $event->slug }}</dd>
                            <dt class="col-sm-5">Client</dt><dd class="col-sm-7">{{ $event->client?->name ?: 'Not linked' }}</dd>
                            <dt class="col-sm-5">Date</dt><dd class="col-sm-7">{{ optional($event->event_date)->format('d M Y') ?: 'Not scheduled' }}</dd>
                            <dt class="col-sm-5">Location</dt><dd class="col-sm-7">{{ $event->location ?: 'Not set' }}</dd>
                            <dt class="col-sm-5">Guest capacity</dt><dd class="col-sm-7">{{ $event->guest_capacity ?: 'Not set' }}</dd>
                            <dt class="col-sm-5">Budget</dt><dd class="col-sm-7">N{{ number_format((float) $event->budget_amount, 2) }}</dd>
                            <dt class="col-sm-5">Listing fee</dt><dd class="col-sm-7">N{{ number_format((float) $event->listing_fee_amount, 2) }} ({{ ucfirst($event->listing_fee_status) }})</dd>
                            <dt class="col-sm-5">Subscription</dt><dd class="col-sm-7">{{ $event->planner?->currentSubscription?->plan?->name ?: 'No active plan' }}</dd>
                        </dl>
                    </div>
                </div>

                <div class="card planner-admin-review-card mb-3">
                    <div class="card-header"><h4 class="mb-0">Vendor assignments</h4></div>
                    <div class="card-body">
                        @forelse($event->vendorAssignments as $assignment)
                            <div class="border rounded p-2 mb-2">
                                <div class="font-weight-semibold">{{ $assignment->vendor_name }}</div>
                                <div class="text-muted font-size-sm">{{ $assignment->service_category }} • {{ ucfirst($assignment->status) }}</div>
                            </div>
                        @empty
                            <div class="text-muted">No vendor assignments yet.</div>
                        @endforelse
                    </div>
                </div>

                <div class="card planner-admin-review-card">
                    <div class="card-header"><h4 class="mb-0">Monetization ledger</h4></div>
                    <div class="card-body">
                        @forelse($event->monetizationTransactions as $transaction)
                            <div class="border rounded p-2 mb-2">
                                <div class="d-flex justify-content-between gap-2">
                                    <strong>{{ ucwords(str_replace('_', ' ', $transaction->transaction_type)) }}</strong>
                                    <span>{{ ucfirst($transaction->status) }}</span>
                                </div>
                                <div class="text-muted font-size-sm">Gross: N{{ number_format((float) $transaction->gross_amount, 2) }} • Fee: N{{ number_format((float) $transaction->fee_amount, 2) }}</div>
                            </div>
                        @empty
                            <div class="text-muted">No monetization transactions recorded for this event.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection