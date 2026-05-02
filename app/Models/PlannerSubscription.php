<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlannerSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_id',
        'planner_subscription_plan_id',
        'status',
        'starts_at',
        'ends_at',
        'auto_renew',
        'amount_paid',
        'currency',
        'activated_by_admin_id',
        'cancelled_by_admin_id',
        'cancelled_at',
        'notes',
        'snapshot',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'auto_renew' => 'boolean',
        'amount_paid' => 'float',
        'cancelled_at' => 'datetime',
        'snapshot' => 'array',
    ];

    public function planner(): BelongsTo
    {
        return $this->belongsTo(Planner::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(PlannerSubscriptionPlan::class, 'planner_subscription_plan_id');
    }

    public function activatedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'activated_by_admin_id');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'cancelled_by_admin_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PlannerMonetizationTransaction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('starts_at', '<=', now())
            ->where(function ($builder) {
                $builder->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }
}