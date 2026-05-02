@extends('layouts.admin.app')

@section('title', $category->exists ? 'Edit Service Category' : 'Add Service Category')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <h1 class="page-header-title">{{ $category->exists ? 'Edit service category' : 'Add service category' }}</h1>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ $category->exists ? route('admin.users.event-service-category.update', $category) : route('admin.users.event-service-category.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sort order</label>
                            <input type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $category->sort_order) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="4" class="form-control">{{ old('description', $category->description) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="toggle-switch toggle-switch-sm" for="category-active">
                                <input type="checkbox" class="toggle-switch-input" id="category-active" name="is_active" value="1" {{ old('is_active', $category->exists ? $category->is_active : 1) ? 'checked' : '' }}>
                                <span class="toggle-switch-label"><span class="toggle-switch-indicator"></span></span>
                                <span class="ml-3">Active</span>
                            </label>
                        </div>
                    </div>

                    <div class="btn--container justify-content-end mt-4">
                        <a href="{{ route('admin.users.event-service-category.list') }}" class="btn btn--reset">Cancel</a>
                        <button type="submit" class="btn btn--primary">{{ $category->exists ? 'Update category' : 'Create category' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection