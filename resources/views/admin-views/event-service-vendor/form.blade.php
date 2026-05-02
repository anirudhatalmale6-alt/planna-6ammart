@extends('layouts.admin.app')

@section('title', $catalogVendor->exists ? 'Edit Event Vendor' : 'Add Event Vendor')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <h1 class="page-header-title">{{ $catalogVendor->exists ? 'Edit event vendor catalog entry' : 'Add event vendor catalog entry' }}</h1>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ $catalogVendor->exists ? route('admin.users.event-service-vendor.update', $catalogVendor) : route('admin.users.event-service-vendor.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select class="form-control" name="event_service_category_id" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (string) old('event_service_category_id', $catalogVendor->event_service_category_id) === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Linked existing vendor</label>
                            <select class="form-control" name="vendor_id">
                                <option value="">Standalone catalog vendor</option>
                                @foreach($existingVendors as $existingVendor)
                                    <option value="{{ $existingVendor->id }}" {{ (string) old('vendor_id', $catalogVendor->vendor_id) === (string) $existingVendor->id ? 'selected' : '' }}>
                                        {{ $existingVendor->f_name }} {{ $existingVendor->l_name }}{{ $existingVendor->store?->name ? ' - ' . $existingVendor->store->name : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Display name</label>
                            <input type="text" name="vendor_name" class="form-control" value="{{ old('vendor_name', $catalogVendor->vendor_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Service location</label>
                            <input type="text" name="service_location" class="form-control" value="{{ old('service_location', $catalogVendor->service_location) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact email</label>
                            <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $catalogVendor->contact_email) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact phone</label>
                            <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $catalogVendor->contact_phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Minimum budget (NGN)</label>
                            <input type="number" name="minimum_price" step="0.01" min="0" class="form-control" value="{{ old('minimum_price', $catalogVendor->minimum_price) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Maximum budget (NGN)</label>
                            <input type="number" name="maximum_price" step="0.01" min="0" class="form-control" value="{{ old('maximum_price', $catalogVendor->maximum_price) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rating</label>
                            <input type="number" name="rating" step="0.1" min="0" max="5" class="form-control" value="{{ old('rating', $catalogVendor->rating ?: 4.2) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Short description</label>
                            <textarea name="short_description" rows="4" class="form-control">{{ old('short_description', $catalogVendor->short_description) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="toggle-switch toggle-switch-sm" for="event-vendor-active">
                                <input type="checkbox" class="toggle-switch-input" id="event-vendor-active" name="is_active" value="1" {{ old('is_active', $catalogVendor->exists ? $catalogVendor->is_active : 1) ? 'checked' : '' }}>
                                <span class="toggle-switch-label"><span class="toggle-switch-indicator"></span></span>
                                <span class="ml-3">Active in budget recommendations</span>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <label class="toggle-switch toggle-switch-sm" for="event-vendor-featured">
                                <input type="checkbox" class="toggle-switch-input" id="event-vendor-featured" name="is_featured" value="1" {{ old('is_featured', $catalogVendor->is_featured) ? 'checked' : '' }}>
                                <span class="toggle-switch-label"><span class="toggle-switch-indicator"></span></span>
                                <span class="ml-3">Featured vendor</span>
                            </label>
                        </div>
                    </div>

                    <div class="btn--container justify-content-end mt-4">
                        <a href="{{ route('admin.users.event-service-vendor.list') }}" class="btn btn--reset">Cancel</a>
                        <button type="submit" class="btn btn--primary">{{ $catalogVendor->exists ? 'Update catalog vendor' : 'Create catalog vendor' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection