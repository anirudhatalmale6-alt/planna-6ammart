@extends('layouts.planner.app')

@section('title', 'Planner Onboarding')

@section('content')
    <div class="planner-topbar">
        <div>
            <h1 class="h3 mb-1">Complete your planner setup</h1>
            <p class="text-muted mb-0">Finish your profile before accessing client and event workspaces.</p>
        </div>
    </div>

    <div class="card planner-card">
        <div class="card-body p-4">
            <form method="post" action="{{ route('planner.profile.complete-onboarding') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Company name</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $planner->company_name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone number</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $planner->phone) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $planner->address) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Website</label>
                        <input type="url" name="website" class="form-control" value="{{ old('website', $planner->website) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Instagram URL</label>
                        <input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url', $planner->instagram_url) }}" placeholder="https://instagram.com/yourhandle">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Facebook URL</label>
                        <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $planner->facebook_url) }}" placeholder="https://facebook.com/yourpage">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">TikTok URL</label>
                        <input type="url" name="tiktok_url" class="form-control" value="{{ old('tiktok_url', $planner->tiktok_url) }}" placeholder="https://tiktok.com/@yourhandle">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">YouTube URL</label>
                        <input type="url" name="youtube_url" class="form-control" value="{{ old('youtube_url', $planner->youtube_url) }}" placeholder="https://youtube.com/@yourchannel">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $planner->linkedin_url) }}" placeholder="https://linkedin.com/in/yourprofile">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Years of experience</label>
                        <input type="number" min="0" max="60" name="experience_years" class="form-control" value="{{ old('experience_years', $planner->experience_years) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Public profile slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug', $planner->slug) }}" placeholder="e.g. luxe-events-by-ada">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Specialties</label>
                        <input type="text" name="specialties" class="form-control" value="{{ old('specialties', $planner->specialties) }}" placeholder="Weddings, Corporate events, Private parties">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Service areas</label>
                        <input type="text" name="service_areas" class="form-control" value="{{ old('service_areas', $planner->service_areas) }}" placeholder="Lagos, Abuja, Port Harcourt">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Profile image URL</label>
                        <input type="url" name="profile_image" class="form-control" value="{{ old('profile_image', $planner->profile_image) }}" placeholder="https://example.com/images/planner.jpg">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Cover image URL</label>
                        <input type="url" name="cover_image" class="form-control" value="{{ old('cover_image', $planner->cover_image) }}" placeholder="https://example.com/images/planner-cover.jpg">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" class="form-control" rows="5">{{ old('bio', $planner->bio) }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-light border mb-0">After onboarding, use Planner Settings to upload your work gallery with images and videos clients can see on your public planner page.</div>
                    </div>
                </div>
                <button type="submit" class="btn btn--primary mt-4">Finish onboarding</button>
            </form>
        </div>
    </div>
@endsection