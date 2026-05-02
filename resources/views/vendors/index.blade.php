@extends('layouts.landing.app')

@section('title', $activeCategory ? $activeCategory->name . ' Vendors' : 'Find Event Vendors')

@section('content')
    <section class="pt-4 pt-md-5 pb-5" style="background: linear-gradient(180deg, #fff8f5 0%, #ffffff 100%);">
        <div class="container">
            {{-- Hero Header --}}
            <div class="text-center text-md-start mb-4 mb-md-5">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(209,95,47,0.1); color: #d15f2f; font-weight: 600;">Vendor Marketplace</span>
                <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.5px;">
                    {{ $activeCategory ? $activeCategory->name . ' Vendors' : 'Discover Event Vendors' }}
                </h1>
                <p class="text-muted lead mb-0 d-none d-md-block">Browse trusted vendors by category, compare prices, and book with confidence.</p>
            </div>

            {{-- Search & Filters --}}
            <div class="card border-0 rounded-4 mb-4 mb-md-5" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                <div class="card-body p-3 p-md-4">
                    <form method="get">
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md-5">
                                <label class="form-label small fw-semibold text-muted">Search</label>
                                <div class="position-relative">
                                    <svg class="position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%);" width="18" height="18" fill="#adb5bd" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
                                    <input type="text" name="search" class="form-control border-0 rounded-3 ps-5" style="background: #f8f9fa; height: 48px;" value="{{ request('search') }}" placeholder="Vendor name, service, city...">
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label small fw-semibold text-muted">Location</label>
                                <input type="text" name="location" class="form-control border-0 rounded-3" style="background: #f8f9fa; height: 48px;" value="{{ request('location') }}" placeholder="Any city">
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
                            <div class="col-12 col-md-2">
                                <button type="submit" class="btn btn--primary w-100 rounded-3" style="height: 48px;">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20" class="me-1"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
                                    Search
                                </button>
                            </div>
                        </div>
                        @if(request()->query())
                            <div class="mt-2 text-end">
                                <a href="{{ $activeCategory ? route('vendors.category', $activeCategory->slug) : route('vendors.index') }}" class="small text-decoration-none" style="color: #d15f2f;">Clear all filters</a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>

            {{-- Category Pills --}}
            <div class="mb-4">
                <div class="d-flex flex-nowrap gap-2 pb-2" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <a href="{{ route('vendors.index') }}" class="btn btn-sm rounded-pill px-3 {{ $activeCategory ? 'btn-outline-secondary' : 'btn--primary' }}">All</a>
                    @foreach($categories as $category)
                        <a href="{{ route('vendors.category', $category->slug) }}" class="btn btn-sm rounded-pill px-3 {{ $activeCategory && $activeCategory->id === $category->id ? 'btn--primary' : 'btn-outline-secondary' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Featured Vendors --}}
            @if($featuredVendors->isNotEmpty())
                <div class="mb-4">
                    <h2 class="h5 fw-bold mb-3">Featured Vendors</h2>
                    <div class="row g-3 g-md-4">
                        @foreach($featuredVendors as $featuredVendor)
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="card border-0 rounded-4 h-100 overflow-hidden" style="box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 30px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)';">
                                    <div class="position-relative">
                                        <div class="p-3 d-flex align-items-center gap-3">
                                            <img src="{{ $featuredVendor->public_profile_image_url }}" alt="{{ $featuredVendor->vendor_name }}" class="rounded-circle border-2 border-white shadow-sm" style="width:64px; height:64px; object-fit:cover;">
                                            <div class="min-width-0">
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span class="badge rounded-pill" style="background: linear-gradient(135deg, #f59e0b, #d97706); font-size: 10px;">FEATURED</span>
                                                </div>
                                                <div class="fw-bold text-truncate">{{ $featuredVendor->vendor_name }}</div>
                                                <div class="small text-muted text-truncate">{{ $featuredVendor->service_category_label }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-0 px-3 pb-3 d-flex flex-column">
                                        <p class="text-muted small mb-3" style="line-height: 1.5;">{{ \Illuminate\Support\Str::limit($featuredVendor->short_description ?: 'Premium vendor ready for your next event.', 100) }}</p>
                                        <div class="d-flex align-items-center gap-2 mb-3">
                                            <svg width="14" height="14" fill="#f59e0b" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            <span class="small fw-semibold">{{ number_format((float) $featuredVendor->rating, 1) }}</span>
                                            <span class="small text-muted">({{ $featuredVendor->reviews_count }})</span>
                                            <span class="ms-auto small fw-semibold" style="color: #d15f2f;">{{ $featuredVendor->price_range_label }}</span>
                                        </div>
                                        <a href="{{ route('vendors.show', $featuredVendor->slug) }}" class="btn btn-outline-secondary btn-sm rounded-3 mt-auto">View Profile</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Vendor Grid --}}
            <div class="row g-3 g-md-4">
                @forelse($vendors as $vendor)
                    <div class="col-12 col-sm-6 col-xl-4">
                        <div class="card border-0 rounded-4 h-100 overflow-hidden" style="box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='';this.style.boxShadow='0 1px 3px rgba(0,0,0,0.04), 0 4px 12px rgba(0,0,0,0.04)';">
                            <div class="p-3 d-flex align-items-center gap-3 border-bottom" style="background: linear-gradient(135deg, rgba(209,95,47,0.06), rgba(255,255,255,0.95));">
                                <img src="{{ $vendor->public_profile_image_url }}" alt="{{ $vendor->vendor_name }}" class="rounded-circle border-2 border-white shadow-sm" style="width:56px; height:56px; object-fit:cover;">
                                <div class="min-width-0 flex-grow-1">
                                    <div class="d-flex flex-wrap gap-1 mb-1">
                                        @if($vendor->is_featured)
                                            <span class="badge rounded-pill" style="background: #f59e0b; font-size: 9px;">FEATURED</span>
                                        @endif
                                    </div>
                                    <h3 class="h6 fw-bold mb-0 text-truncate">{{ $vendor->vendor_name }}</h3>
                                    <div class="small text-muted text-truncate">{{ $vendor->service_category_label }}</div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="d-flex align-items-center gap-1">
                                        <svg width="12" height="12" fill="#f59e0b" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="small fw-semibold">{{ number_format((float) $vendor->rating, 1) }}</span>
                                    </div>
                                    <div class="small text-muted" style="font-size: 11px;">{{ $vendor->reviews_count }} reviews</div>
                                </div>
                            </div>
                            <div class="card-body p-3 d-flex flex-column">
                                <p class="text-muted small mb-2" style="line-height: 1.5;">{{ \Illuminate\Support\Str::limit($vendor->short_description ?: 'Event vendor available for booking.', 110) }}</p>
                                <div class="d-flex align-items-center gap-2 mb-3 small text-muted">
                                    <svg width="14" height="14" fill="#adb5bd" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                    {{ $vendor->service_location ?: 'Location on request' }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-auto gap-2">
                                    <span class="small fw-bold" style="color: #d15f2f;">{{ $vendor->price_range_label }}</span>
                                    <a href="{{ route('vendors.show', $vendor->slug) }}" class="btn btn--primary btn-sm rounded-3">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 py-md-5">
                            <svg width="80" height="80" fill="#dee2e6" viewBox="0 0 20 20" class="mb-3"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/></svg>
                            <h3 class="h5 fw-bold text-muted">No vendors found</h3>
                            <p class="text-muted">Try adjusting your search or filters</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $vendors->links() }}
            </div>
        </div>
    </section>
@endsection
