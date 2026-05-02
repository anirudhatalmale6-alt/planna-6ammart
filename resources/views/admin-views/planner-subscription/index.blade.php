@extends('layouts.admin.app')

@section('title', 'Planner Monetization')

@section('content')
    <div class="content container-fluid">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <h1 class="page-header-title mb-0">
                <span class="page-header-icon"><i class="tio-credit-card-outlined"></i></span>
                <span>Planner subscriptions and monetization</span>
            </h1>
            <a href="{{ route('admin.planner-events.index') }}" class="btn btn--primary">Planner event control</a>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header"><h4 class="mb-0">Global settings</h4></div>
                    <div class="card-body">
                        <form action="{{ route('admin.planner-subscriptions.settings.update') }}" method="post" class="row g-3">
                            @csrf
                            <div class="col-12">
                                <label class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="planner_subscription_enabled" value="1" {{ $settings['planner_subscription_enabled'] ? 'checked' : '' }}>
                                    <span>Enable planner subscriptions</span>
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="d-flex align-items-center gap-2">
                                    <input type="checkbox" name="planner_event_listing_fee_enabled" value="1" {{ $settings['planner_event_listing_fee_enabled'] ? 'checked' : '' }}>
                                    <span>Charge public event listing fees</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Listing fee amount</label>
                                <input type="number" step="0.01" min="0" name="planner_event_listing_fee_amount" class="form-control" value="{{ $settings['planner_event_listing_fee_amount'] }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Default ticket commission %</label>
                                <input type="number" step="0.01" min="0" max="100" name="planner_ticket_commission_percentage" class="form-control" value="{{ $settings['planner_ticket_commission_percentage'] }}">
                            </div>
                            <div class="col-12">
                                <button class="btn btn--primary" type="submit">Save settings</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header"><h4 class="mb-0">Assign plan</h4></div>
                    <div class="card-body">
                        <form action="{{ route('admin.planner-subscriptions.assign') }}" method="post" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <label class="form-label">Planner</label>
                                <select name="planner_id" class="form-control" required>
                                    <option value="">Select planner</option>
                                    @foreach($planners as $planner)
                                        <option value="{{ $planner->id }}">{{ $planner->company_name ?: trim($planner->f_name . ' ' . $planner->l_name) ?: 'Planner #' . $planner->id }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Plan</label>
                                <select name="planner_subscription_plan_id" class="form-control" required>
                                    <option value="">Select plan</option>
                                    @foreach($plans as $plan)
                                        <option value="{{ $plan->id }}">{{ $plan->name }} (N{{ number_format((float) $plan->price, 2) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Start date</label>
                                <input type="date" name="starts_at" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Amount paid</label>
                                <input type="number" step="0.01" min="0" name="amount_paid" class="form-control">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <label class="d-flex align-items-center gap-2 mb-2">
                                    <input type="checkbox" name="auto_renew" value="1">
                                    <span>Auto renew</span>
                                </label>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" rows="2" class="form-control"></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn--primary" type="submit">Assign subscription</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h4 class="mb-0">Subscription plans</h4></div>
            <div class="card-body">
                <form action="{{ route('admin.planner-subscriptions.plans.store') }}" method="post" class="row g-3 mb-4">
                    @csrf
                    <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Plan name" required></div>
                    <div class="col-md-2"><input type="text" name="slug" class="form-control" placeholder="Slug"></div>
                    <div class="col-md-2"><input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="Price" required></div>
                    <div class="col-md-2"><input type="number" min="1" name="duration_days" class="form-control" placeholder="Duration days" required></div>
                    <div class="col-md-3">
                        <select name="billing_cycle" class="form-control" required>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                            <option value="yearly">Yearly</option>
                            <option value="custom">Custom</option>
                        </select>
                    </div>
                    <div class="col-md-3"><input type="number" min="1" name="event_limit" class="form-control" placeholder="Event limit"></div>
                    <div class="col-md-3"><input type="number" min="0" name="featured_event_limit" class="form-control" placeholder="Featured event limit"></div>
                    <div class="col-md-3"><input type="number" step="0.01" min="0" max="100" name="ticket_commission_percentage" class="form-control" placeholder="Ticket commission %"></div>
                    <div class="col-md-3 d-flex align-items-center gap-3">
                        <label><input type="checkbox" name="listing_fee_waiver" value="1"> Listing fee waiver</label>
                        <label><input type="checkbox" name="priority_support" value="1"> Priority support</label>
                    </div>
                    <div class="col-12"><textarea name="description" rows="2" class="form-control" placeholder="Description"></textarea></div>
                    <div class="col-12"><button class="btn btn--primary" type="submit">Create plan</button></div>
                </form>

                <div class="table-responsive">
                    <table class="table table-borderless table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>Name</th>
                                <th>Billing</th>
                                <th>Price</th>
                                <th>Benefits</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plans as $plan)
                                <tr>
                                    <td>{{ $plan->name }}</td>
                                    <td>{{ ucfirst($plan->billing_cycle) }} / {{ $plan->duration_days }} days</td>
                                    <td>N{{ number_format((float) $plan->price, 2) }}</td>
                                    <td>
                                        <div>{{ $plan->event_limit ?: 'Unlimited' }} events</div>
                                        <div class="text-muted font-size-sm">{{ $plan->ticket_commission_percentage ?? $settings['planner_ticket_commission_percentage'] }}% commission{{ $plan->listing_fee_waiver ? ' • Listing fee waived' : '' }}</div>
                                    </td>
                                    <td><span class="badge {{ $plan->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">{{ $plan->is_active ? 'Active' : 'Inactive' }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No subscription plans created yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h4 class="mb-0">Active subscriptions</h4></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Planner</th>
                                        <th>Plan</th>
                                        <th>Window</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($subscriptions as $subscription)
                                        <tr>
                                            <td>{{ $subscription->planner?->company_name ?: $subscription->planner?->display_name ?: 'Planner #' . $subscription->planner_id }}</td>
                                            <td>{{ $subscription->plan?->name }}</td>
                                            <td>{{ optional($subscription->starts_at)->format('d M Y') }} - {{ optional($subscription->ends_at)->format('d M Y') ?: 'Open ended' }}</td>
                                            <td>
                                                <span class="badge badge-soft-{{ $subscription->status === 'active' ? 'success' : ($subscription->status === 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst($subscription->status) }}</span>
                                                @if($subscription->status === 'active')
                                                    <form action="{{ route('admin.planner-subscriptions.cancel', $subscription) }}" method="post" class="mt-2">
                                                        @csrf
                                                        <button class="btn btn-sm btn--danger" type="submit">Cancel</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted py-4">No planner subscriptions found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="page-area">{!! $subscriptions->withQueryString()->links() !!}</div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h4 class="mb-0">Monetization transactions</h4></div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Type</th>
                                        <th>Planner</th>
                                        <th>Reference</th>
                                        <th>Amounts</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transactions as $transaction)
                                        <tr>
                                            <td>
                                                <div>{{ ucwords(str_replace('_', ' ', $transaction->transaction_type)) }}</div>
                                                <div class="text-muted font-size-sm">{{ ucfirst($transaction->status) }}</div>
                                            </td>
                                            <td>{{ $transaction->planner?->company_name ?: $transaction->planner?->display_name ?: 'Planner #' . $transaction->planner_id }}</td>
                                            <td>{{ $transaction->reference ?: 'N/A' }}</td>
                                            <td>
                                                <div>Gross: N{{ number_format((float) $transaction->gross_amount, 2) }}</div>
                                                <div class="text-muted font-size-sm">Fee: N{{ number_format((float) $transaction->fee_amount, 2) }} • Net: N{{ number_format((float) $transaction->net_amount, 2) }}</div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted py-4">No planner monetization transactions recorded yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="page-area">{!! $transactions->withQueryString()->links() !!}</div>
                </div>
            </div>
        </div>
    </div>
@endsection