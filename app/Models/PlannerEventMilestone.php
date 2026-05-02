<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class PlannerEventMilestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_event_id',
        'title',
        'description',
        'status',
        'approval_status',
        'approved_by_owner_id',
        'approved_at',
        'due_date',
        'sort_order',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'due_date' => 'date',
    ];

    protected $appends = ['progress_percentage'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(PlannerEventTask::class, 'planner_event_milestone_id')->orderBy('due_date')->orderBy('id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(PlannerEventOwner::class, 'approved_by_owner_id');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(PlannerEventComment::class, 'commentable')->latest();
    }

    public function getProgressPercentageAttribute(): int
    {
        $tasks = $this->relationLoaded('tasks') ? $this->tasks : $this->tasks()->get(['completion_percentage']);
        if ($tasks->isEmpty()) {
            return 0;
        }

        return (int) round($tasks->avg('completion_percentage'));
    }
}