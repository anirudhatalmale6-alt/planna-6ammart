<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlannerEventPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_event_id',
        'name',
        'description',
        'price',
        'capacity',
        'status',
    ];

    protected $casts = [
        'price' => 'float',
        'capacity' => 'integer',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function ticketTypes(): HasMany
    {
        return $this->hasMany(PlannerEventTicketType::class, 'planner_event_package_id');
    }
}