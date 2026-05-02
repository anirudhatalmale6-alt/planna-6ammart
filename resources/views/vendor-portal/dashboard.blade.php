@extends('layouts.vendor.app')

@section('title', 'Vendor Portal Dashboard')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <h1 class="page-header-title">
                        <span class="page-header-icon">
                            <img src="{{ asset('public/assets/admin/img/dashboard.png') }}" class="w--20" alt="">
                        </span>
                        <span>Vendor Portal Dashboard</span>
                    </h1>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('vendor.portal.orders', ['status' => 'all']) }}" class="card card-body h-100 text-decoration-none">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-sm avatar-soft-primary avatar-circle">
                            <span class="avatar-initials"><i class="tio-shopping-cart"></i></span>
                        </div>
                        <div>
                            <span class="d-block font-size-sm">Total Orders</span>
                            <h3 class="mb-0">{{ $ordersCount }}</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('vendor.portal.orders', ['status' => 'pending']) }}" class="card card-body h-100 text-decoration-none">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-sm avatar-soft-warning avatar-circle">
                            <span class="avatar-initials"><i class="tio-time"></i></span>
                        </div>
                        <div>
                            <span class="d-block font-size-sm">Pending Orders</span>
                            <h3 class="mb-0">{{ $pendingOrders }}</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('vendor.portal.orders', ['status' => 'delivered']) }}" class="card card-body h-100 text-decoration-none">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-sm avatar-soft-success avatar-circle">
                            <span class="avatar-initials"><i class="tio-checkmark-circle"></i></span>
                        </div>
                        <div>
                            <span class="d-block font-size-sm">Completed Orders</span>
                            <h3 class="mb-0">{{ $completedOrders }}</h3>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-body h-100">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar avatar-sm avatar-soft-info avatar-circle">
                            <span class="avatar-initials"><i class="tio-dollar-outlined"></i></span>
                        </div>
                        <div>
                            <span class="d-block font-size-sm">Total Earnings</span>
                            <h3 class="mb-0">{{ \App\CentralLogics\Helpers::format_currency($earnings) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gx-2 gx-lg-3 mb-3">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header py-3">
                        <h5 class="card-header-title mb-0">Recent Orders</h5>
                        <a href="{{ route('vendor.portal.orders') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders as $order)
                                        <tr>
                                            <td><a href="{{ route('vendor.order.details', $order->id) }}">#{{ $order->id }}</a></td>
                                            <td>{{ $order->customer?->f_name ?? 'Guest' }} {{ $order->customer?->l_name ?? '' }}</td>
                                            <td>{{ \App\CentralLogics\Helpers::format_currency($order->order_amount) }}</td>
                                            <td>
                                                <span class="badge badge-soft-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'canceled' ? 'danger' : ($order->order_status == 'pending' ? 'warning' : 'primary')) }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">No orders yet</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header py-3">
                        <h5 class="card-header-title mb-0">Quick Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('vendor.item.list') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                                <span><i class="tio-layers mr-2"></i> Products & Services</span>
                                <span class="badge badge-primary">{{ $productsCount }}</span>
                            </a>
                            <a href="{{ route('vendor.portal.orders') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                                <span><i class="tio-shopping-cart mr-2"></i> Manage Orders</span>
                                <span class="badge badge-primary">{{ $ordersCount }}</span>
                            </a>
                            <a href="{{ route('vendor.portal.profile') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                                <span><i class="tio-user mr-2"></i> Store Profile</span>
                            </a>
                            <a href="{{ route('vendor.reviews') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                                <span><i class="tio-star mr-2"></i> Reviews</span>
                            </a>
                            <a href="{{ route('vendor.wallet.index') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between">
                                <span><i class="tio-wallet mr-2"></i> Wallet & Earnings</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header py-3">
                        <h5 class="card-header-title mb-0">Store Info</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="{{ $store->logo_full_url ?? asset('public/assets/admin/img/160x160/img1.jpg') }}" class="rounded" width="60" height="60" alt="">
                            <div>
                                <h5 class="mb-0">{{ $store->name }}</h5>
                                <span class="text-muted small">{{ $store->address }}</span>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="small text-muted">Phone</div>
                                <div class="font-weight-medium">{{ $store->phone ?? '-' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Email</div>
                                <div class="font-weight-medium">{{ $store->email ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
