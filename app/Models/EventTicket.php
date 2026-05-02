<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventTicket extends Model
{
    use HasFactory;

    protected $table = 'event_tickets';

    protected $fillable = [
        'event_id',
        'planner_event_package_id',
        'name',
        'description',
        'price',
        'quantity',
        'sold',
        'sale_start',
        'sale_end',
        'status',
    ];

    protected $casts = [
        'price' => 'float',
        'quantity' => 'integer',
        'sold' => 'integer',
        'sale_start' => 'datetime',
        'sale_end' => 'datetime',
    ];

    protected $appends = [
        'remaining_quantity',
        'is_on_sale',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'event_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(PlannerEventPackage::class, 'planner_event_package_id');
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(PlannerEventAttendee::class, 'planner_event_ticket_type_id');
    }

    public function getRemainingQuantityAttribute(): int
    {
        return max(0, (int) $this->quantity - (int) $this->sold);
    }

    public function getIsOnSaleAttribute(): bool
    {
        if ($this->status === 'draft' || $this->status === 'sold_out') {
            return false;
        }

        $now = now();

        if ($this->sale_start && $now->lt($this->sale_start)) {
            return false;
        }

        if ($this->sale_end && $now->gt($this->sale_end)) {
            return false;
        }

        return $this->remaining_quantity > 0;
    }

    public function canPurchase(int $quantity = 1): bool
    {
        return $quantity > 0 && $this->is_on_sale && $this->remaining_quantity >= $quantity;
    }
}