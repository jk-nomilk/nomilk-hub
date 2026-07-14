<?php

namespace App\Models;

use Database\Factories\SiteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Site extends Model
{
    /** @use HasFactory<SiteFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_id',
        'plan_id',
        'name',
        'domain',
        'color',
        'icon_source',
        'icon_image',
        'type',
        'php_version',
        'database_name',
        'database_user',
        'database_host',
        'database_password',
        'multisite',
        'plan',
        'status',
        'deployed_at',
        'notes',
        'env_variables',
        'deployment_script',
        'auto_update',
        'auto_update_core',
        'auto_update_plugins',
        'auto_update_mu_plugins',
        'auto_update_themes',
        'auto_update_schedule',
        'protected',
        'launched_at',
    ];

    protected function casts(): array
    {
        return [
            'multisite' => 'boolean',
            'auto_update' => 'boolean',
            'auto_update_core' => 'boolean',
            'auto_update_plugins' => 'boolean',
            'auto_update_mu_plugins' => 'boolean',
            'auto_update_themes' => 'boolean',
            'protected' => 'boolean',
            'deployed_at' => 'datetime',
            'launched_at' => 'datetime',
            'database_password' => 'encrypted',
            'env_variables' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function updateRuns(): HasMany
    {
        return $this->hasMany(SiteUpdateRun::class);
    }

    public function latestUpdateRun(): HasOne
    {
        return $this->hasOne(SiteUpdateRun::class)->latestOfMany();
    }

    public function updateLogs(): HasMany
    {
        return $this->hasMany(SiteUpdateLog::class);
    }

    public function iconUrl(): ?string
    {
        return match ($this->icon_source) {
            'upload' => $this->icon_image ? Storage::url($this->icon_image) : null,
            'auto' => "https://www.google.com/s2/favicons?domain={$this->domain}&sz=64",
            default => null,
        };
    }
}
