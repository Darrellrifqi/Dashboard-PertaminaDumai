<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetComponent extends Model
{
    protected $fillable = [
        'asset_id',
        'code',
        'name',
        'interval_days',
        'kpi_name',
        'ews_status',
        'ews_value',
        'threshold_green',
        'threshold_yellow',
        'threshold_red',
        'notes',
        'updated_by',
    ];

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(LogData::class, 'component_id');
    }
}
