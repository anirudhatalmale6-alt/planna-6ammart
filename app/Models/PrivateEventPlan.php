<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrivateEventPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'event_type',
        'brief',
        'statuses',
    ];

    protected $casts = [
        'brief' => 'array',
        'statuses' => 'array',
    ];
}