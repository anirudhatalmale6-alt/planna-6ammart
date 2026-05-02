<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlannerEventAttendee extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_event_id',
        'planner_event_ticket_type_id',
        'order_id',
        'registered_by_user_id',
        'name',
        'email',
        'phone',
        'seat_index',
        'status',
        'profile_completed',
        'registration_completed_at',
        'checked_in_at',
    ];

    protected $casts = [
        'profile_completed' => 'boolean',
        'registration_completed_at' => 'datetime',
        'checked_in_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(PlannerEventTicketType::class, 'planner_event_ticket_type_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by_user_id');
    }
}