<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Planner;
use App\Models\PlannerMonetizationTransaction;
use App\Models\PlannerSubscription;
use App\Models\PlannerSubscriptionPlan;
use App\Services\PlannerMonetizationService;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PlannerSubscriptionController extends Controller
{
    public function index(PlannerMonetizationService $monetizationService)
    {
        return view('admin-views.planner-subscription.index', [
            'settings' => $monetizationService->monetizationSettings(),
            'plans' => PlannerSubscriptionPlan::query()->latest()->get(),
            'subscriptions' => PlannerSubscription::query()->with(['planner', 'plan', 'activatedBy'])->latest()->paginate(10, ['*'], 'subscriptions_page'),
            'transactions' => PlannerMonetizationTransaction::query()->with(['planner', 'event', 'subscription.plan', 'order'])->latest()->paginate(10, ['*'], 'transactions_page'),
            'planners' => Planner::query()->orderBy('company_name')->orderBy('f_name')->get(['id', 'company_name', 'f_name', 'l_name']),
        ]);
    }

    public function storePlan(Request $request): RedirectResponse
    {
        $validated = $this->validatePlan($request);
        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['listing_fee_waiver'] = $request->boolean('listing_fee_waiver');
        $validated['priority_support'] = $request->boolean('priority_support');

        PlannerSubscriptionPlan::create($validated);

        Toastr::success('Planner subscription plan created');

        return back();
    }

    public function updatePlan(Request $request, PlannerSubscriptionPlan $plannerSubscriptionPlan): RedirectResponse
    {
        $validated = $this->validatePlan($request, $plannerSubscriptionPlan->id);
        $validated['slug'] = Str::slug($validated['slug'] ?: $validated['name']);
        $validated['is_active'] = $request->boolean('is_active', $plannerSubscriptionPlan->is_active);
        $validated['listing_fee_waiver'] = $request->boolean('listing_fee_waiver');
        $validated['priority_support'] = $request->boolean('priority_support');

        $plannerSubscriptionPlan->update($validated);

        Toastr::success('Planner subscription plan updated');

        return back();
    }

    public function assign(Request $request, PlannerMonetizationService $monetizationService): RedirectResponse
    {
        $validated = $request->validate([
            'planner_id' => ['required', Rule::exists('planners', 'id')],
            'planner_subscription_plan_id' => ['required', Rule::exists('planner_subscription_plans', 'id')],
            'starts_at' => ['nullable', 'date'],
            'amount_paid' => ['nullable', 'numeric', 'min:0'],
            'auto_renew' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $planner = Planner::findOrFail($validated['planner_id']);
        $plan = PlannerSubscriptionPlan::findOrFail($validated['planner_subscription_plan_id']);
        $monetizationService->assignPlan($planner, $plan, auth('admin')->user(), $validated);

        Toastr::success('Planner subscription assigned');

        return back();
    }

    public function cancel(Request $request, PlannerSubscription $plannerSubscription, PlannerMonetizationService $monetizationService): RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $monetizationService->cancelSubscription($plannerSubscription, auth('admin')->user(), $validated['notes'] ?? null);

        Toastr::success('Planner subscription cancelled');

        return back();
    }

    public function updateSettings(Request $request, PlannerMonetizationService $monetizationService): RedirectResponse
    {
        $validated = $request->validate([
            'planner_subscription_enabled' => ['nullable', 'boolean'],
            'planner_event_listing_fee_enabled' => ['nullable', 'boolean'],
            'planner_event_listing_fee_amount' => ['nullable', 'numeric', 'min:0'],
            'planner_ticket_commission_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $monetizationService->updateSettings([
            'planner_subscription_enabled' => $request->boolean('planner_subscription_enabled'),
            'planner_event_listing_fee_enabled' => $request->boolean('planner_event_listing_fee_enabled'),
            'planner_event_listing_fee_amount' => $validated['planner_event_listing_fee_amount'] ?? 0,
            'planner_ticket_commission_percentage' => $validated['planner_ticket_commission_percentage'] ?? 10,
        ]);

        Toastr::success('Planner monetization settings updated');

        return back();
    }

    private function validatePlan(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('planner_subscription_plans', 'slug')->ignore($ignoreId)],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_cycle' => ['required', Rule::in(['monthly', 'quarterly', 'yearly', 'custom'])],
            'duration_days' => ['required', 'integer', 'min:1'],
            'event_limit' => ['nullable', 'integer', 'min:1'],
            'featured_event_limit' => ['nullable', 'integer', 'min:0'],
            'ticket_commission_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'listing_fee_waiver' => ['nullable', 'boolean'],
            'priority_support' => ['nullable', 'boolean'],
        ]);
    }
}