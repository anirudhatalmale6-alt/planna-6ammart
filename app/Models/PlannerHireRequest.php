<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlannerHireRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_id',
        'user_id',
        'planner_client_id',
        'planner_event_id',
        'status',
        'contact_name',
        'contact_email',
        'contact_phone',
        'event_title',
        'event_type',
        'event_date',
        'location',
        'guest_capacity',
        'budget_amount',
        'message',
    ];

    protected $casts = [
        'event_date' => 'date',
        'budget_amount' => 'decimal:2',
    ];

    public function planner(): BelongsTo
    {
        return $this->belongsTo(Planner::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(PlannerClient::class, 'planner_client_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }
}