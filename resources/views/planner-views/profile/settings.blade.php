@extends('layouts.planner.app')

@section('title', 'Planner Settings')

@section('content')
    <div class="planner-topbar">
        <div>
            <h1 class="h3 mb-1">Planner settings</h1>
            <p class="text-muted mb-0">Manage your planner profile and business information.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    <div class="card planner-card">
        <div class="card-body p-4">
            <form method="post" action="{{ route('planner.profile.update-settings') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">First name</label><input type="text" class="form-control" name="f_name" value="{{ old('f_name', $planner->f_name) }}" required></div>
                    <div class="col-md-6"><label class="form-label">Last name</label><input type="text" class="form-control" name="l_name" value="{{ old('l_name', $planner->l_name) }}"></div>
                    <div class="col-md-6"><label class="form-label">Company name</label><input type="text" class="form-control" name="company_name" value="{{ old('company_name', $planner->company_name) }}"></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="{{ old('email', $planner->email) }}" required></div>
                    <div class="col-md-6"><label class="form-label">Phone</label><input type="text" class="form-control" name="phone" value="{{ old('phone', $planner->phone) }}" required></div>
                    <div class="col-md-6"><label class="form-label">Website</label><input type="url" class="form-control" name="website" value="{{ old('website', $planner->website) }}"></div>
                    <div class="col-md-6"><label class="form-label">Instagram URL</label><input type="url" class="form-control" name="instagram_url" value="{{ old('instagram_url', $planner->instagram_url) }}" placeholder="https://instagram.com/yourhandle"></div>
                    <div class="col-md-6"><label class="form-label">Facebook URL</label><input type="url" class="form-control" name="facebook_url" value="{{ old('facebook_url', $planner->facebook_url) }}" placeholder="https://facebook.com/yourpage"></div>
                    <div class="col-md-6"><label class="form-label">TikTok URL</label><input type="url" class="form-control" name="tiktok_url" value="{{ old('tiktok_url', $planner->tiktok_url) }}" placeholder="https://tiktok.com/@yourhandle"></div>
                    <div class="col-md-6"><label class="form-label">YouTube URL</label><input type="url" class="form-control" name="youtube_url" value="{{ old('youtube_url', $planner->youtube_url) }}" placeholder="https://youtube.com/@yourchannel"></div>
                    <div class="col-md-6"><label class="form-label">LinkedIn URL</label><input type="url" class="form-control" name="linkedin_url" value="{{ old('linkedin_url', $planner->linkedin_url) }}" placeholder="https://linkedin.com/in/yourprofile"></div>
                    <div class="col-md-6"><label class="form-label">Address</label><input type="text" class="form-control" name="address" value="{{ old('address', $planner->address) }}"></div>
                    <div class="col-md-6"><label class="form-label">Experience years</label><input type="number" min="0" max="60" class="form-control" name="experience_years" value="{{ old('experience_years', $planner->experience_years) }}"></div>
                    <div class="col-md-6"><label class="form-label">Public profile slug</label><input type="text" class="form-control" name="slug" value="{{ old('slug', $planner->slug) }}" placeholder="e.g. luxury-weddings-lagos"></div>
                    <div class="col-md-6"><label class="form-label">Profile image URL</label><input type="url" class="form-control" name="profile_image" value="{{ old('profile_image', $planner->profile_image) }}" placeholder="https://example.com/profile.jpg"></div>
                    <div class="col-md-6"><label class="form-label">Cover image URL</label><input type="url" class="form-control" name="cover_image" value="{{ old('cover_image', $planner->cover_image) }}" placeholder="https://example.com/cover.jpg"></div>
                    <div class="col-md-6"><label class="form-label">Specialties</label><input type="text" class="form-control" name="specialties" value="{{ old('specialties', $planner->specialties) }}" placeholder="Weddings, Conferences, Luxury dinners"></div>
                    <div class="col-md-6"><label class="form-label">Service areas</label><input type="text" class="form-control" name="service_areas" value="{{ old('service_areas', $planner->service_areas) }}" placeholder="Lagos, Abuja, Ibadan"></div>
                    <div class="col-12"><label class="form-label">Bio</label><textarea class="form-control" rows="5" name="bio">{{ old('bio', $planner->bio) }}</textarea></div>
                </div>
                <button type="submit" class="btn btn--primary mt-4">Save settings</button>
            </form>
        </div>
    </div>

    <div class="card planner-card mt-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-3">
                <div>
                    <h2 class="h4 mb-1">Gallery showcase</h2>
                    <p class="text-muted mb-0">Upload images and videos from past work so clients can review your style, staging, and delivery quality.</p>
                </div>
                <span class="badge badge-soft-info px-3 py-2">{{ $planner->portfolios->count() }} items</span>
            </div>

            <form method="post" enctype="multipart/form-data" action="{{ route('planner.profile.portfolio.store') }}">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label class="form-label">Media files</label>
                        <input type="file" class="form-control" name="media[]" accept=".jpg,.jpeg,.png,.webp,.mp4,.mov,.avi,.webm" multiple required>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" name="description" placeholder="Luxury wedding reveal, product launch stage design, private dinner decor...">
                    </div>
                    <div class="col-lg-2 d-grid">
                        <button type="submit" class="btn btn--primary">Upload</button>
                    </div>
                </div>
            </form>

            @if($planner->portfolios->isNotEmpty())
                <div class="row g-3 mt-3">
                    @foreach($planner->portfolios as $portfolio)
                        <div class="col-md-6 col-xl-4">
                            <div class="border rounded-4 overflow-hidden h-100 bg-light">
                                @if($portfolio->is_video)
                                    <video src="{{ $portfolio->media_full_url }}" controls style="width:100%; height:220px; object-fit:cover;"></video>
                                @else
                                    <img src="{{ $portfolio->media_full_url }}" alt="Planner portfolio item" style="width:100%; height:220px; object-fit:cover;">
                                @endif
                                <div class="p-3">
                                    <div class="small text-muted mb-3">{{ $portfolio->description ?: 'Portfolio highlight' }}</div>
                                    <form method="post" action="{{ route('planner.profile.portfolio.destroy', $portfolio) }}" onsubmit="return confirm('Remove this portfolio item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="card planner-card mt-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h2 class="h4 mb-1">KYC verification</h2>
                    <p class="text-muted mb-0">Submit your identity details and documents for marketplace verification.</p>
                </div>
                @php($status = $planner->kyc_status ?: 'not_submitted')
                <span class="badge badge-soft-{{ $status === 'approved' ? 'success' : ($status === 'rejected' ? 'danger' : ($status === 'pending' ? 'warning' : 'secondary')) }} text-capitalize">
                    {{ str_replace('_', ' ', $status) }}
                </span>
            </div>

            @if($planner->kyc_notes)
                <div class="alert alert-warning">{{ $planner->kyc_notes }}</div>
            @endif

            <form method="post" enctype="multipart/form-data" action="{{ route('planner.profile.kyc.submit') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Identity type</label>
                        <input type="text" class="form-control" name="identity_type" value="{{ old('identity_type', $planner->identity_type) }}" placeholder="Passport, National ID, CAC certificate" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Identity number</label>
                        <input type="text" class="form-control" name="identity_number" value="{{ old('identity_number', $planner->identity_number) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Upload KYC documents</label>
                        <input type="file" class="form-control" name="kyc_documents[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                        <small class="text-muted d-block mt-2">Accepted: JPG, PNG, PDF, DOC, DOCX.</small>
                    </div>
                    @if(!empty($planner->kyc_documents))
                        <div class="col-12">
                            <label class="form-label d-block">Current documents</label>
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
                    <div class="col-md-6 text-muted small">
                        Submitted: {{ $planner->kyc_submitted_at ? $planner->kyc_submitted_at->format('d M Y, h:i A') : 'Not submitted yet' }}
                    </div>
                    <div class="col-md-6 text-muted small">
                        Verified: {{ $planner->kyc_verified_at ? $planner->kyc_verified_at->format('d M Y, h:i A') : 'Not verified yet' }}
                    </div>
                </div>
                <button type="submit" class="btn btn--primary mt-4">Submit KYC</button>
            </form>
        </div>
    </div>
@endsection