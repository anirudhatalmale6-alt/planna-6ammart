<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlannerSubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'billing_cycle',
        'duration_days',
        'event_limit',
        'featured_event_limit',
        'ticket_commission_percentage',
        'listing_fee_waiver',
        'priority_support',
        'is_active',
        'meta',
    ];

    protected $casts = [
        'price' => 'float',
        'duration_days' => 'integer',
        'event_limit' => 'integer',
        'featured_event_limit' => 'integer',
        'ticket_commission_percentage' => 'float',
        'listing_fee_waiver' => 'boolean',
        'priority_support' => 'boolean',
        'is_active' => 'boolean',
        'meta' => 'array',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(PlannerSubscription::class, 'planner_subscription_plan_id');
    }
}