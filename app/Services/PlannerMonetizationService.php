<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\BusinessSetting;
use App\Models\Order;
use App\Models\Planner;
use App\Models\PlannerEvent;
use App\Models\PlannerMonetizationTransaction;
use App\Models\PlannerSubscription;
use App\Models\PlannerSubscriptionPlan;
use Illuminate\Support\Carbon;

class PlannerMonetizationService
{
    public function assignPlan(Planner $planner, PlannerSubscriptionPlan $plan, ?Admin $admin = null, array $attributes = []): PlannerSubscription
    {
        $startsAt = data_get($attributes, 'starts_at') ? Carbon::parse(data_get($attributes, 'starts_at')) : now();
        $endsAt = (clone $startsAt)->addDays((int) $plan->duration_days);

        $planner->subscriptions()->active()->update([
            'status' => 'expired',
            'ends_at' => now(),
        ]);

        $subscription = $planner->subscriptions()->create([
            'planner_subscription_plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'auto_renew' => (bool) data_get($attributes, 'auto_renew', false),
            'amount_paid' => (float) data_get($attributes, 'amount_paid', $plan->price),
            'currency' => (string) data_get($attributes, 'currency', 'NGN'),
            'activated_by_admin_id' => $admin?->id,
            'notes' => data_get($attributes, 'notes'),
            'snapshot' => [
                'plan' => $plan->only([
                    'id',
                    'name',
                    'price',
                    'billing_cycle',
                    'duration_days',
                    'event_limit',
                    'featured_event_limit',
                    'ticket_commission_percentage',
                    'listing_fee_waiver',
                ]),
            ],
        ]);

        $this->recordSubscriptionCharge($subscription, $admin);

        return $subscription;
    }

