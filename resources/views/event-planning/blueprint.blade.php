@extends('layouts.landing.app')

@section('title', $eventTypeLabel . ' Planning Checklist')

@section('content')
    <section class="pt-4 pt-md-5 pb-5" style="background: linear-gradient(180deg, #fff8f5 0%, #ffffff 100%);">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0" role="alert" style="background: #d1fae5; color: #065f46;">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="text-center text-md-start mb-4 mb-md-5">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(209,95,47,0.1); color: #d15f2f; font-weight: 600;">{{ $eventTypeLabel }}</span>
                <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.5px;">Your Vendor Checklist</h1>
                <p class="text-muted lead mb-0 d-none d-md-block">
                    @if($location)Location: <strong>{{ $location }}</strong> &middot; @endif
                    @if($budget)Budget: <strong>₦{{ number_format((float) $budget) }}</strong> &middot; @endif
                    {{ count($checklist) }} items to plan
                </p>
            </div>

            <div class="card border-0 rounded-4 mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th class="ps-4 py-3 small fw-semibold text-muted" style="width: 40px;">#</th>
                                    <th class="py-3 small fw-semibold text-muted">Item</th>
                                    <th class="py-3 small fw-semibold text-muted d-none d-md-table-cell">Task</th>
                                    <th class="py-3 small fw-semibold text-muted">Price Range</th>
                                    <th class="py-3 small fw-semibold text-muted text-center" style="width: 120px;">Status</th>
                                    <th class="pe-4 py-3 small fw-semibold text-muted text-end" style="width: 160px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($checklist as $index => $item)
                                    <tr @if($item['is_custom']) style="background: rgba(209,95,47,0.03);" @endif>
                                        <td class="ps-4 py-3">
                                            <span class="badge rounded-pill bg-light text-dark border">{{ $index + 1 }}</span>
                                        </td>
                                        <td class="py-3">
                                            <div class="fw-semibold">{{ $item['item'] }}</div>
                                            <div class="text-muted small d-md-none">{{ $item['task'] }}</div>
                                            @if($item['vendor_count'] > 0)
                                                <div class="small text-success">{{ $item['vendor_count'] }} vendor{{ $item['vendor_count'] > 1 ? 's' : '' }} found</div>
                                            @else
                                                <div class="small text-muted">No vendors in this area</div>
                                            @endif
                                            @if($item['is_custom'])
                                                <span class="badge rounded-pill mt-1" style="background: rgba(209,95,47,0.1); color: #d15f2f; font-size: 10px;">CUSTOM</span>
                                            @endif
                                        </td>
                                        <td class="py-3 d-none d-md-table-cell">
                                            <div class="fw-medium">{{ $item['task'] }}</div>
                                            <div class="text-muted small">{{ $item['description'] }}</div>
                                        </td>
                                        <td class="py-3">
                                            @if($item['min_price'] > 0 || $item['max_price'] > 0)
                                                <span class="fw-bold" style="color: #d15f2f;">₦{{ number_format((float) $item['min_price']) }} - ₦{{ number_format((float) $item['max_price']) }}</span>
                                            @else
                                                <span class="text-muted small">Price on request</span>
                                            @endif
                                        </td>
                                        <td class="py-3 text-center">
                                            <span class="badge rounded-pill px-3 py-2
                                                @if($item['status'] === 'booked') bg-success
                                                @elseif($item['status'] === 'done') bg-primary
                                                @elseif($item['status'] === 'pending') bg-warning text-dark
                                                @else bg-secondary
                                                @endif">
                                                {{ ucfirst($item['status']) }}
                                            </span>
                                        </td>
                                        <td class="pe-4 py-3 text-end">
                                            <div class="d-flex gap-2 justify-content-end align-items-center">
                                                <a href="{{ $item['vendor_url'] }}" class="btn btn-sm btn-outline-secondary rounded-3">Find Vendors</a>
                                                @if($item['is_custom'])
                                                    @php
                                                        $customIndex = $index - count(array_filter($checklist, fn($i) => !$i['is_custom']));
                                                        $customIndex = max(0, $customIndex);
                                                        // Recalculate: count non-custom before this index
                                                        $customIndex = 0;
                                                        for ($ci = 0; $ci < $index; $ci++) {
                                                            if ($checklist[$ci]['is_custom']) $customIndex++;
                                                        }
                                                    @endphp
                                                    <form action="{{ route('event-planning.custom.remove') }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this custom item?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="session_key" value="{{ $sessionKey }}">
                                                        <input type="hidden" name="index" value="{{ $customIndex }}">
                                                        <input type="hidden" name="event_type" value="{{ $eventType }}">
                                                        <input type="hidden" name="location" value="{{ $location }}">
                                                        <input type="hidden" name="budget" value="{{ $budget }}">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Remove">
                                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Add Custom Item Card --}}
            <div class="card border-0 rounded-4 mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(209,95,47,0.1);">
                            <svg width="20" height="20" fill="#d15f2f" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Need something else?</h5>
                            <p class="text-muted small mb-0">Add a custom vendor service to your checklist. We'll find matching vendors for you.</p>
                        </div>
                    </div>
                    <form action="{{ route('event-planning.custom.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="session_key" value="{{ $sessionKey }}">
                        <input type="hidden" name="event_type" value="{{ $eventType }}">
                        <input type="hidden" name="location" value="{{ $location }}">
                        <input type="hidden" name="budget" value="{{ $budget }}">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Service Name</label>
                                <input type="text" name="task_name" class="form-control border-0 rounded-3" style="background: #f8f9fa; height: 48px;" placeholder="e.g. Hire Fireworks Display" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold text-muted">Vendor Category</label>
                                <input type="text" name="category" class="form-control border-0 rounded-3" style="background: #f8f9fa; height: 48px;" placeholder="e.g. Pyrotechnics" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold text-muted">Description (optional)</label>
                                <input type="text" name="description" class="form-control border-0 rounded-3" style="background: #f8f9fa; height: 48px;" placeholder="Brief details...">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn--primary w-100 rounded-3" style="height: 48px;">Add Item</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Summary Card --}}
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-3 text-center" style="box-shadow: 0 2px 12px rgba(0,0,0,0.04);">
                        <div class="h4 fw-bold mb-1" style="color: #d15f2f;">{{ count($checklist) }}</div>
                        <div class="small text-muted">Total Items</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-3 text-center" style="box-shadow: 0 2px 12px rgba(0,0,0,0.04);">
                        <div class="h4 fw-bold mb-1" style="color: #d15f2f;">₦{{ number_format((float) collect($checklist)->sum('min_price')) }}</div>
                        <div class="small text-muted">Minimum Est. Cost</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 rounded-4 p-3 text-center" style="box-shadow: 0 2px 12px rgba(0,0,0,0.04);">
                        <div class="h4 fw-bold mb-1" style="color: #d15f2f;">₦{{ number_format((float) collect($checklist)->sum('max_price')) }}</div>
                        <div class="small text-muted">Maximum Est. Cost</div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('event-planning.start') }}" class="btn btn-outline-secondary rounded-3 me-2">Start Over</a>
                <a href="{{ route('planners.index') }}" class="btn btn--primary rounded-3">Hire a Planner</a>
            </div>
        </div>
    </section>
@endsection
