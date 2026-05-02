@extends('layouts.vendor.app')

@section('title', 'Vendor Orders')

@section('content')
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-sm mb-2 mb-sm-0">
                    <h1 class="page-header-title">
                        <span class="page-header-icon">
                            <img src="{{ asset('public/assets/admin/img/orders.png') }}" class="w--20" alt="">
                        </span>
                        <span>Manage Orders</span>
                    </h1>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('vendor.portal.orders', ['status' => 'all']) }}" class="btn btn-sm {{ $status === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
                        All ({{ $statusCounts['all'] }})
                    </a>
                    <a href="{{ route('vendor.portal.orders', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">
                        Pending ({{ $statusCounts['pending'] }})
                    </a>
                    <a href="{{ route('vendor.portal.orders', ['status' => 'confirmed']) }}" class="btn btn-sm {{ $status === 'confirmed' ? 'btn-info' : 'btn-outline-info' }}">
                        Confirmed ({{ $statusCounts['confirmed'] }})
                    </a>
                    <a href="{{ route('vendor.portal.orders', ['status' => 'processing']) }}" class="btn btn-sm {{ $status === 'processing' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Processing ({{ $statusCounts['processing'] }})
                    </a>
                    <a href="{{ route('vendor.portal.orders', ['status' => 'delivered']) }}" class="btn btn-sm {{ $status === 'delivered' ? 'btn-success' : 'btn-outline-success' }}">
                        Delivered ({{ $statusCounts['delivered'] }})
                    </a>
                    <a href="{{ route('vendor.portal.orders', ['status' => 'canceled']) }}" class="btn btn-sm {{ $status === 'canceled' ? 'btn-danger' : 'btn-outline-danger' }}">
                        Cancelled ({{ $statusCounts['canceled'] }})
                    </a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header py-3">
                <h5 class="card-header-title mb-0">Orders</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle">
                        <thead class="thead-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td><a href="{{ route('vendor.order.details', $order->id) }}">#{{ $order->id }}</a></td>
                                    <td>{{ $order->customer?->f_name ?? 'Guest' }} {{ $order->customer?->l_name ?? '' }}</td>
                                    <td>{{ \App\CentralLogics\Helpers::format_currency($order->order_amount) }}</td>
                                    <td>
                                        <span class="badge badge-soft-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-soft-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'canceled' ? 'danger' : ($order->order_status == 'pending' ? 'warning' : 'primary')) }}">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>
                                    <td>{{ ucfirst($order->order_type) }}</td>
                                    <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('vendor.order.details', $order->id) }}" class="btn btn-sm btn-white">
                                            <i class="tio-visible"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <img src="{{ asset('public/assets/admin/img/no-data.png') }}" width="100" class="mb-3" alt="">
                                        <p>No orders found for the selected status.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($orders->hasPages())
                    <div class="card-footer">
                        {{ $orders->appends(['status' => $status])->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
