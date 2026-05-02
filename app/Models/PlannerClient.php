<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PlannerClient extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_id',
        'name',
        'email',
        'phone',
        'company_name',
        'status',
        'notes',
    ];

    public function planner(): BelongsTo
    {
        return $this->belongsTo(Planner::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(PlannerEvent::class, 'planner_client_id');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'email', 'email');
    }

    public function hireRequests(): HasMany
    {
        return $this->hasMany(PlannerHireRequest::class);
    }
}