@extends('layouts.vendor.app')

@section('title', 'Vendor Profile')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <h1 class="page-header-title">
                        <span class="page-header-icon">
                            <img src="{{ asset('public/assets/admin/img/store.png') }}" class="w--20" alt="">
                        </span>
                        <span>Store Profile</span>
                    </h1>
                </div>
                <div class="col-sm-auto">
                    <a href="{{ route('vendor.shop.edit') }}" class="btn btn-primary">
                        <i class="tio-edit mr-1"></i> Edit Store
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-body text-center">
                        <img src="{{ $store->logo_full_url ?? asset('public/assets/admin/img/160x160/img1.jpg') }}" class="avatar avatar-xl avatar-circle mb-3" alt="">
                        <h3 class="mb-1">{{ $store->name }}</h3>
                        <p class="text-muted mb-2">{{ $store->address }}</p>
                        <div class="d-flex justify-content-center gap-2">
                            <span class="badge badge-soft-primary">{{ ucfirst($store->store_business_model ?? 'Commission') }}</span>
                            @if($store->status)
                                <span class="badge badge-soft-success">Active</span>
                            @else
                                <span class="badge badge-soft-danger">Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-title">Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled list-unstyled-py-3 text-dark mb-0">
                            <li class="py-1">
                                <div class="d-flex align-items-center">
                                    <i class="tio-email-outlined mr-2 text-primary"></i>
                                    <span>{{ $store->email ?? '-' }}</span>
                                </div>
                            </li>
                            <li class="py-1">
                                <div class="d-flex align-items-center">
                                    <i class="tio-call-talking-quiet mr-2 text-primary"></i>
                                    <span>{{ $store->phone ?? '-' }}</span>
                                </div>
                            </li>
                            <li class="py-1">
                                <div class="d-flex align-items-center">
                                    <i class="tio-poi mr-2 text-primary"></i>
                                    <span>{{ $store->address ?? '-' }}</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-header-title">Store Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Store Name</span>
                                <span class="d-block font-weight-medium">{{ $store->name }}</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Vendor Name</span>
                                <span class="d-block font-weight-medium">{{ $vendor->f_name }} {{ $vendor->l_name }}</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Module</span>
                                <span class="d-block font-weight-medium">{{ $store->module?->module_name ?? '-' }}</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Zone</span>
                                <span class="d-block font-weight-medium">{{ $store->zone?->display_name ?? '-' }}</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Minimum Delivery Time</span>
                                <span class="d-block font-weight-medium">{{ $store->delivery_time ?? '-' }}</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Tax</span>
                                <span class="d-block font-weight-medium">{{ $store->tax ?? 0 }}%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-header-title">Business Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Business Model</span>
                                <span class="d-block font-weight-medium">{{ ucfirst($store->store_business_model ?? 'Commission') }}</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Commission</span>
                                <span class="d-block font-weight-medium">{{ $store->comission ?? 0 }}%</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Self Delivery</span>
                                <span class="d-block font-weight-medium">{{ $store->sub_self_delivery ? 'Yes' : 'No' }}</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <span class="d-block small text-muted">Takeaway</span>
                                <span class="d-block font-weight-medium">{{ $store->take_away ? 'Yes' : 'No' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
