<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetComponent;
use App\Models\LogData;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class KpiCalculatorService
{
    public const TARGET_MTBF_HOURS = 100.0;
    public const TARGET_MTTR_HOURS = 4.0;

    public function getSummary(): array
    {
        $assets = Asset::with('components')->orderBy('code')->get();
        $since30Days = Carbon::now()->subDays(30)->startOfDay();

        $allDamage = LogData::with(['asset', 'component'])
            ->where('type', 'DAMAGE')
            ->orderByDesc('log_date')
            ->get();

        $allMaint = LogData::with(['asset', 'component'])
            ->where('type', 'MAINTENANCE')
            ->orderByDesc('log_date')
            ->get();

        $allOps = LogData::with(['asset'])
            ->where('type', 'OPERATION')
            ->orderByDesc('log_date')
            ->get();

        // 30-day window KPIs
        $damage30 = $allDamage->filter(fn ($l) => $l->log_date && $l->log_date->gte($since30Days));
        $maint30 = $allMaint->filter(fn ($l) => $l->log_date && $l->log_date->gte($since30Days));
        $ops30 = $allOps->filter(fn ($l) => $l->log_date && $l->log_date->gte($since30Days));

        $overall = $this->computeKpiMetrics($ops30, $damage30, $maint30);

        $assetBreakdown = $assets->map(function (Asset $asset) use ($ops30, $damage30, $maint30) {
            $aOps = $ops30->where('asset_id', $asset->id);
            $aDmg = $damage30->where('asset_id', $asset->id);
            $aMnt = $maint30->where('asset_id', $asset->id);
            $metrics = $this->computeKpiMetrics($aOps, $aDmg, $aMnt);
            $ews = $this->evaluateEws($metrics);

            return array_merge($metrics, [
                'id' => $asset->id,
                'code' => $asset->code,
                'name' => $asset->name,
                'type' => $asset->type,
                'status' => $ews['overall_label'],
                'ews' => $ews,
                'running_hours' => $metrics['operational_hours'],
                'incidents' => $metrics['damage_frequency'],
            ]);
        })->values()->all();

        $monthlySeries = $this->buildMonthlySeries($allOps, $allDamage, $allMaint);
        $priorities = $this->buildMaintenancePriorities($allDamage, $allMaint);

        return [
            'mtbf' => $overall['mtbf'],
            'mttr' => $overall['mttr'],
            'availability' => $overall['availability'],
            'pm_compliance' => $overall['pm_compliance'],
            'pm_closed' => $overall['pm_closed'],
            'pm_open' => $overall['pm_open'],
            'total_failures' => $overall['damage_frequency'],
            'total_downtime_hours' => $overall['downtime_hours'],
            'operational_hours' => $overall['operational_hours'],
            'monthly' => $monthlySeries,
            'asset_breakdown' => $assetBreakdown,
            'priorities' => $priorities,
            'damage_logs' => $allDamage->values(),
            'maintenance_logs' => $allMaint->values(),
            'operation_logs' => $allOps->values(),
        ];
    }

    public function getMonthlyDamageReport(?string $month = null): array
    {
        $summary = $this->getSummary();
        $assets = Asset::orderBy('code')->get();
        $allDamage = $summary['damage_logs'];

        // Build list of selectable months (last 6 months + any month in damage logs)
        $monthKeys = collect();
        for ($i = 0; $i < 6; $i++) {
            $monthKeys->push(Carbon::now()->subMonths($i)->format('Y-m'));
        }
        foreach ($allDamage as $log) {
            if ($log->log_date) {
                $monthKeys->push($log->log_date->format('Y-m'));
            }
        }
        $availableMonths = $monthKeys->unique()->sortDesc()->values()->map(function ($ym) {
            return [
                'value' => $ym,
                'label' => Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y'),
            ];
        })->all();

        $selectedMonth = $month ?: Carbon::now()->format('Y-m');

        if ($selectedMonth === 'all') {
            $filteredLogs = $allDamage;
            $periodDays = 30;
            $periodLabel = 'Semua Bulan';
        } else {
            $filteredLogs = $allDamage->filter(fn ($l) => $l->log_date?->format('Y-m') === $selectedMonth)->values();
            $parsed = Carbon::createFromFormat('Y-m', $selectedMonth);
            $periodDays = $parsed->daysInMonth;
            $periodLabel = $parsed->translatedFormat('F Y');
        }

        $totalFailures = $filteredLogs->count();
        $totalDowntimeMinutes = $filteredLogs->sum(function (LogData $log) {
            if ($log->failure_start_at && $log->repair_end_at) {
                return max(0, $log->failure_start_at->diffInMinutes($log->repair_end_at));
            }
            return (int) $log->downtime_minutes;
        });
        $totalDowntimeHours = round($totalDowntimeMinutes / 60, 2);

        $assetBreakdown = $assets->map(function (Asset $asset) use ($filteredLogs) {
            $aLogs = $filteredLogs->where('asset_id', $asset->id);
            $mins = $aLogs->sum(function (LogData $log) {
                if ($log->failure_start_at && $log->repair_end_at) {
                    return max(0, $log->failure_start_at->diffInMinutes($log->repair_end_at));
                }
                return (int) $log->downtime_minutes;
            });

            return [
                'name' => $asset->name,
                'damage_frequency' => $aLogs->count(),
                'downtime_hours' => round($mins / 60, 2),
            ];
        })->values()->all();

        return [
            'selected_month' => $selectedMonth,
            'period_label' => $periodLabel,
            'period_days' => $periodDays,
            'available_months' => $availableMonths,
            'total_failures' => $totalFailures,
            'total_downtime_hours' => $totalDowntimeHours,
            'damage_logs' => $filteredLogs,
            'asset_breakdown' => $assetBreakdown,
            'monthly' => $summary['monthly'],
        ];
    }

    public function computeKpiMetrics(Collection $ops, Collection $damage, Collection $maint): array
    {
        // Operational hours from OPERATION logs
        $opMinutes = $ops->sum(function (LogData $log) {
            if ($log->operation_start_at && $log->operation_end_at) {
                return max(0, $log->operation_start_at->diffInMinutes($log->operation_end_at));
            }
            return 0;
        });
        $operationalHours = round($opMinutes / 60, 2);

        // Damage frequency & downtime hours from DAMAGE logs
        $damageCount = $damage->count();
        $damageMinutes = $damage->sum(function (LogData $log) {
            if ($log->failure_start_at && $log->repair_end_at) {
                return max(0, $log->failure_start_at->diffInMinutes($log->repair_end_at));
            }
            return (int) $log->downtime_minutes;
        });
        $downtimeHours = round($damageMinutes / 60, 2);

        // MTBF = Waktu operasional / Jumlah kerusakan
        $mtbf = $damageCount > 0 ? round($operationalHours / $damageCount, 2) : $operationalHours;

        // MTTR = Waktu perbaikan (Maintenance / Damage) / Jumlah kerusakan
        $repairMinutes = $maint->sum(function (LogData $log) {
            if ($log->actual_start_at && $log->maintenance_end_at) {
                return max(0, $log->actual_start_at->diffInMinutes($log->maintenance_end_at));
            }
            return 0;
        });
        $repairHours = $repairMinutes > 0 ? round($repairMinutes / 60, 2) : $downtimeHours;
        $mttr = $damageCount > 0 ? round($repairHours / $damageCount, 2) : 0.0;

        // Availability = MTBF / (MTBF + MTTR) * 100%
        $availability = ($mtbf + $mttr) > 0
            ? round(($mtbf / ($mtbf + $mttr)) * 100, 2)
            : 100.0;

        // PM Compliance = Jumlah PM Terlaksana (CLOSED) / Jumlah PM Terjadwal * 100%
        $pmTotal = $maint->count();
        $pmClosed = $maint->where('status', 'CLOSED')->count();
        $pmCompliance = $pmTotal > 0 ? round(($pmClosed / $pmTotal) * 100, 1) : 100.0;

        return [
            'operational_hours' => $operationalHours,
            'damage_frequency' => $damageCount,
            'downtime_hours' => $downtimeHours,
            'mtbf' => $mtbf,
            'mttr' => $mttr,
            'availability' => $availability,
            'pm_compliance' => $pmCompliance,
            'pm_closed' => $pmClosed,
            'pm_open' => max($pmTotal - $pmClosed, 0),
        ];
    }

    public function evaluateEws(array $metrics): array
    {
        $freq = $metrics['damage_frequency'];
        $freqColor = $freq >= 3 ? 'merah' : ($freq === 2 ? 'kuning' : 'hijau');

        $down = $metrics['downtime_hours'];
        $downColor = $down >= 16 ? 'merah' : ($down >= 8 ? 'kuning' : 'hijau');

        $mtbfPct = self::TARGET_MTBF_HOURS > 0 ? round(($metrics['mtbf'] / self::TARGET_MTBF_HOURS) * 100, 1) : 100.0;
        $mtbfColor = $mtbfPct < 70 ? 'merah' : ($mtbfPct < 90 ? 'kuning' : 'hijau');

        $mttrPct = self::TARGET_MTTR_HOURS > 0 ? round(($metrics['mttr'] / self::TARGET_MTTR_HOURS) * 100, 1) : 0.0;
        $mttrColor = $mttrPct >= 150 ? 'merah' : ($mttrPct >= 110 ? 'kuning' : 'hijau');

        $avail = $metrics['availability'];
        $availColor = $avail < 90 ? 'merah' : ($avail < 95 ? 'kuning' : 'hijau');

        $pm = $metrics['pm_compliance'];
        $pmColor = $pm < 75 ? 'merah' : ($pm < 90 ? 'kuning' : 'hijau');

        $colors = [$freqColor, $downColor, $mtbfColor, $mttrColor, $availColor, $pmColor];
        $overall = in_array('merah', $colors, true) ? 'merah' : (in_array('kuning', $colors, true) ? 'kuning' : 'hijau');
        $overallLabel = match ($overall) {
            'merah' => 'Critical',
            'kuning' => 'Warning',
            default => 'Normal',
        };

        return [
            'overall' => $overall,
            'overall_label' => $overallLabel,
            'indicators' => [
                ['label' => 'Frekuensi Kerusakan (30 hari)', 'value' => $freq . ' kejadian', 'green' => '0 – 1', 'yellow' => '2', 'red' => '≥ 3', 'color' => $freqColor],
                ['label' => 'Total Downtime (jam/30 hari)', 'value' => $down . ' jam', 'green' => '< 8', 'yellow' => '8 – 16', 'red' => '≥ 16', 'color' => $downColor],
                ['label' => 'MTBF (% Target)', 'value' => $metrics['mtbf'] . ' jam (' . $mtbfPct . '%)', 'green' => '≥ 90%', 'yellow' => '70% – 90%', 'red' => '< 70%', 'color' => $mtbfColor],
                ['label' => 'MTTR (% Target)', 'value' => $metrics['mttr'] . ' jam (' . $mttrPct . '%)', 'green' => '< 110%', 'yellow' => '110% – 150%', 'red' => '≥ 150%', 'color' => $mttrColor],
                ['label' => 'Availability', 'value' => $avail . '%', 'green' => '≥ 95%', 'yellow' => '90% – 95%', 'red' => '< 90%', 'color' => $availColor],
                ['label' => 'PM Compliance', 'value' => $pm . '%', 'green' => '≥ 90%', 'yellow' => '75% – 90%', 'red' => '< 75%', 'color' => $pmColor],
            ],
        ];
    }

    public function buildMaintenancePriorities(Collection $damageLogs, Collection $maintLogs): array
    {
        $components = AssetComponent::with('asset')->get();
        $today = Carbon::now()->startOfDay();

        $rows = $components->map(function (AssetComponent $comp) use ($damageLogs, $maintLogs, $today) {
            $openDamage = $damageLogs
                ->where('component_id', $comp->id)
                ->where('status', 'OPEN')
                ->first();

            $lastMaint = $maintLogs
                ->where('component_id', $comp->id)
                ->where('status', 'CLOSED')
                ->sortByDesc(fn ($l) => $l->maintenance_end_at ?? $l->actual_start_at ?? $l->log_date)
                ->first();

            $intervalDays = (int) ($comp->interval_days ?: 90);

            if ($openDamage) {
                $nextSchedule = $today->copy();
                $isUrgentDamage = true;
                $status = 'Urgent (Damage)';
                $riskScore = 100;
            } else {
                $isUrgentDamage = false;
                $baseDate = $lastMaint
                    ? Carbon::parse($lastMaint->maintenance_end_at ?? $lastMaint->actual_start_at ?? $lastMaint->log_date)
                    : $today->copy();
                $nextSchedule = $baseDate->copy()->addDays($intervalDays);
                $daysLeft = $today->diffInDays($nextSchedule, false);

                if ($daysLeft <= 0) {
                    $status = 'Overdue';
                    $riskScore = 90;
                } elseif ($daysLeft <= 14) {
                    $status = 'Warning';
                    $riskScore = 70;
                } else {
                    $status = 'Normal';
                    $riskScore = max(10, 50 - min(40, (int) floor($daysLeft / 3)));
                }
            }

            return [
                'asset_id' => $comp->asset_id,
                'asset_code' => $comp->asset?->code ?? '-',
                'asset_name' => $comp->asset?->name ?? '-',
                'component_id' => $comp->id,
                'component_code' => $comp->code ?? '-',
                'component_name' => ($comp->code ? $comp->code . ' - ' : '') . $comp->name,
                'interval_days' => $intervalDays,
                'last_maintenance' => $lastMaint ? Carbon::parse($lastMaint->maintenance_end_at ?? $lastMaint->log_date)->format('Y-m-d') : '-',
                'date' => $nextSchedule->format('Y-m-d'),
                'scheduled_datetime' => $nextSchedule->setTime(9, 0)->format('Y-m-d\TH:i'),
                'is_urgent_damage' => $isUrgentDamage,
                'status' => $status,
                'risk_score' => $riskScore,
            ];
        })->sortBy([
            ['is_urgent_damage', 'desc'],
            ['date', 'asc'],
        ])->values();

        return $rows->map(function ($row, $idx) {
            $row['rank'] = $idx + 1;
            return $row;
        })->all();
    }

    private function buildMonthlySeries(Collection $opsLogs, Collection $damageLogs, Collection $maintLogs): array
    {
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $months->push(Carbon::now()->subMonths($i)->format('Y-m'));
        }

        $labels = [];
        $mttrData = [];
        $mtbfData = [];
        $availabilityData = [];
        $pmComplianceData = [];
        $damageFreqData = [];
        $downtimeData = [];

        foreach ($months as $ym) {
            $labels[] = Carbon::createFromFormat('Y-m', $ym)->format('M Y');
            $mOps = $opsLogs->filter(fn ($l) => $l->log_date?->format('Y-m') === $ym);
            $mDmg = $damageLogs->filter(fn ($l) => $l->log_date?->format('Y-m') === $ym);
            $mMnt = $maintLogs->filter(fn ($l) => $l->log_date?->format('Y-m') === $ym);

            $metrics = $this->computeKpiMetrics($mOps, $mDmg, $mMnt);
            $mttrData[] = $metrics['mttr'];
            $mtbfData[] = $metrics['mtbf'];
            $availabilityData[] = $metrics['availability'];
            $pmComplianceData[] = $metrics['pm_compliance'];
            $damageFreqData[] = $metrics['damage_frequency'];
            $downtimeData[] = $metrics['downtime_hours'];
        }

        return [
            'labels' => $labels,
            'mttr' => $mttrData,
            'mtbf' => $mtbfData,
            'availability' => $availabilityData,
            'pm_compliance' => $pmComplianceData,
            'damage_frequency' => $damageFreqData,
            'downtime_hours' => $downtimeData,
        ];
    }
}
