@extends('layouts.admin.app')

@section('title', 'Service Categories')

@section('content')
    <div class="content container-fluid">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <h1 class="page-header-title mb-0">
                <span class="page-header-icon"><i class="tio-layers"></i></span>
                <span>Service categories</span>
            </h1>
            <a href="{{ route('admin.users.event-service-category.create') }}" class="btn btn--primary">Add category</a>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search by name, slug, or description">
                    </div>
                    <div class="col-md-2 d-flex justify-content-end">
                        <button class="btn btn--primary" type="submit">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-0 py-3">
                <h3 class="mb-0">Categories <span class="badge badge-soft-dark ml-2">{{ $categories->total() }}</span></h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Vendors</th>
                                <th>Tasks</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $key => $category)
                                <tr>
                                    <td>{{ $categories->firstItem() + $key }}</td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $category->name }}</div>
                                        <div class="text-muted font-size-sm">{{ $category->description ?: 'No description added yet.' }}</div>
                                    </td>
                                    <td>{{ $category->slug }}</td>
                                    <td>{{ $category->vendors_count }}</td>
                                    <td>{{ $category->tasks_count }}</td>
                                    <td>
                                        <span class="badge {{ $category->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                    <td>
                                        <div class="btn--container justify-content-end">
                                            <a class="btn action-btn btn--primary" href="{{ route('admin.users.event-service-category.edit', $category) }}"><i class="tio-edit"></i></a>
                                            <a class="btn action-btn {{ $category->is_active ? 'btn--danger' : 'btn--success' }}" href="{{ route('admin.users.event-service-category.status', [$category, $category->is_active ? 0 : 1]) }}">
                                                <i class="{{ $category->is_active ? 'tio-lock-outlined' : 'tio-checkmark-circle' }}"></i>
                                            </a>
                                            <form method="post" action="{{ route('admin.users.event-service-category.delete', $category) }}" onsubmit="return confirm('Delete this category?')">
                                                @csrf
                                                <button type="submit" class="btn action-btn btn--danger"><i class="tio-delete"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">No service categories found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="page-area">
                {!! $categories->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection