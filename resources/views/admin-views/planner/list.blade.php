@extends('layouts.admin.app')

@section('title', 'Planner List')

@section('content')
    <div class="content container-fluid">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <h1 class="page-header-title mb-0">
                <span class="page-header-icon"><i class="tio-calendar-week"></i></span>
                <span>Planner management</span>
            </h1>
            <a href="{{ route('admin.users.planner.create') }}" class="btn btn--primary">Add planner</a>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by name, company, email or phone">
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" name="status">
                            <option value="">All statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex justify-content-end gap-2">
                        <button class="btn btn--primary" type="submit">Filter</button>
                        @if(request()->query())
                            <a href="{{ route('admin.users.planner.list') }}" class="btn btn--reset">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-0 py-3">
                <h3 class="mb-0">Planners <span class="badge badge-soft-dark ml-2">{{ $planners->total() }}</span></h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Company</th>
                                <th>Contact</th>
                                <th>Linked customer</th>
                                <th>Login type</th>
                                <th>Marketplace</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($planners as $key => $planner)
                                <tr>
                                    <td>{{ $planners->firstItem() + $key }}</td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $planner->f_name }} {{ $planner->l_name }}</div>
                                        <div class="text-muted font-size-sm">Joined {{ \App\CentralLogics\Helpers::date_format($planner->created_at) }}</div>
                                    </td>
                                    <td>{{ $planner->company_name ?: 'Not set' }}</td>
                                    <td>
                                        <div>{{ $planner->email }}</div>
                                        <div class="text-muted">{{ $planner->phone ?: 'No phone' }}</div>
                                    </td>
                                    <td>{{ $planner->user?->f_name ? $planner->user->f_name . ' ' . $planner->user->l_name : 'Not linked' }}</td>
                                    <td class="text-capitalize">{{ $planner->login_medium }}</td>
                                    <td>
                                        <div>{{ $planner->slug ?: 'No slug' }}</div>
                                        <div class="text-muted font-size-sm">{{ $planner->is_featured ? 'Featured' : 'Standard' }} • {{ number_format((float) $planner->rating, 1) }}/5</div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $planner->status ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $planner->status ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td>
                                        <div class="btn--container justify-content-end">
                                            <a class="btn action-btn btn--warning" href="{{ route('admin.users.planner.view', $planner) }}"><i class="tio-visible-outlined"></i></a>
                                            <a class="btn action-btn btn--primary" href="{{ route('admin.users.planner.edit', $planner) }}"><i class="tio-edit"></i></a>
                                            <a class="btn action-btn {{ $planner->status ? 'btn--danger' : 'btn--success' }}" href="{{ route('admin.users.planner.status', [$planner, $planner->status ? 0 : 1]) }}">
                                                <i class="{{ $planner->status ? 'tio-lock-outlined' : 'tio-checkmark-circle' }}"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">No planners found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="page-area">
                {!! $planners->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection