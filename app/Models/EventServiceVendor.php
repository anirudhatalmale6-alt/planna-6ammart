<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class EventServiceVendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'slug',
        'event_service_category_id',
        'service_category',
        'vendor_name',
        'short_description',
        'minimum_price',
        'maximum_price',
        'rating',
        'contact_email',
        'contact_phone',
        'service_location',
        'latitude',
        'longitude',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'minimum_price' => 'decimal:2',
        'maximum_price' => 'decimal:2',
        'rating' => 'decimal:2',
        'latitude' => 'float',
        'longitude' => 'float',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $appends = ['public_profile_image_url'];

    protected static function booted(): void
    {
        static::saving(function (self $catalogVendor) {
            if (! $catalogVendor->slug || $catalogVendor->isDirty('vendor_name')) {
                $catalogVendor->slug = static::buildUniqueSlug($catalogVendor, $catalogVendor->slug ?: $catalogVendor->vendor_name);
            }
        });
    }

    public function scopeWithinBudget(Builder $query, float $budget): Builder
    {
        return $query->where('is_active', true)->where('minimum_price', '<=', $budget);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EventServiceCategory::class, 'event_service_category_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(PlannerEventVendorAssignment::class, 'event_service_vendor_id');
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable')->latest();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(PlannerEventTask::class, 'event_service_category_id', 'event_service_category_id');
    }

    public function getServiceCategoryLabelAttribute(): string
    {
        return $this->category?->name ?: (string) $this->service_category;
    }

    public function getPriceRangeLabelAttribute(): string
    {
        return 'N' . number_format((float) $this->minimum_price, 0) . ' - N' . number_format((float) $this->maximum_price, 0);
    }

    public function getPublicProfileImageUrlAttribute(): string
    {
        if ($this->vendor?->store?->logo_full_url) {
            return $this->vendor->store->logo_full_url;
        }

        if ($this->vendor?->image_full_url) {
            return $this->vendor->image_full_url;
        }

        return asset('public/assets/admin/img/160x160/img1.jpg');
    }

    public function isAvailableForDate($date): bool
    {
        if (blank($date)) {
            return true;
        }

        $bookingDate = Carbon::parse($date)->toDateString();

        return ! $this->assignments()
            ->whereIn('status', ['booked', 'completed'])
            ->whereHas('event', function ($query) use ($bookingDate) {
                $query->whereDate('event_date', $bookingDate);
            })
            ->exists();
    }

    public static function sliderBounds(?float $currentBudget = null): array
    {
        $minPrice = (float) (static::query()->min('minimum_price') ?? 100000);
        $maxPrice = (float) (static::query()->max('maximum_price') ?? 5000000);
        $currentBudget = max((float) ($currentBudget ?? $minPrice), $minPrice);
        $max = max($maxPrice, $currentBudget);
        $step = 100000;

        return [
            'min' => (int) floor($minPrice / $step) * $step,
            'max' => (int) ceil($max / $step) * $step,
            'step' => $step,
        ];
    }

    protected static function buildUniqueSlug(self $catalogVendor, ?string $source): string
    {
        $baseSlug = Str::slug($source ?: 'vendor');
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'vendor';
        $slug = $baseSlug;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($catalogVendor->exists, fn ($query) => $query->where('id', '!=', $catalogVendor->id))
            ->exists()) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }
}