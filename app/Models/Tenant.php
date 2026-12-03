<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUSPENDED = 'suspended';

    /**
     * Number of days a self-registered gym can use the platform before a
     * platform admin has to approve it.
     */
    public const TRIAL_DAYS = 7;

    protected $fillable = [
        'name',
        'slug',
        'domain',
        'db_name',
        'db_host',
        'db_port',
        'db_username',
        'db_password',
        'settings',
        'status',
        'trial_ends_at',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'db_port' => 'integer',
            'trial_ends_at' => 'datetime',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isSuspended(): bool
    {
        return $this->status === self::STATUS_SUSPENDED;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function hasTrialExpired(): bool
    {
        return $this->isPending()
            && ($this->trial_ends_at === null || $this->trial_ends_at->isPast());
    }

    public function isTrialing(): bool
    {
        return $this->isPending() && ! $this->hasTrialExpired();
    }

    public function canAccess(): bool
    {
        if ($this->isActive()) {
            return true;
        }

        return $this->isTrialing();
    }

    public function trialDaysLeft(): int
    {
        if (! $this->isTrialing()) {
            return 0;
        }

        return max(0, (int) ceil(now()->diffInMinutes($this->trial_ends_at, false) / 1440));
    }

    public function statusLabel(): string
    {
        return match (true) {
            $this->isActive() => 'Active',
            $this->isSuspended() => 'Suspended',
            $this->hasTrialExpired() => 'Trial expired',
            default => 'Pending trial',
        };
    }

    public function statusBadgeClass(): string
    {
        return match (true) {
            $this->isActive() => 'success',
            $this->isSuspended() => 'danger',
            $this->hasTrialExpired() => 'secondary',
            default => 'warning',
        };
    }
}
