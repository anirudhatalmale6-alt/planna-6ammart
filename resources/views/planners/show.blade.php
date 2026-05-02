@extends('layouts.landing.app')

@section('title', $planner->display_name)

@section('content')
    <section class="pt-4 pt-md-5 pb-5" style="background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);">
        <div class="container">
            @if(session('planner_hire_success'))
                <div class="alert alert-success rounded-3 mb-4">{{ session('planner_hire_success') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success rounded-3 mb-4">{{ session('success') }}</div>
            @endif

            <div class="row g-4">
                <div class="col-lg-8">
                    {{-- Hero with Cover --}}
                    <div class="card border-0 rounded-4 overflow-hidden mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                        <div class="position-relative" style="height: 180px; background: linear-gradient(135deg, rgba(0,213,113,0.2), rgba(52,221,142,0.1)), url('{{ $planner->cover_image_url }}') center/cover;">
                            <div class="position-absolute bottom-0 start-0 w-100 p-3 p-md-4" style="background: linear-gradient(transparent, rgba(0,0,0,0.6));"></div>
                        </div>
                        <div class="p-4 p-md-5 pt-0">
                            <div class="d-flex flex-column flex-md-row gap-4" style="margin-top: -50px;">
                                <img src="{{ $planner->profile_image_url }}" alt="{{ $planner->display_name }}" class="rounded-circle border-4 border-white shadow" style="width:100px; height:100px; object-fit:cover;">
                                <div class="flex-grow-1 pt-md-3">
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        @if($planner->is_featured)
                                            <span class="badge rounded-pill px-3" style="background: linear-gradient(135deg, #00d571, #059669);">Featured</span>
                                        @endif
                                        <span class="badge rounded-pill px-3 bg-dark">{{ number_format((float) $planner->rating, 1) }} <svg width="10" height="10" fill="currentColor" viewBox="0 0 20 20" class="ms-1"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg></span>
                                        <span class="badge rounded-pill px-3 bg-secondary">{{ $planner->reviews->count() }} reviews</span>
                                    </div>
                                    <h1 class="h2 fw-bold mb-2">{{ $planner->display_name }}</h1>
                                    <p class="text-muted mb-0 small">{{ $planner->company_name ?: trim($planner->f_name . ' ' . $planner->l_name) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-4">
                            <div class="card border-0 rounded-4 p-3 text-center" style="box-shadow: 0 2px 12px rgba(0,0,0,0.04);">
                                <div class="h4 fw-bold mb-1" style="color: #00d571;">{{ $planner->experience_years }}</div>
                                <div class="small text-muted">Years Experience</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="card border-0 rounded-4 p-3 text-center" style="box-shadow: 0 2px 12px rgba(0,0,0,0.04);">
                                <div class="h4 fw-bold mb-1" style="color: #00d571;">{{ $planner->events_count }}</div>
                                <div class="small text-muted">Events Managed</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="card border-0 rounded-4 p-3 text-center" style="box-shadow: 0 2px 12px rgba(0,0,0,0.04);">
                                <div class="h4 fw-bold mb-1" style="color: #00d571;">{{ $planner->hire_requests_count }}</div>
                                <div class="small text-muted">Client Inquiries</div>
                            </div>
                        </div>
                    </div>

                    {{-- About --}}
                    <div class="card border-0 rounded-4 mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                        <div class="p-4 p-md-5">
                            <h2 class="h5 fw-bold mb-3">About</h2>
                            <p class="text-muted mb-4" style="line-height: 1.7;">{{ $planner->bio ?: 'Professional event planner ready to bring your vision to life.' }}</p>

                            @if(!empty($planner->specialties_list))
                                <h3 class="h6 fw-bold mb-2">Specialties</h3>
                                <div class="d-flex flex-wrap gap-2 mb-4">
                                    @foreach($planner->specialties_list as $specialty)
                                        <span class="badge rounded-pill px-3 py-2" style="background: rgba(0,213,113,0.1); color: #059669; font-weight: 500;">{{ $specialty }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if(!empty($planner->service_areas_list))
                                <h3 class="h6 fw-bold mb-2">Service Areas</h3>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($planner->service_areas_list as $area)
                                        <span class="badge rounded-pill px-3 py-2 bg-light text-dark border" style="font-weight: 500;">{{ $area }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Portfolio --}}
                    @if($planner->portfolios->isNotEmpty())
                        <div class="card border-0 rounded-4 mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                            <div class="p-4 p-md-5">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h2 class="h5 fw-bold mb-0">Portfolio</h2>
                                    <span class="badge rounded-pill px-3" style="background: rgba(0,213,113,0.1); color: #059669;">{{ $planner->portfolios->count() }} items</span>
                                </div>
                                <div class="row g-3">
                                    @foreach($planner->portfolios as $portfolio)
                                        <div class="col-12 col-md-6">
                                            <div class="rounded-4 overflow-hidden position-relative" style="aspect-ratio: 16/10;">
                                                @if($portfolio->is_video)
                                                    <video src="{{ $portfolio->media_full_url }}" controls class="w-100 h-100" style="object-fit: cover;"></video>
                                                @else
                                                    <img src="{{ $portfolio->media_full_url }}" alt="Portfolio" class="w-100 h-100" style="object-fit: cover;">
                                                @endif
                                            </div>
                                            @if($portfolio->description)
                                                <p class="small text-muted mt-2 mb-0">{{ $portfolio->description }}</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Reviews --}}
                    @include('partials.marketplace-reviews', ['reviewable' => $planner, 'reviewType' => 'planner', 'headline' => 'Client Reviews'])

                    {{-- Similar Planners --}}
                    @if($similarPlanners->count() > 0)
                        <div class="card border-0 rounded-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                            <div class="p-4 p-md-5">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h2 class="h5 fw-bold mb-0">Similar Planners</h2>
                                    <a href="{{ route('planners.index') }}" class="small text-decoration-none fw-semibold" style="color: #00d571;">View all</a>
                                </div>
                                <div class="row g-3">
                                    @foreach($similarPlanners as $similarPlanner)
                                        <div class="col-12 col-md-4">
                                            <a href="{{ route('planners.show', $similarPlanner->slug) }}" class="text-decoration-none text-dark">
                                                <div class="p-3 rounded-3 border h-100" style="border-color: #e9ecef !important; transition: all 0.2s;" onmouseover="this.style.borderColor='#00d571 !important';this.style.boxShadow='0 4px 12px rgba(0,213,113,0.1)';" onmouseout="this.style.borderColor='#e9ecef !important';this.style.boxShadow='none';">
                                                    <div class="d-flex align-items-center gap-3 mb-2">
                                                        <img src="{{ $similarPlanner->profile_image_url }}" alt="{{ $similarPlanner->display_name }}" class="rounded-circle" style="width:48px; height:48px; object-fit:cover;">
                                                        <div class="min-width-0">
                                                            <div class="fw-semibold text-truncate small">{{ $similarPlanner->display_name }}</div>
                                                            <div class="text-muted" style="font-size: 12px;">{{ $similarPlanner->service_areas ?: 'Flexible' }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-1">
                                                        <svg width="12" height="12" fill="#f59e0b" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                        <span class="small fw-semibold">{{ number_format((float) $similarPlanner->rating, 1) }}</span>
                                                        <span class="small text-muted">({{ $similarPlanner->reviews_count }})</span>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 24px;">
                        <div class="card border-0 rounded-4 mb-3" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                            <div class="p-4">
                                <h3 class="h6 fw-bold mb-3">Hire {{ $planner->f_name ?: $planner->display_name }}</h3>
                                <p class="text-muted small mb-3">Send your event brief and get a response within 24 hours.</p>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('planners.hire.create', $planner->slug) }}" class="btn btn--primary rounded-3">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20" class="me-1"><path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"/></svg>
                                        Start Hire Request
                                    </a>
                                    @if($planner->website)
                                        <a href="{{ $planner->website }}" target="_blank" class="btn btn-outline-secondary rounded-3">Visit Website</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if(!empty($planner->social_links))
                            <div class="card border-0 rounded-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                                <div class="p-4">
                                    <h3 class="h6 fw-bold mb-3">Connect</h3>
                                    <div class="d-flex flex-column gap-2">
                                        @foreach($planner->social_links as $socialLink)
                                            <a href="{{ $socialLink['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm rounded-3 text-start">
                                                {{ $socialLink['label'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
