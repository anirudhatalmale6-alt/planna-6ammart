<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class PlannerEventTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_event_id',
        'planner_event_milestone_id',
        'task_name',
        'event_service_category_id',
        'title',
        'description',
        'status',
        'approval_status',
        'approved_by_owner_id',
        'approved_at',
        'completion_percentage',
        'due_date',
        'min_price',
        'max_price',
        'is_completed',
        'planner_event_vendor_assignment_id',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'completion_percentage' => 'integer',
        'due_date' => 'date',
        'min_price' => 'decimal:2',
        'max_price' => 'decimal:2',
        'is_completed' => 'boolean',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function milestone(): BelongsTo
    {
        return $this->belongsTo(PlannerEventMilestone::class, 'planner_event_milestone_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EventServiceCategory::class, 'event_service_category_id');
    }

    public function vendorAssignment(): BelongsTo
    {
        return $this->belongsTo(PlannerEventVendorAssignment::class, 'planner_event_vendor_assignment_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(PlannerEventOwner::class, 'approved_by_owner_id');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(PlannerEventComment::class, 'commentable')->latest();
    }

    public function getTaskNameAttribute($value): string
    {
        return (string) ($value ?: $this->attributes['title'] ?? '');
    }

    public function getServiceCategoryLabelAttribute(): ?string
    {
        return $this->category?->name;
    }

    public function getPriceRangeLabelAttribute(): string
    {
        if ($this->min_price === null && $this->max_price === null) {
            return 'Awaiting quotes';
        }

        return 'N' . number_format((float) ($this->min_price ?? 0), 0) . ' - N' . number_format((float) ($this->max_price ?? 0), 0);
    }
}