@extends('layouts.admin.app')

@section('title', 'Event Vendor Catalog')

@section('content')
    <div class="content container-fluid">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <h1 class="page-header-title mb-0">
                <span class="page-header-icon"><i class="tio-briefcase-outlined"></i></span>
                <span>Event vendor catalog</span>
            </h1>
            <a href="{{ route('admin.users.event-service-vendor.create') }}" class="btn btn--primary">Add catalog vendor</a>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by name, category, email, phone or location">
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" name="category">
                            <option value="">All categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" name="status">
                            <option value="">All statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex justify-content-end gap-2">
                        <button class="btn btn--primary" type="submit">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-0 py-3">
                <h3 class="mb-0">Catalog vendors <span class="badge badge-soft-dark ml-2">{{ $vendors->total() }}</span></h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Vendor</th>
                                <th>Category</th>
                                <th>Budget range</th>
                                <th>Linked existing vendor</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vendors as $key => $vendor)
                                <tr>
                                    <td>{{ $vendors->firstItem() + $key }}</td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $vendor->vendor_name }}</div>
                                        <div class="text-muted font-size-sm">{{ $vendor->service_location ?: 'Location not set' }}</div>
                                        <div class="text-muted font-size-sm">{{ $vendor->contact_email ?: ($vendor->contact_phone ?: 'No contact added') }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $vendor->service_category_label }}</div>
                                        <div class="text-muted font-size-sm">{{ number_format((float) $vendor->rating, 1) }}/5.0</div>
                                    </td>
                                    <td>{{ $vendor->price_range_label }}</td>
                                    <td>
                                        @if($vendor->vendor)
                                            <div>{{ $vendor->vendor->f_name }} {{ $vendor->vendor->l_name }}</div>
                                            <div class="text-muted font-size-sm">{{ $vendor->vendor->store?->name ?: 'No store linked yet' }}</div>
                                        @else
                                            <span class="text-muted">Standalone catalog vendor</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $vendor->is_featured ? 'badge-soft-warning' : 'badge-soft-secondary' }}">{{ $vendor->is_featured ? 'Featured' : 'Standard' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $vendor->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $vendor->is_active ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td>
                                        <div class="btn--container justify-content-end">
                                            <a class="btn action-btn btn--warning" href="{{ route('admin.users.event-service-vendor.view', $vendor) }}"><i class="tio-visible-outlined"></i></a>
                                            <a class="btn action-btn btn--primary" href="{{ route('admin.users.event-service-vendor.edit', $vendor) }}"><i class="tio-edit"></i></a>
                                            <a class="btn action-btn {{ $vendor->is_active ? 'btn--danger' : 'btn--success' }}" href="{{ route('admin.users.event-service-vendor.status', [$vendor, $vendor->is_active ? 0 : 1]) }}">
                                                <i class="{{ $vendor->is_active ? 'tio-lock-outlined' : 'tio-checkmark-circle' }}"></i>
                                            </a>
                                            <form method="post" action="{{ route('admin.users.event-service-vendor.delete', $vendor) }}" onsubmit="return confirm('Delete this catalog vendor?')">
                                                @csrf
                                                <button type="submit" class="btn action-btn btn--danger"><i class="tio-delete"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">No catalog vendors found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="page-area">
                {!! $vendors->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection