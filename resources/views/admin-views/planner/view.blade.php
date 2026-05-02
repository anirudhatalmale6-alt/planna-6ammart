@extends('layouts.admin.app')

@section('title', 'Planner Details')

@section('content')
    <div class="content container-fluid">
        <div class="page-header d-flex justify-content-between align-items-center">
            <h1 class="page-header-title">Planner overview</h1>
            <a href="{{ route('admin.users.planner.edit', $planner) }}" class="btn btn--primary">Edit planner</a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-8">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="mb-3">{{ $planner->f_name }} {{ $planner->l_name }}</h3>
                        <div class="mb-2"><strong>Email:</strong> {{ $planner->email }}</div>
                        <div class="mb-2"><strong>Phone:</strong> {{ $planner->phone ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Company:</strong> {{ $planner->company_name ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Slug:</strong> {{ $planner->slug ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Address:</strong> {{ $planner->address ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Website:</strong> {{ $planner->website ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Specialties:</strong> {{ $planner->specialties ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Service areas:</strong> {{ $planner->service_areas ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Identity type:</strong> {{ $planner->identity_type ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Identity number:</strong> {{ $planner->identity_number ?: 'Not set' }}</div>
                        <div class="mb-2"><strong>Login type:</strong> <span class="text-capitalize">{{ $planner->login_medium }}</span></div>
                        <div class="mb-2"><strong>Onboarding:</strong> {{ $planner->onboarding_completed_at ? 'Completed' : 'Pending' }}</div>
                        <div class="mb-2"><strong>Linked customer:</strong> {{ $planner->user?->f_name ? $planner->user->f_name . ' ' . $planner->user->l_name : 'Not linked' }}</div>
                        <div class="mb-0"><strong>Bio:</strong> {{ $planner->bio ?: 'No bio added yet.' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="mb-3"><strong>Status:</strong> <span class="badge {{ $planner->status ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $planner->status ? 'Active' : 'Inactive' }}</span></div>
                        <div class="mb-3"><strong>Clients:</strong> {{ $planner->clients->count() }}</div>
                        <div class="mb-3"><strong>Events:</strong> {{ $planner->events->count() }}</div>
                        <div class="mb-3"><strong>Hire requests:</strong> {{ $planner->hireRequests->count() }}</div>
                        <div class="mb-3"><strong>Marketplace:</strong> {{ $planner->is_featured ? 'Featured' : 'Standard' }} • {{ number_format((float) $planner->rating, 1) }}/5</div>
                        <div class="mb-3"><strong>KYC:</strong> <span class="text-capitalize">{{ str_replace('_', ' ', $planner->kyc_status ?: 'not_submitted') }}</span></div>
                        <div class="mb-3"><strong>KYC submitted:</strong> {{ $planner->kyc_submitted_at ? \App\CentralLogics\Helpers::date_format($planner->kyc_submitted_at) : 'Never' }}</div>
                        <div class="mb-3"><strong>KYC verified:</strong> {{ $planner->kyc_verified_at ? \App\CentralLogics\Helpers::date_format($planner->kyc_verified_at) : 'Not verified' }}</div>
                        <div class="mb-3"><strong>Joined:</strong> {{ \App\CentralLogics\Helpers::date_format($planner->created_at) }}</div>
                        <div class="mb-0"><strong>Last login:</strong> {{ $planner->last_logged_in_at ? \App\CentralLogics\Helpers::date_format($planner->last_logged_in_at) : 'Never' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h4 class="mb-0">Clients</h4></div>
                    <div class="card-body">
                        @forelse($planner->clients as $client)
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <div>
                                    <div class="font-weight-semibold">{{ $client->name }}</div>
                                    <div class="text-muted font-size-sm">{{ $client->company_name ?: 'No company' }}</div>
                                </div>
                                <span class="badge badge-soft-info text-capitalize">{{ $client->status }}</span>
                            </div>
                        @empty
                            <div class="text-muted">No clients yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h4 class="mb-0">Events</h4></div>
                    <div class="card-body">
                        @forelse($planner->events as $event)
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <div>
                                    <div class="font-weight-semibold">{{ $event->title }}</div>
                                    <div class="text-muted font-size-sm">{{ $event->event_date ? $event->event_date->format('d M Y') : 'No date' }}</div>
                                </div>
                                <span class="badge badge-soft-secondary text-capitalize">{{ $event->status }}</span>
                            </div>
                        @empty
                            <div class="text-muted">No events yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header"><h4 class="mb-0">Marketplace requests</h4></div>
            <div class="card-body">
                @forelse($planner->hireRequests as $request)
                    <div class="border-bottom py-2">
                        <div class="font-weight-semibold">{{ $request->contact_name }} • {{ $request->event_title }}</div>
                        <div class="text-muted font-size-sm">{{ $request->contact_email }}{{ $request->budget_amount ? ' • N' . number_format((float) $request->budget_amount, 2) : '' }}</div>
                    </div>
                @empty
                    <div class="text-muted">No marketplace requests yet.</div>
                @endforelse
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header"><h4 class="mb-0">KYC documents</h4></div>
            <div class="card-body">
                @if(session('kyc_banner_message'))
                    <div class="alert alert-{{ session('kyc_banner_type', 'success') }} mb-3" role="alert">
                        <strong class="d-block mb-1">KYC review update</strong>
                        <span>{{ session('kyc_banner_message') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger mb-3" role="alert">
                        <strong class="d-block mb-1">KYC review could not be saved.</strong>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if($planner->kyc_notes)
                    <div class="alert alert-warning">{{ $planner->kyc_notes }}</div>
                @endif

                <form method="post" action="{{ route('admin.users.planner.kyc-review', $planner) }}" class="mb-4">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-8">
                            <label class="form-label">Admin review note</label>
                            <textarea name="kyc_notes" class="form-control" rows="3" placeholder="Add an approval note or explain why the KYC is being rejected.">{{ old('kyc_notes', $planner->kyc_notes) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label d-block">Review action</label>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" name="action" value="approved" class="btn btn--success mr-2" {{ empty($planner->kyc_documents) ? 'disabled' : '' }}>Approve KYC</button>
                                <button type="submit" name="action" value="rejected" class="btn btn--danger">Reject KYC</button>
                            </div>
                            @if(empty($planner->kyc_documents))
                                <small class="text-muted d-block mt-2">Approval is disabled until documents are uploaded.</small>
                            @endif
                        </div>
                    </div>
                </form>

                @forelse(($planner->kyc_documents ?? []) as $document)
                    @php($documentUrl = \Illuminate\Support\Str::startsWith($document, ['http://', 'https://']) ? $document : asset('public/storage/' . ltrim($document, '/')))
                    <div class="border-bottom py-2">
                        <a href="{{ $documentUrl }}" target="_blank" rel="noopener noreferrer">{{ basename($document) }}</a>
                    </div>
                @empty
                    <div class="text-muted">No KYC documents uploaded yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection