<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PlannerPortfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_id',
        'media_url',
        'description',
    ];

    protected $appends = ['media_full_url', 'is_video'];

    public function planner(): BelongsTo
    {
        return $this->belongsTo(Planner::class);
    }

    public function getMediaFullUrlAttribute(): string
    {
        if (Str::startsWith((string) $this->media_url, ['http://', 'https://'])) {
            return (string) $this->media_url;
        }

        return asset('public/storage/' . ltrim((string) $this->media_url, '/'));
    }

    public function getIsVideoAttribute(): bool
    {
        return in_array(strtolower(pathinfo((string) $this->media_url, PATHINFO_EXTENSION)), ['mp4', 'mov', 'avi', 'webm'], true);
    }
}