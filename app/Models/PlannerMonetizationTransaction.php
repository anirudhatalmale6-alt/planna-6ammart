<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlannerMonetizationTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_id',
        'planner_event_id',
        'planner_subscription_id',
        'order_id',
        'created_by_admin_id',
        'transaction_type',
        'reference',
        'gross_amount',
        'fee_amount',
        'net_amount',
        'currency',
        'status',
        'meta',
        'recorded_at',
    ];

    protected $casts = [
        'gross_amount' => 'float',
        'fee_amount' => 'float',
        'net_amount' => 'float',
        'meta' => 'array',
        'recorded_at' => 'datetime',
    ];

    public function planner(): BelongsTo
    {
        return $this->belongsTo(Planner::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(PlannerSubscription::class, 'planner_subscription_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by_admin_id');
    }
}