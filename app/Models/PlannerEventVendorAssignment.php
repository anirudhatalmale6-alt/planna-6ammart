<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlannerEventVendorAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_event_id',
        'planner_event_task_id',
        'vendor_id',
        'event_service_vendor_id',
        'event_service_category_id',
        'service_category',
        'vendor_name',
        'vendor_email',
        'vendor_phone',
        'status',
        'notes',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(PlannerEventTask::class, 'planner_event_task_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EventServiceCategory::class, 'event_service_category_id');
    }

    public function serviceVendor(): BelongsTo
    {
        return $this->belongsTo(EventServiceVendor::class, 'event_service_vendor_id');
    }

    public function getServiceCategoryLabelAttribute(): string
    {
        return $this->category?->name ?: (string) $this->service_category;
    }
}