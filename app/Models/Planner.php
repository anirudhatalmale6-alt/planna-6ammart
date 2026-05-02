<?php

namespace App\Models;

use App\CentralLogics\Helpers;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Planner extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'user_id',
        'f_name',
        'l_name',
        'company_name',
        'phone',
        'address',
        'latitude',
        'longitude',
        'website',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'youtube_url',
        'linkedin_url',
        'bio',
        'experience_years',
        'identity_type',
        'identity_number',
        'kyc_documents',
        'kyc_status',
        'kyc_submitted_at',
        'kyc_verified_at',
        'kyc_notes',
        'slug',
        'specialties',
        'service_areas',
        'profile_image',
        'cover_image',
        'rating',
        'is_featured',
        'email',
        'image',
        'password',
        'login_medium',
        'social_id',
        'temp_token',
        'remember_token',
        'login_remember_token',
        'status',
        'is_email_verified',
        'is_logged_in',
        'last_logged_in_at',
        'onboarding_completed_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'login_remember_token',
    ];

    protected $casts = [
        'status' => 'boolean',
        'is_email_verified' => 'boolean',
        'is_logged_in' => 'boolean',
        'last_logged_in_at' => 'datetime',
        'onboarding_completed_at' => 'datetime',
        'kyc_documents' => 'array',
        'kyc_submitted_at' => 'datetime',
        'kyc_verified_at' => 'datetime',
        'rating' => 'decimal:2',
        'is_featured' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    protected $appends = ['image_full_url', 'profile_image_url', 'cover_image_url', 'specialties_list', 'service_areas_list', 'display_name', 'social_links'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function clients(): HasMany
    {
        return $this->hasMany(PlannerClient::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(PlannerEvent::class);
    }

    public function eventOwners(): HasManyThrough
    {
        return $this->hasManyThrough(PlannerEventOwner::class, PlannerEvent::class);
    }

    public function hireRequests(): HasMany
    {
        return $this->hasMany(PlannerHireRequest::class)->latest();
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(PlannerSubscription::class)->latest();
    }

    public function currentSubscription(): HasOne
    {
        return $this->hasOne(PlannerSubscription::class)
            ->where('status', 'active')
            ->latestOfMany();
    }

    public function monetizationTransactions(): HasMany
    {
        return $this->hasMany(PlannerMonetizationTransaction::class)->latest();
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(PlannerPortfolio::class)->latest();
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable')->latest();
    }

    public function storage()
    {
        return $this->morphMany(Storage::class, 'data');
    }

    public function getImageFullUrlAttribute(): ?string
    {
        $value = $this->image;
        if (count($this->storage) > 0) {
            foreach ($this->storage as $storage) {
                if ($storage['key'] == 'image') {
                    return Helpers::get_full_url('planner', $value, $storage['value']);
                }
            }
        }

        return Helpers::get_full_url('planner', $value, 'public');
    }

    public function getProfileImageUrlAttribute(): ?string
    {
        if ($this->profile_image) {
            if (filter_var($this->profile_image, FILTER_VALIDATE_URL)) {
                return $this->profile_image;
            }

            return asset(ltrim($this->profile_image, '/'));
        }

        return $this->image_full_url ?: asset('public/assets/admin/img/160x160/img2.jpg');
    }

    public function getCoverImageUrlAttribute(): ?string
    {
        if ($this->cover_image) {
            if (filter_var($this->cover_image, FILTER_VALIDATE_URL)) {
                return $this->cover_image;
            }

            return asset(ltrim($this->cover_image, '/'));
        }

        return $this->profile_image_url;
    }

    public function getSpecialtiesListAttribute(): array
    {
        return $this->explodeMarketplaceField($this->specialties);
    }

    public function getServiceAreasListAttribute(): array
    {
        return $this->explodeMarketplaceField($this->service_areas);
    }

    public function getDisplayNameAttribute(): string
    {
        $fullName = trim($this->f_name . ' ' . $this->l_name);

        return $this->company_name ?: ($fullName !== '' ? $fullName : 'Planner');
    }

    public function getSocialLinksAttribute(): array
    {
        return array_values(array_filter([
            ['label' => 'Website', 'url' => $this->website],
            ['label' => 'Instagram', 'url' => $this->instagram_url],
            ['label' => 'Facebook', 'url' => $this->facebook_url],
            ['label' => 'TikTok', 'url' => $this->tiktok_url],
            ['label' => 'YouTube', 'url' => $this->youtube_url],
            ['label' => 'LinkedIn', 'url' => $this->linkedin_url],
        ], fn ($social) => !empty($social['url'])));
    }

    public function scopeMarketplaceVisible($query)
    {
        return $query->where('status', true)->whereNotNull('slug');
    }

    protected static function booted(): void
    {
        static::addGlobalScope('storage', function ($builder) {
            $builder->with('storage');
        });
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function ($model) {
            if (!$model->slug || $model->isDirty('slug')) {
                $model->slug = static::buildUniqueSlug($model, $model->slug ?: $model->company_name ?: trim($model->f_name . ' ' . $model->l_name));
            }
        });

        static::saved(function ($model) {
            if ($model->isDirty('image')) {
                $value = Helpers::getDisk();

                DB::table('storages')->updateOrInsert([
                    'data_type' => get_class($model),
                    'data_id' => $model->id,
                    'key' => 'image',
                ], [
                    'value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    protected static function buildUniqueSlug(self $planner, ?string $source): string
    {
        $baseSlug = Str::slug($source ?: 'planner');
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'planner';
        $slug = $baseSlug;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($planner->exists, fn ($query) => $query->where('id', '!=', $planner->id))
            ->exists()) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    protected function explodeMarketplaceField(?string $value): array
    {
        if (!$value) {
            return [];
        }

        return collect(preg_split('/\s*,\s*/', $value))
            ->filter()
            ->values()
            ->all();
    }
}