    public function cancelSubscription(PlannerSubscription $subscription, ?Admin $admin = null, ?string $notes = null): PlannerSubscription
    {
        $subscription->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by_admin_id' => $admin?->id,
            'notes' => $notes ?: $subscription->notes,
        ]);

        return $subscription;
    }

    public function recordEventListingFee(PlannerEvent $event, ?Admin $admin = null): ?PlannerMonetizationTransaction
    {
        $event->loadMissing('planner.currentSubscription.plan');

        if ($event->event_type === 'private') {
            return null;
        }

        $activeSubscription = $event->planner?->currentSubscription;
        $listingFeeEnabled = $this->settingBool('planner_event_listing_fee_enabled', false);
        $listingFeeAmount = $this->settingFloat('planner_event_listing_fee_amount', 0);
        $listingFeeWaived = (bool) $activeSubscription?->plan?->listing_fee_waiver;

        if (! $listingFeeEnabled || $listingFeeWaived || $listingFeeAmount <= 0) {
            $event->update([
                'listing_fee_amount' => 0,
                'listing_fee_status' => 'waived',
                'listing_fee_paid_at' => now(),
            ]);

            return null;
        }

        $existing = PlannerMonetizationTransaction::query()
            ->where('transaction_type', 'event_listing_fee')
            ->where('planner_event_id', $event->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $transaction = PlannerMonetizationTransaction::create([
            'planner_id' => $event->planner_id,
            'planner_event_id' => $event->id,
            'planner_subscription_id' => $activeSubscription?->id,
            'created_by_admin_id' => $admin?->id,
            'transaction_type' => 'event_listing_fee',
            'reference' => 'event-listing-' . $event->id,
            'gross_amount' => $listingFeeAmount,
            'fee_amount' => $listingFeeAmount,
            'net_amount' => 0,
            'currency' => 'NGN',
            'status' => 'charged',
            'meta' => [
                'event_title' => $event->title,
                'approval_status' => $event->approval_status,
            ],
            'recorded_at' => now(),
        ]);

        $event->update([
            'listing_fee_amount' => $listingFeeAmount,
            'listing_fee_status' => 'charged',
            'listing_fee_paid_at' => now(),
        ]);

        return $transaction;
    }

    public function recordTicketCommission(Order $order): ?PlannerMonetizationTransaction
    {
        if ($order->type !== 'event_ticket' || ! $order->event_id) {
            return null;
        }

        $order->loadMissing('event.planner.currentSubscription.plan', 'ticket');

        if (! $order->event?->planner_id) {
            return null;
        }

        $existing = PlannerMonetizationTransaction::query()
            ->where('transaction_type', 'ticket_commission')
            ->where('order_id', $order->id)
            ->first();

        if ($existing) {
            return $existing;
        }

        $subscription = $order->event->planner?->currentSubscription;
        $planRate = $subscription?->plan?->ticket_commission_percentage;
        $commissionRate = $planRate ?? $this->settingFloat('planner_ticket_commission_percentage', 10);
        $grossAmount = (float) $order->order_amount;
        $feeAmount = round(($grossAmount * $commissionRate) / 100, 2);
        $netAmount = max(0, $grossAmount - $feeAmount);

        return PlannerMonetizationTransaction::create([
            'planner_id' => $order->event->planner_id,
            'planner_event_id' => $order->event_id,
            'planner_subscription_id' => $subscription?->id,
            'order_id' => $order->id,
            'transaction_type' => 'ticket_commission',
            'reference' => 'ticket-order-' . $order->id,
            'gross_amount' => $grossAmount,
            'fee_amount' => $feeAmount,
            'net_amount' => $netAmount,
            'currency' => 'NGN',
            'status' => in_array($order->payment_status, ['paid', 'partially_paid'], true) ? 'settled' : 'pending',
            'meta' => [
                'commission_percentage' => $commissionRate,
                'ticket_id' => $order->ticket_id,
                'event_title' => $order->event?->title,
                'ticket_name' => $order->ticket?->name,
                'payment_status' => $order->payment_status,
            ],
            'recorded_at' => now(),
        ]);
    }

    public function updateSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            BusinessSetting::updateOrCreate(
                ['key' => $key],
                ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value]
            );
        }
    }

    public function monetizationSettings(): array
    {
        return [
            'planner_subscription_enabled' => $this->settingBool('planner_subscription_enabled', true),
            'planner_event_listing_fee_enabled' => $this->settingBool('planner_event_listing_fee_enabled', false),
            'planner_event_listing_fee_amount' => $this->settingFloat('planner_event_listing_fee_amount', 0),
            'planner_ticket_commission_percentage' => $this->settingFloat('planner_ticket_commission_percentage', 10),
        ];
    }

    private function recordSubscriptionCharge(PlannerSubscription $subscription, ?Admin $admin = null): PlannerMonetizationTransaction
    {
        return PlannerMonetizationTransaction::create([
            'planner_id' => $subscription->planner_id,
            'planner_subscription_id' => $subscription->id,
            'created_by_admin_id' => $admin?->id,
            'transaction_type' => 'subscription_fee',
            'reference' => 'planner-subscription-' . $subscription->id,
            'gross_amount' => (float) $subscription->amount_paid,
            'fee_amount' => (float) $subscription->amount_paid,
            'net_amount' => 0,
            'currency' => $subscription->currency,
            'status' => 'settled',
            'meta' => [
                'plan_name' => $subscription->plan?->name,
                'starts_at' => optional($subscription->starts_at)->toDateTimeString(),
                'ends_at' => optional($subscription->ends_at)->toDateTimeString(),
            ],
            'recorded_at' => now(),
        ]);
    }

    private function settingBool(string $key, bool $default = false): bool
    {
        return (bool) ((int) optional(BusinessSetting::query()->where('key', $key)->first())->value ?: ($default ? 1 : 0));
    }

    private function settingFloat(string $key, float $default = 0): float
    {
        return (float) (optional(BusinessSetting::query()->where('key', $key)->first())->value ?? $default);
    }
}