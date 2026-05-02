@extends('layouts.admin.app')

@section('title', $planner->exists ? 'Edit Planner' : 'Add Planner')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <h1 class="page-header-title">{{ $planner->exists ? 'Edit planner' : 'Add planner' }}</h1>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="post" enctype="multipart/form-data" action="{{ $planner->exists ? route('admin.users.planner.update', $planner) : route('admin.users.planner.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First name</label>
                            <input type="text" name="f_name" class="form-control" value="{{ old('f_name', $planner->f_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last name</label>
                            <input type="text" name="l_name" class="form-control" value="{{ old('l_name', $planner->l_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company name</label>
                            <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $planner->company_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Public slug</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', $planner->slug) }}" placeholder="e.g. flawless-events-by-ife">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Linked customer</label>
                            <select class="form-control" name="user_id">
                                <option value="">No linked customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ (string) old('user_id', $planner->user_id) === (string) $customer->id ? 'selected' : '' }}>
                                        {{ $customer->f_name }} {{ $customer->l_name }}{{ $customer->email ? ' - ' . $customer->email : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $planner->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $planner->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Website</label>
                            <input type="url" name="website" class="form-control" value="{{ old('website', $planner->website) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address', $planner->address) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Experience years</label>
                            <input type="number" min="0" max="60" name="experience_years" class="form-control" value="{{ old('experience_years', $planner->experience_years) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity type</label>
                            <input type="text" name="identity_type" class="form-control" value="{{ old('identity_type', $planner->identity_type) }}" placeholder="Passport, National ID, CAC certificate">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity number</label>
                            <input type="text" name="identity_number" class="form-control" value="{{ old('identity_number', $planner->identity_number) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rating</label>
                            <input type="number" min="0" max="5" step="0.1" name="rating" class="form-control" value="{{ old('rating', $planner->rating) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">KYC status</label>
                            <select name="kyc_status" class="form-control">
                                @php($kycStatus = old('kyc_status', $planner->kyc_status ?: 'not_submitted'))
                                <option value="not_submitted" {{ $kycStatus === 'not_submitted' ? 'selected' : '' }}>Not submitted</option>
                                <option value="pending" {{ $kycStatus === 'pending' ? 'selected' : '' }}>Pending review</option>
                                <option value="approved" {{ $kycStatus === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ $kycStatus === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Specialties</label>
                            <input type="text" name="specialties" class="form-control" value="{{ old('specialties', $planner->specialties) }}" placeholder="Weddings, Product launches, Conferences">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Service areas</label>
                            <input type="text" name="service_areas" class="form-control" value="{{ old('service_areas', $planner->service_areas) }}" placeholder="Lagos, Abuja, Enugu">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Profile image URL</label>
                            <input type="url" name="profile_image" class="form-control" value="{{ old('profile_image', $planner->profile_image) }}" placeholder="https://example.com/planner.jpg">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Bio</label>
                            <textarea name="bio" class="form-control" rows="4">{{ old('bio', $planner->bio) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">KYC review notes</label>
                            <textarea name="kyc_notes" class="form-control" rows="3" placeholder="Internal review notes or rejection reason">{{ old('kyc_notes', $planner->kyc_notes) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Upload KYC documents</label>
                            <input type="file" name="kyc_documents[]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            <small class="text-muted d-block mt-2">Accepted: JPG, PNG, PDF, DOC, DOCX.</small>
                        </div>
                        @if(!empty($planner->kyc_documents))
                            <div class="col-12">
                                <label class="form-label d-block">Existing KYC documents</label>
                                @foreach($planner->kyc_documents as $document)
                                    @php($documentUrl = \Illuminate\Support\Str::startsWith($document, ['http://', 'https://']) ? $document : asset('public/storage/' . ltrim($document, '/')))
                                    <div class="d-flex align-items-center justify-content-between border rounded px-3 py-2 mb-2">
                                        <a href="{{ $documentUrl }}" target="_blank" rel="noopener noreferrer">{{ basename($document) }}</a>
                                        <label class="mb-0 d-flex align-items-center gap-2">
                                            <input type="checkbox" name="delete_kyc_documents[]" value="{{ $document }}">
                                            <span class="ml-2">Remove</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <div class="col-md-6">
                            <label class="form-label">Password {{ $planner->exists ? '(leave blank to keep current password)' : '' }}</label>
                            <input type="password" name="password" class="form-control" {{ $planner->exists ? '' : 'required' }}>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Confirm password</label>
                            <input type="password" name="password_confirmation" class="form-control" {{ $planner->exists ? '' : 'required' }}>
                        </div>
                        <div class="col-12">
                            <label class="toggle-switch toggle-switch-sm" for="planner-status">
                                <input type="checkbox" class="toggle-switch-input" id="planner-status" name="status" value="1" {{ old('status', $planner->exists ? $planner->status : 1) ? 'checked' : '' }}>
                                <span class="toggle-switch-label">
                                    <span class="toggle-switch-indicator"></span>
                                </span>
                                <span class="ml-3">Active planner</span>
                            </label>
                        </div>
                        <div class="col-12">
                            <label class="toggle-switch toggle-switch-sm" for="planner-featured">
                                <input type="checkbox" class="toggle-switch-input" id="planner-featured" name="is_featured" value="1" {{ old('is_featured', $planner->is_featured) ? 'checked' : '' }}>
                                <span class="toggle-switch-label">
                                    <span class="toggle-switch-indicator"></span>
                                </span>
                                <span class="ml-3">Featured on public marketplace</span>
                            </label>
                        </div>
                    </div>
                    <div class="btn--container justify-content-end mt-4">
                        <a href="{{ route('admin.users.planner.list') }}" class="btn btn--reset">Cancel</a>
                        <button type="submit" class="btn btn--primary">{{ $planner->exists ? 'Update planner' : 'Create planner' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection