<?php

namespace App\Models;

use Database\Factories\SiteUpdateLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteUpdateLog extends Model
{
    /** @use HasFactory<SiteUpdateLogFactory> */
    use HasFactory;

    protected $fillable = [
        'site_id',
        'site_update_run_id',
        'type',
        'name',
        'version_from',
        'version_to',
        'status',
        'error_message',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function run(): BelongsTo
    {
        return $this->belongsTo(SiteUpdateRun::class, 'site_update_run_id');
    }
}
