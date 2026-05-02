<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int|null $planner_id
 * @property int|null $planner_client_id
 * @property string|null $title
 * @property string|null $slug
 * @property string|null $event_type
 * @property string|null $status
 * @property string|null $approval_status
 * @property \Illuminate\Support\Carbon|null $event_date
 * @property string|null $location
 * @property int|null $guest_capacity
 * @property float|null $budget_amount
 * @property string|null $notes
 * @property array<int, mixed>|null $gallery
 * @property bool $shared_gallery_enabled
 * @property bool $allow_attendee_gallery_uploads
 * @property bool $gift_registry_enabled
 * @property bool $is_featured
 * @property float|null $latitude
 * @property float|null $longitude
 * @property-read \App\Models\Planner|null $planner
 * @property-read \App\Models\PlannerClient|null $client
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PlannerEventTicketType> $ticketTypes
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PlannerEventAttendee> $attendees
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PlannerEventVendorAssignment> $vendorAssignments
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PlannerEventMedia> $approvedMedia
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PlannerEventGift> $gifts
 */
class PlannerEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_id',
        'planner_client_id',
        'title',
        'slug',
        'event_type',
        'status',
        'approval_status',
        'approval_notes',
        'reviewed_by_admin_id',
        'reviewed_at',
        'is_featured',
        'featured_by_admin_id',
        'featured_at',
        'event_date',
        'location',
        'guest_capacity',
        'budget_amount',
        'notes',
        'gallery',
        'cover_image_url',
        'shared_gallery_enabled',
        'allow_attendee_gallery_uploads',
        'gift_registry_enabled',
        'latitude',
        'longitude',
        'access_token',
        'listing_fee_amount',
        'listing_fee_status',
        'listing_fee_paid_at',
        'event_description',
        'public_event_category',
        'ticket_price',
        'ticket_sales_enabled',
        'views_count',
    ];

    protected $casts = [
        'event_date' => 'date',
        'budget_amount' => 'decimal:2',
        'gallery' => 'array',
        'cover_image_url' => 'string',
        'shared_gallery_enabled' => 'boolean',
        'allow_attendee_gallery_uploads' => 'boolean',
        'gift_registry_enabled' => 'boolean',
        'reviewed_at' => 'datetime',
        'is_featured' => 'boolean',
        'featured_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
        'listing_fee_amount' => 'float',
        'listing_fee_paid_at' => 'datetime',
        'ticket_price' => 'decimal:2',
        'ticket_sales_enabled' => 'boolean',
        'views_count' => 'integer',
    ];

    protected $appends = ['progress_percentage'];

    protected static function booted(): void
    {
        static::creating(function (PlannerEvent $event) {
            if (empty($event->slug) || empty($event->title)) {
                $event->slug = static::generateSlug($event->title ?? 'event');
            }

            if ($event->event_type === 'private' && empty($event->access_token)) {
                $event->access_token = static::generateAccessToken();
            }
        });

        static::saving(function (PlannerEvent $event) {
            if ($event->isDirty('title') || empty($event->slug)) {
                $event->slug = static::generateSlug($event->title ?? 'event', $event->id);
            }

            if ($event->event_type === 'private' && empty($event->access_token)) {
                $event->access_token = static::generateAccessToken();
            }
        });
    }

    public function planner(): BelongsTo
    {
        return $this->belongsTo(Planner::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(PlannerClient::class, 'planner_client_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by_admin_id');
    }

    public function featuringAdmin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'featured_by_admin_id');
    }

    public function owners(): HasMany
    {
        return $this->hasMany(PlannerEventOwner::class)->orderBy('name');
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(PlannerEventMilestone::class)->orderBy('sort_order')->orderBy('due_date');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(PlannerEventTask::class)->orderBy('due_date')->orderBy('id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(PlannerEventComment::class)->latest();
    }

    public function packages(): HasMany
    {
        return $this->hasMany(PlannerEventPackage::class)->latest();
    }

    public function ticketTypes(): HasMany
    {
        return $this->hasMany(PlannerEventTicketType::class, 'event_id')->latest();
    }

    public function tickets(): HasMany
    {
        return $this->ticketTypes();
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(PlannerEventAttendee::class)->latest();
    }

    public function vendorAssignments(): HasMany
    {
        return $this->hasMany(PlannerEventVendorAssignment::class)->latest();
    }

    public function media(): HasMany
    {
        return $this->hasMany(PlannerEventMedia::class)->latest();
    }

    public function approvedMedia(): HasMany
    {
        return $this->hasMany(PlannerEventMedia::class)->where('is_approved', true)->latest();
    }

    public function gifts(): HasMany
    {
        return $this->hasMany(PlannerEventGift::class)->latest();
    }

    public function taskVendorAssignments(): HasMany
    {
        return $this->hasMany(PlannerEventVendorAssignment::class)->whereNotNull('planner_event_task_id')->latest();
    }

    public function hireRequests(): HasMany
    {
        return $this->hasMany(PlannerHireRequest::class)->latest();
    }

    public function monetizationTransactions(): HasMany
    {
        return $this->hasMany(PlannerMonetizationTransaction::class, 'planner_event_id')->latest();
    }

    public static function generateAccessToken(): string
    {
        do {
            $token = bin2hex(random_bytes(32));
        } while (static::query()->where('access_token', $token)->exists());

        return $token;
    }

    public static function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        if ($baseSlug === '') {
            $baseSlug = 'event';
        }

        $slug = $baseSlug;
        $suffix = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function rotateAccessToken(): string
    {
        $token = static::generateAccessToken();
        $this->forceFill(['access_token' => $token])->save();

        return $token;
    }

    public function scopePrivateAccessible(Builder $query): Builder
    {
        return $query->where('event_type', 'private');
    }

    public function scopePubliclyListed(Builder $query): Builder
    {
        return $query
            ->where('event_type', '!=', 'private')
            ->where('approval_status', 'approved')
            ->whereIn('status', ['published', 'active']);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeApplyPublicFilters(Builder $query, array $filters): Builder
    {
        return $query
            ->when(! empty($filters['location']), function (Builder $builder) use ($filters) {
                $builder->where('location', 'like', '%'.trim((string) $filters['location']).'%');
            })
            ->when(! empty($filters['date']), function (Builder $builder) use ($filters) {
                $builder->whereDate('event_date', $filters['date']);
            })
            ->when(! empty($filters['event_type']), function (Builder $builder) use ($filters) {
                $builder->where('event_type', $filters['event_type']);
            });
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
