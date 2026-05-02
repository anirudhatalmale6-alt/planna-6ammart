<?php

namespace App\Models;

use App\CentralLogics\Helpers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlannerEventGift extends Model
{
    use HasFactory;

    protected $fillable = [
        'planner_event_id',
        'gift_product_id',
        'target_amount',
        'pledged_amount',
        'contribution_mode',
        'status',
    ];

    protected $casts = [
        'target_amount' => 'float',
        'pledged_amount' => 'float',
    ];

    protected $appends = ['remaining_amount', 'progress_percentage'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(GiftProduct::class, 'gift_product_id');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(PlannerEventGiftContribution::class, 'planner_event_gift_id')->latest();
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, (float) $this->target_amount - (float) $this->pledged_amount);
    }

    public function getProgressPercentageAttribute(): int
    {
        if ((float) $this->target_amount <= 0) {
            return 0;
        }
        return (int) min(100, round(((float) $this->pledged_amount / (float) $this->target_amount) * 100));
    }
}