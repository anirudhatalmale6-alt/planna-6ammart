<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlannerEventGiftContribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_event_gift_id',
        'planner_event_attendee_id',
        'order_id',
        'contributor_name',
        'contributor_email',
        'amount',
        'status',
        'note',
    ];

    protected $casts = [
        'amount' => 'float',
    ];

    public function gift(): BelongsTo
    {
        return $this->belongsTo(PlannerEventGift::class, 'planner_event_gift_id');
    }

    public function attendee(): BelongsTo
    {
        return $this->belongsTo(PlannerEventAttendee::class, 'planner_event_attendee_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}