<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class EventServiceCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $category) {
            if (!$category->slug && $category->name) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function vendors(): HasMany
    {
        return $this->hasMany(EventServiceVendor::class)->orderBy('vendor_name');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(PlannerEventTask::class)->orderBy('due_date')->orderBy('id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(PlannerEventVendorAssignment::class)->latest();
    }
}