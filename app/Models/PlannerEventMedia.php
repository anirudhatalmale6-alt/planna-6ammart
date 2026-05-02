<?php

namespace App\Models;

use App\CentralLogics\Helpers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlannerEventMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_event_id',
        'planner_event_attendee_id',
        'planner_event_owner_id',
        'uploaded_by_type',
        'uploaded_by_name',
        'uploaded_by_email',
        'file_name',
        'media_type',
        'mime_type',
        'caption',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    protected $appends = ['file_url'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function attendee(): BelongsTo
    {
        return $this->belongsTo(PlannerEventAttendee::class, 'planner_event_attendee_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(PlannerEventOwner::class, 'planner_event_owner_id');
    }

    public function getFileUrlAttribute(): ?string
    {
        return Helpers::get_full_url('planner-event-gallery', $this->file_name, Helpers::getDisk());
    }
}