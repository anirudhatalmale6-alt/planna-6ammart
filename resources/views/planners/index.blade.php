@extends('layouts.landing.app')

@section('title', 'Find Event Planners')

@section('content')
    <section class="pt-4 pt-md-5 pb-5" style="background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);">
        <div class="container">
            {{-- Hero Header --}}
            <div class="text-center text-md-start mb-4 mb-md-5">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(0,213,113,0.1); color: #00d571; font-weight: 600;">Planner Marketplace</span>
                <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.5px;">Find Event Planners</h1>
                <p class="text-muted lead mb-0 d-none d-md-block">Book professional planners for weddings, corporate events, and private celebrations.</p>
            </div>

            {{-- Search & Filters --}}
            <div class="card border-0 rounded-4 mb-4 mb-md-5" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                <div class="card-body p-3 p-md-4">
                    <form method="get">
                        <input type="hidden" name="latitude" id="planner-latitude" value="{{ request('latitude') }}">
                        <input type="hidden" name="longitude" id="planner-longitude" value="{{ request('longitude') }}">
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md-4">
                                <label class="form-label small fw-semibold text-muted">Search</label>
                                <div class="position-relative">
                                    <svg class="position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%);" width="18" height="18" fill="#adb5bd" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
                                    <input type="text" name="search" class="form-control border-0 rounded-3 ps-5" style="background: #f8f9fa; height: 48px;" value="{{ request('search') }}" placeholder="Planner name, specialty...">
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label small fw-semibold text-muted">Specialty</label>
                                <select name="specialty" class="form-select border-0 rounded-3" style="background: #f8f9fa; height: 48px;">
                                    <option value="">All</option>
                                    @foreach($specialties as $specialty)
                                        <option value="{{ $specialty }}" {{ request('specialty') === $specialty ? 'selected' : '' }}>{{ $specialty }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label small fw-semibold text-muted">Min Rating</label>
                                <select name="min_rating" class="form-select border-0 rounded-3" style="background: #f8f9fa; height: 48px;">
                                    <option value="">Any</option>
                                    @foreach([4.5, 4.0, 3.5, 3.0] as $ratingOption)
                                        <option value="{{ $ratingOption }}" {{ (string) request('min_rating') === (string) $ratingOption ? 'selected' : '' }}>{{ number_format($ratingOption, 1) }}+</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn--primary flex-grow-1 rounded-3" style="height: 48px;">Search</button>
                                    <button type="button" class="btn btn-outline-success rounded-3" id="planner-use-location" style="height: 48px;" title="Use my location">
                                        <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                    </button>
                                    @if(request()->query())
                                        <a href="{{ route('planners.index') }}" class="btn btn-outline-secondary rounded-3" style="height: 48px;">Reset</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Nearby Results --}}
            @if($nearbyContext)
                <div class="card border-0 rounded-4 mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge rounded-pill" style="background: rgba(0,213,113,0.1); color: #00d571;">Nearby</span>
                            <span class="small text-muted">
                                @if($nearbyContext['mode'] === 'coordinates')
                                    Within {{ $nearbyContext['radius_km'] }} km
                                @else
                                    Near {{ $nearbyContext['location'] }}
                                @endif
                            </span>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold small mb-2">Planners</h6>
                                @forelse($nearbyPlanners as $np)
                                    <a href="{{ route('planners.show', $np->slug) }}" class="d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none text-dark mb-2" style="background: #f8f9fa; transition: background 0.2s;" onmouseover="this.style.background='#e9ecef'" onmouseout="this.style.background='#f8f9fa'">
                                        <img src="{{ $np->profile_image_url }}" class="rounded-circle flex-shrink-0" style="width:40px; height:40px; object-fit:cover;">
                                        <div class="flex-grow-1 min-width-0">
                                            <div class="fw-semibold small text-truncate">{{ $np->display_name }}</div>
                                            <div class="text-muted" style="font-size: 12px;">{{ $np->service_areas ?: 'Flexible' }}</div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="small fw-semibold">{{ number_format((float) $np->rating, 1) }} <svg width="10" height="10" fill="#f59e0b" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg></div>
                                            @if(isset($np->distance_km))
                                                <div class="small text-muted" style="font-size: 11px;">{{ number_format((float) $np->distance_km, 1) }} km</div>
                                            @endif
                                        </div>
                                    </a>
                                @empty
                                    <div class="small text-muted">No nearby planners</div>
                                @endforelse
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold small mb-2">Vendors</h6>
                                @forelse($nearbyVendors as $nv)
                                    <a href="{{ route('vendors.show', $nv->slug) }}" class="d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none text-dark mb-2" style="background: #f8f9fa; transition: background 0.2s;" onmouseover="this.style.background='#e9ecef'" onmouseout="this.style.background='#f8f9fa'">
                                        <img src="{{ $nv->public_profile_image_url }}" class="rounded-circle flex-shrink-0" style="width:40px; height:40px; object-fit:cover;">
                                        <div class="flex-grow-1 min-width-0">
                                            <div class="fw-semibold small text-truncate">{{ $nv->vendor_name }}</div>
                                            <div class="text-muted" style="font-size: 12px;">{{ $nv->service_category_label }}</div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="small fw-semibold">{{ number_format((float) $nv->rating, 1) }} <svg width="10" height="10" fill="#f59e0b" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg></div>
                                            @if(isset($nv->distance_km))
                                                <div class="small text-muted" style="font-size: 11px;">{{ number_format((float) $nv->distance_km, 1) }} km</div>
                                            @endif
                                        </div>
                                    </a>
                                @empty
                                    <div class="small text-muted">No nearby vendors</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Planner Grid --}}
            <div class="row g-3 g-md-4">
                @forelse($planners as $planner)
                    <div class="col-12 col-sm-6 col-xl-4">
                        <div class="card border-0 rounded-4 h-100 overflow-hidden" style="box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='';this.style.boxShadow='0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04)';">
                            <div class="p-3 d-flex align-items-center gap-3 border-bottom" style="background: linear-gradient(135deg, rgba(0,213,113,0.06), rgba(255,255,255,0.95));">
                                <img src="{{ $planner->profile_image_url }}" alt="{{ $planner->display_name }}" class="rounded-circle border-2 border-white shadow-sm" style="width:56px; height:56px; object-fit:cover;">
                                <div class="min-width-0 flex-grow-1">
                                    <div class="d-flex flex-wrap gap-1 mb-1">
                                        @if($planner->is_featured)
                                            <span class="badge rounded-pill" style="background: #00d571; font-size: 9px;">FEATURED</span>
                                        @endif
                                    </div>
                                    <h3 class="h6 fw-bold mb-0 text-truncate">{{ $planner->display_name }}</h3>
                                    <div class="small text-muted text-truncate">{{ $planner->experience_years }} yrs experience</div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="d-flex align-items-center gap-1">
                                        <svg width="12" height="12" fill="#f59e0b" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="small fw-semibold">{{ number_format((float) $planner->rating, 1) }}</span>
                                    </div>
                                    <div class="small text-muted" style="font-size: 11px;">{{ $planner->reviews_count }} reviews</div>
                                </div>
                            </div>
                            <div class="card-body p-3 d-flex flex-column">
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    @foreach(array_slice($planner->specialties_list, 0, 3) as $specialty)
                                        <span class="badge rounded-pill bg-light text-dark border" style="font-size: 10px; font-weight: 500;">{{ $specialty }}</span>
                                    @endforeach
                                </div>
                                <p class="text-muted small mb-2" style="line-height: 1.5;">{{ \Illuminate\Support\Str::limit($planner->bio ?: 'Professional event planner ready to bring your vision to life.', 110) }}</p>
                                <div class="d-flex align-items-center gap-2 mb-3 small text-muted">
                                    <svg width="14" height="14" fill="#adb5bd" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                    {{ $planner->service_areas ?: 'Available on request' }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-auto gap-2">
                                    <span class="small text-muted">{{ $planner->events_count }} events</span>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('planners.show', $planner->slug) }}" class="btn btn-outline-secondary btn-sm rounded-3">Profile</a>
                                        <a href="{{ route('planners.hire.create', $planner->slug) }}" class="btn btn--primary btn-sm rounded-3">Hire</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <svg width="80" height="80" fill="#dee2e6" viewBox="0 0 20 20" class="mb-3"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
                            <h3 class="h5 fw-bold text-muted">No planners found</h3>
                            <p class="text-muted">Try adjusting your search or filters</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $planners->withQueryString()->links() }}
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var button = document.getElementById('planner-use-location');
            var latitudeInput = document.getElementById('planner-latitude');
            var longitudeInput = document.getElementById('planner-longitude');
            if (!button || !latitudeInput || !longitudeInput || !navigator.geolocation) return;
            button.addEventListener('click', function () {
                button.disabled = true;
                button.innerHTML = '<svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20" class="animate-spin"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/></svg>';
                navigator.geolocation.getCurrentPosition(function (position) {
                    latitudeInput.value = position.coords.latitude.toFixed(6);
                    longitudeInput.value = position.coords.longitude.toFixed(6);
                    button.form.submit();
                }, function () {
                    button.disabled = false;
                    button.innerHTML = '<svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>';
                }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 300000 });
            });
        });
    </script>
@endsection
