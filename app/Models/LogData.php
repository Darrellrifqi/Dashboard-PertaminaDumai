<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogData extends Model
{
    protected $table = 'log_data';

    protected $fillable = [
        'asset_id',
        'component_id',
        'user_id',
        'type',
        'log_date',
        'description',
        'status',
        'failure_start_at',
        'repair_end_at',
        'failure_mode',
        'failure_cause',
        'downtime_minutes',
        'scheduled_at',
        'actual_start_at',
        'operation_start_at',
        'operation_end_at',
        'maintenance_end_at',
    ];

    protected function casts(): array
    {
        return [
            'log_date' => 'date',
            'failure_start_at' => 'datetime',
            'repair_end_at' => 'datetime',
            'scheduled_at' => 'datetime',
            'actual_start_at' => 'datetime',
            'operation_start_at' => 'datetime',
            'operation_end_at' => 'datetime',
            'maintenance_end_at' => 'datetime',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(AssetComponent::class, 'component_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getDurationMinutesComputedAttribute(): ?int
    {
        if ($this->status !== 'CLOSED') {
            return null;
        }

        if ($this->type === 'OPERATION' && $this->operation_start_at && $this->operation_end_at) {
            return (int) max(0, $this->operation_start_at->diffInMinutes($this->operation_end_at));
        }

        if ($this->type === 'DAMAGE' && $this->failure_start_at && $this->repair_end_at) {
            return (int) max(0, $this->failure_start_at->diffInMinutes($this->repair_end_at));
        }

        if ($this->type === 'MAINTENANCE' && $this->actual_start_at && $this->maintenance_end_at) {
            return (int) max(0, $this->actual_start_at->diffInMinutes($this->maintenance_end_at));
        }

        return $this->downtime_minutes > 0 ? (int) $this->downtime_minutes : null;
    }

    public function getDurationLabelAttribute(): string
    {
        $minutes = $this->duration_minutes_computed;
        if ($minutes === null) {
            return '-';
        }

        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        if ($hours > 0 && $mins > 0) {
            return "{$hours} jam {$mins} menit";
        }
        if ($hours > 0) {
            return "{$hours} jam";
        }

        return "{$mins} menit";
    }
}
