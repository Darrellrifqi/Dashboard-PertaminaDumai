<?php

namespace App\Http\Controllers;

use App\Models\AssetComponent;
use App\Services\KpiCalculatorService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(private readonly KpiCalculatorService $kpiService)
    {
    }

    public function index(): View
    {
        $kpi = $this->kpiService->getSummary();

        return view('dashboard.index', compact('kpi'));
    }

    public function mttr(): View
    {
        $kpi = $this->kpiService->getSummary();

        return view('dashboard.kpi.mttr', compact('kpi'));
    }

    public function mtbf(): View
    {
        $kpi = $this->kpiService->getSummary();

        return view('dashboard.kpi.mtbf', compact('kpi'));
    }

    public function availability(): View
    {
        $kpi = $this->kpiService->getSummary();

        return view('dashboard.kpi.availability', compact('kpi'));
    }

    public function pmCompliance(): View
    {
        $kpi = $this->kpiService->getSummary();

        return view('dashboard.kpi.pm-compliance', compact('kpi'));
    }

    public function priority(): View
    {
        $kpi = $this->kpiService->getSummary();

        return view('dashboard.kpi.priority', compact('kpi'));
    }

    public function damageFrequency(Request $request): View
    {
        $month = $request->query('month', now()->format('Y-m'));
        $kpi = $this->kpiService->getMonthlyDamageReport($month);

        return view('dashboard.kpi.damage-frequency', compact('kpi'));
    }

    public function totalDowntime(Request $request): View
    {
        $month = $request->query('month', now()->format('Y-m'));
        $kpi = $this->kpiService->getMonthlyDamageReport($month);

        return view('dashboard.kpi.total-downtime', compact('kpi'));
    }

    public function about(): View
    {
        return view('dashboard.about');
    }

    public function exportCsv(Request $request, string $type): StreamedResponse
    {
        $kpi = $this->kpiService->getSummary();
        $month = $request->query('month', now()->format('Y-m'));
        $monthlyReport = in_array($type, ['damage-frequency', 'total-downtime'], true)
            ? $this->kpiService->getMonthlyDamageReport($month)
            : null;
        $filename = "laporan-{$type}-" . ($monthlyReport ? $monthlyReport['selected_month'] . '-' : '') . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($type, $kpi, $monthlyReport) {
            $handle = fopen('php://output', 'w');

            switch ($type) {
                case 'mttr':
                    fputcsv($handle, ['Asset', 'Incident', 'Start Repair', 'End Repair', 'Downtime Duration (Minutes)', 'Status']);
                    foreach ($kpi['damage_logs'] as $log) {
                        fputcsv($handle, [
                            $log->asset?->name ?? '-',
                            $log->description,
                            $log->failure_start_at?->format('Y-m-d H:i') ?? '-',
                            $log->repair_end_at?->format('Y-m-d H:i') ?? '-',
                            $log->downtime_minutes,
                            $log->status,
                        ]);
                    }
                    break;

                case 'mtbf':
                    fputcsv($handle, ['Asset', 'Incident', 'Running Hours', 'Downtime Hours', 'MTBF (Hours)']);
                    foreach ($kpi['asset_breakdown'] as $row) {
                        fputcsv($handle, [
                            $row['name'],
                            $row['incidents'],
                            $row['running_hours'],
                            $row['downtime_hours'],
                            $row['mtbf'],
                        ]);
                    }
                    break;

                case 'availability':
                    fputcsv($handle, ['Asset', 'Status', 'MTBF (Hours)', 'MTTR (Hours)', 'Availability (%)']);
                    foreach ($kpi['asset_breakdown'] as $row) {
                        fputcsv($handle, [
                            $row['name'],
                            $row['status'],
                            $row['mtbf'],
                            $row['mttr'],
                            $row['availability'],
                        ]);
                    }
                    break;

                case 'pm-compliance':
                    fputcsv($handle, ['Asset', 'Component', 'Scheduled Date', 'Actual Execution', 'Status']);
                    foreach ($kpi['maintenance_logs'] as $log) {
                        fputcsv($handle, [
                            $log->asset?->name ?? '-',
                            $log->component?->name ?? '-',
                            $log->scheduled_at?->format('Y-m-d H:i') ?? '-',
                            $log->actual_start_at?->format('Y-m-d H:i') ?? '-',
                            $log->status,
                        ]);
                    }
                    break;

                case 'priority':
                    fputcsv($handle, ['Rank', 'Asset', 'Component', 'Status', 'Date', 'Risk Score']);
                    foreach ($kpi['priorities'] as $row) {
                        fputcsv($handle, [
                            $row['rank'],
                            $row['asset_name'],
                            $row['component_name'],
                            $row['status'],
                            $row['date'],
                            $row['risk_score'],
                        ]);
                    }
                    break;

                case 'damage-frequency':
                    fputcsv($handle, ['Asset', 'Component', 'Incident', 'Failure Start', 'Status']);
                    foreach ($monthlyReport['damage_logs'] as $log) {
                        fputcsv($handle, [
                            $log->asset?->name ?? '-',
                            $log->component ? ($log->component->code . ' - ' . $log->component->name) : '-',
                            $log->description,
                            $log->failure_start_at?->format('Y-m-d H:i') ?? '-',
                            $log->status,
                        ]);
                    }
                    break;

                case 'total-downtime':
                    fputcsv($handle, ['Asset', 'Component', 'Incident', 'Failure Start', 'Failure End', 'Downtime Duration']);
                    foreach ($monthlyReport['damage_logs'] as $log) {
                        fputcsv($handle, [
                            $log->asset?->name ?? '-',
                            $log->component ? ($log->component->code . ' - ' . $log->component->name) : '-',
                            $log->description,
                            $log->failure_start_at?->format('Y-m-d H:i') ?? '-',
                            $log->repair_end_at?->format('Y-m-d H:i') ?? '-',
                            $log->duration_label,
                        ]);
                    }
                    break;

                case 'ews':
                    fputcsv($handle, ['Asset Code', 'Asset Name', 'Worst Case EWS', 'Frekuensi Kerusakan', 'Downtime (Jam)', 'MTBF (Jam)', 'MTTR (Jam)', 'Availability (%)', 'PM Compliance (%)']);
                    foreach ($kpi['asset_breakdown'] as $row) {
                        fputcsv($handle, [
                            $row['code'],
                            $row['name'],
                            strtoupper($row['ews']['overall']),
                            $row['damage_frequency'],
                            $row['downtime_hours'],
                            $row['mtbf'],
                            $row['mttr'],
                            $row['availability'],
                            $row['pm_compliance'],
                        ]);
                    }
                    break;
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
