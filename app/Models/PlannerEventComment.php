<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PlannerEventComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_event_id',
        'planner_event_owner_id',
        'commentable_type',
        'commentable_id',
        'author_type',
        'author_name',
        'body',
        'approval_action',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(PlannerEventOwner::class, 'planner_event_owner_id');
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(PlannerEventAttachment::class)->latest();
    }
}