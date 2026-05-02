@extends('layouts.planner.app')

@section('title', 'Planner Clients')

@section('content')
    <div class="planner-topbar">
        <div>
            <h1 class="h3 mb-1">Client workspace</h1>
            <p class="text-muted mb-0">Phase 2 foundation for planner client management.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Add client</h3>
                    <form method="post" action="{{ route('planner.clients.store') }}">
                        @csrf
                        <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control"></div>
                        <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                        <div class="form-group"><label>Company name</label><input type="text" name="company_name" class="form-control"></div>
                        <div class="form-group"><label>Status</label><input type="text" name="status" class="form-control" value="lead"></div>
                        <div class="form-group"><label>Notes</label><textarea name="notes" rows="4" class="form-control"></textarea></div>
                        <button type="submit" class="btn btn--primary">Save client</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h5 mb-0">Client list</h3>
                        <form>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Search clients">
                        </form>
                    </div>
                    @forelse($clients as $client)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="font-weight-semibold">{{ $client->name }}</div>
                                    <div class="text-muted">{{ $client->company_name ?: 'No company assigned' }}</div>
                                    <div class="small text-muted">{{ $client->email ?: 'No email' }}{{ $client->phone ? ' • ' . $client->phone : '' }}</div>
                                </div>
                                <span class="badge badge-soft-info text-capitalize">{{ $client->status }}</span>
                            </div>
                            @if($client->notes)
                                <div class="small text-muted mt-2">{{ $client->notes }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="text-muted">No clients created yet.</div>
                    @endforelse
                    <div class="mt-3">{!! $clients->withQueryString()->links() !!}</div>
                </div>
            </div>
        </div>
    </div>
@endsection