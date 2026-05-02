<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlannerEventOwner extends Model
{
    use HasFactory;

    public const ROLE_CLIENT = 'client';
    public const ROLE_COUPLE = 'couple';
    public const ROLE_FAMILY = 'family';
    public const ROLE_SPONSOR = 'sponsor';
    public const ROLE_CORPORATE = 'corporate_stakeholder';

    protected $fillable = [
        'planner_event_id',
        'user_id',
        'name',
        'email',
        'phone',
        'relationship_label',
        'owner_role',
        'permissions',
        'status',
        'access_token',
        'delivery_channels',
        'email_sent_at',
        'whatsapp_sent_at',
        'invited_at',
        'accepted_at',
    ];

    protected $casts = [
        'permissions' => 'array',
        'delivery_channels' => 'array',
        'email_sent_at' => 'datetime',
        'whatsapp_sent_at' => 'datetime',
        'invited_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(PlannerEvent::class, 'planner_event_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(PlannerEventComment::class)->latest();
    }

    public static function roleOptions(): array
    {
        return [
            self::ROLE_CLIENT => 'Client',
            self::ROLE_COUPLE => 'Couple',
            self::ROLE_FAMILY => 'Family',
            self::ROLE_SPONSOR => 'Sponsor',
            self::ROLE_CORPORATE => 'Corporate stakeholder',
        ];
    }

    public static function permissionOptions(): array
    {
        return [
            'view_progress' => 'View progress',
            'comment' => 'Comment on updates',
            'approve' => 'Approve milestones and tasks',
            'upload' => 'Upload attachments',
        ];
    }

    public static function defaultPermissions(string $role): array
    {
        return match ($role) {
            self::ROLE_COUPLE, self::ROLE_CLIENT => ['view_progress', 'comment', 'approve', 'upload'],
            self::ROLE_FAMILY => ['view_progress', 'comment', 'upload'],
            self::ROLE_SPONSOR => ['view_progress', 'comment', 'approve'],
            self::ROLE_CORPORATE => ['view_progress', 'comment', 'approve', 'upload'],
            default => ['view_progress'],
        };
    }

    public static function normalizePermissions(string $role, ?array $permissions = null): array
    {
        $validPermissions = array_keys(self::permissionOptions());
        $permissions = array_values(array_intersect($permissions ?: self::defaultPermissions($role), $validPermissions));

        return empty($permissions) ? self::defaultPermissions($role) : $permissions;
    }

    public function getGrantedPermissionsAttribute(): array
    {
        return self::normalizePermissions($this->owner_role ?: self::ROLE_CLIENT, $this->permissions);
    }

    public function allows(string $permission): bool
    {
        return in_array($permission, $this->granted_permissions, true);
    }
}