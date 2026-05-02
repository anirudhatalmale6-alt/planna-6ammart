@extends('layouts.landing.app')

@section('title', $catalogVendor->vendor_name)

@section('content')
    <section class="pt-4 pt-md-5 pb-5" style="background: linear-gradient(180deg, #fff8f5 0%, #ffffff 100%);">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success rounded-3 mb-4">{{ session('success') }}</div>
            @endif

            <div class="row g-4">
                <div class="col-lg-8">
                    {{-- Hero Card --}}
                    <div class="card border-0 rounded-4 overflow-hidden mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                        <div class="p-4 p-md-5" style="background: linear-gradient(135deg, rgba(209,95,47,0.12), rgba(255,255,255,0.95));">
                            <div class="d-flex flex-column flex-md-row gap-4 align-items-md-center">
                                <img src="{{ $catalogVendor->public_profile_image_url }}" alt="{{ $catalogVendor->vendor_name }}" class="rounded-circle border-3 border-white shadow" style="width:100px; height:100px; object-fit:cover;">
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        @if($catalogVendor->is_featured)
                                            <span class="badge rounded-pill px-3" style="background: linear-gradient(135deg, #f59e0b, #d97706);">Featured</span>
                                        @endif
                                        <span class="badge rounded-pill px-3 bg-dark">{{ number_format((float) $catalogVendor->rating, 1) }} <svg width="10" height="10" fill="currentColor" viewBox="0 0 20 20" class="ms-1"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg></span>
                                        <span class="badge rounded-pill px-3 bg-secondary">{{ $catalogVendor->reviews_count }} reviews</span>
                                    </div>
                                    <h1 class="h2 fw-bold mb-2">{{ $catalogVendor->vendor_name }}</h1>
                                    <div class="d-flex flex-wrap align-items-center gap-3 text-muted small">
                                        <span class="d-flex align-items-center gap-1">
                                            <svg width="14" height="14" fill="#adb5bd" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                            {{ $catalogVendor->service_location ?: 'Location on request' }}
                                        </span>
                                        @if($catalogVendor->contact_email)
                                            <span class="d-flex align-items-center gap-1">
                                                <svg width="14" height="14" fill="#adb5bd" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
                                                {{ $catalogVendor->contact_email }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 p-md-5">
                            <h2 class="h5 fw-bold mb-3">About</h2>
                            <p class="text-muted mb-4" style="line-height: 1.7;">{{ $catalogVendor->short_description ?: 'This vendor is active in the marketplace and available for event sourcing, planner collaboration, and direct customer discovery.' }}</p>

                            <div class="row g-3">
                                <div class="col-12 col-sm-4">
                                    <div class="p-3 rounded-3 h-100" style="background: #f8f9fa;">
                                        <div class="small text-muted mb-1">Category</div>
                                        <div class="fw-semibold">{{ $catalogVendor->service_category_label }}</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="p-3 rounded-3 h-100" style="background: #f8f9fa;">
                                        <div class="small text-muted mb-1">Pricing</div>
                                        <div class="fw-semibold" style="color: #d15f2f;">{{ $catalogVendor->price_range_label }}</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="p-3 rounded-3 h-100" style="background: #f8f9fa;">
                                        <div class="small text-muted mb-1">Phone</div>
                                        <div class="fw-semibold">{{ $catalogVendor->contact_phone ?: 'On request' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Products/Services --}}
                    @if($storeItems->isNotEmpty())
                        <div class="card border-0 rounded-4 mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                            <div class="p-4 p-md-5">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h2 class="h5 fw-bold mb-0">Products & Services</h2>
                                    <span class="badge rounded-pill px-3" style="background: rgba(209,95,47,0.1); color: #d15f2f;">{{ $storeItems->count() }} items</span>
                                </div>
                                <div class="row g-3">
                                    @foreach($storeItems as $item)
                                        <div class="col-12 col-md-6">
                                            <div class="p-3 rounded-3 border h-100" style="border-color: #e9ecef !important;">
                                                <div class="fw-semibold mb-1">{{ $item->name }}</div>
                                                <p class="text-muted small mb-2" style="line-height: 1.5;">{{ \Illuminate\Support\Str::limit(strip_tags($item->description ?? ''), 80) ?: 'Service details available on request.' }}</p>
                                                <div class="small fw-semibold" style="color: #d15f2f;">From ₦{{ number_format((float) $item->price, 0) }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Reviews --}}
                    @include('partials.marketplace-reviews', ['reviewable' => $catalogVendor, 'reviewType' => 'vendor', 'headline' => 'Vendor Reviews'])

                    {{-- Similar Vendors --}}
                    @if($similarVendors->isNotEmpty())
                        <div class="card border-0 rounded-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                            <div class="p-4 p-md-5">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h2 class="h5 fw-bold mb-0">Similar Vendors</h2>
                                    <a href="{{ route('vendors.index') }}" class="small text-decoration-none fw-semibold" style="color: #d15f2f;">View all</a>
                                </div>
                                <div class="row g-3">
                                    @foreach($similarVendors as $similarVendor)
                                        <div class="col-12 col-md-4">
                                            <a href="{{ route('vendors.show', $similarVendor->slug) }}" class="text-decoration-none text-dark">
                                                <div class="p-3 rounded-3 border h-100" style="border-color: #e9ecef !important; transition: all 0.2s;" onmouseover="this.style.borderColor='#d15f2f !important';this.style.boxShadow='0 4px 12px rgba(209,95,47,0.1)';" onmouseout="this.style.borderColor='#e9ecef !important';this.style.boxShadow='none';">
                                                    <div class="d-flex align-items-center gap-3 mb-2">
                                                        <img src="{{ $similarVendor->public_profile_image_url }}" alt="{{ $similarVendor->vendor_name }}" class="rounded-circle" style="width:48px; height:48px; object-fit:cover;">
                                                        <div class="min-width-0">
                                                            <div class="fw-semibold text-truncate small">{{ $similarVendor->vendor_name }}</div>
                                                            <div class="text-muted" style="font-size: 12px;">{{ $similarVendor->service_category_label }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-1">
                                                        <svg width="12" height="12" fill="#f59e0b" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                        <span class="small fw-semibold">{{ number_format((float) $similarVendor->rating, 1) }}</span>
                                                        <span class="small text-muted">({{ $similarVendor->reviews_count }})</span>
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
                                <h3 class="h6 fw-bold mb-3">Quick Actions</h3>
                                <div class="d-grid gap-2">
                                    <a href="{{ url('/vendor/dashboard') }}" class="btn btn--primary rounded-3">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20" class="me-1"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/></svg>
                                        Vendor Dashboard
                                    </a>
                                    <a href="{{ url('/vendor/profile') }}" class="btn btn-outline-secondary rounded-3">Manage Profile</a>
                                    <a href="{{ url('/vendor/orders') }}" class="btn btn-outline-secondary rounded-3">View Orders</a>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 rounded-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                            <div class="p-4">
                                <h3 class="h6 fw-bold mb-3">Contact Info</h3>
                                <div class="d-flex flex-column gap-3">
                                    @if($catalogVendor->contact_email)
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px; height:40px; background: rgba(209,95,47,0.1);">
                                                <svg width="18" height="18" fill="#d15f2f" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/></svg>
                                            </div>
                                            <div class="small text-muted">{{ $catalogVendor->contact_email }}</div>
                                        </div>
                                    @endif
                                    @if($catalogVendor->contact_phone)
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px; height:40px; background: rgba(209,95,47,0.1);">
                                                <svg width="18" height="18" fill="#d15f2f" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                                            </div>
                                            <div class="small text-muted">{{ $catalogVendor->contact_phone }}</div>
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px; height:40px; background: rgba(209,95,47,0.1);">
                                            <svg width="18" height="18" fill="#d15f2f" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                        </div>
                                        <div class="small text-muted">{{ $catalogVendor->service_location ?: 'Flexible by request' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
