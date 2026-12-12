<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'status',
        'running_hours',
    ];

    public function components(): HasMany
    {
        return $this->hasMany(AssetComponent::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(LogData::class);
    }

    public function todos(): HasMany
    {
        return $this->hasMany(TodoTask::class);
    }
}
