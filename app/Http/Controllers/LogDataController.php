<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetComponent;
use App\Models\LogData;
use App\Services\KpiCalculatorService;
use App\Services\LogExcelExportService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LogDataController extends Controller
{
    public function __construct(
        private readonly KpiCalculatorService $kpiService,
        private readonly LogExcelExportService $excelExportService
    ) {
    }

    public function index(Request $request): View
    {
        $typeFilter = $request->query('type');

        $query = LogData::with(['asset', 'component', 'user'])
            ->orderByDesc('log_date')
            ->orderByDesc('id');

        if (in_array($typeFilter, ['DAMAGE', 'OPERATION', 'MAINTENANCE'], true)) {
            $query->where('type', $typeFilter);
        } else {
            $typeFilter = '';
        }

        $logs = $query->get();

        return view('logs.index', compact('logs', 'typeFilter'));
    }

    public function create(): View
    {
        $assets = Asset::with('components')->orderBy('code')->get();
        $components = AssetComponent::orderBy('code')->get();
        $scheduleMap = $this->getScheduleMap();

        return view('logs.create', compact('assets', 'components', 'scheduleMap'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLog($request, isCreate: true);
        $type = $validated['type'];

        $logDate = $validated['log_date']
            ?? ($type === 'DAMAGE' && ! empty($validated['failure_start_at']) ? Carbon::parse($validated['failure_start_at'])->toDateString() : null)
            ?? ($type === 'MAINTENANCE' && ! empty($validated['actual_start_at']) ? Carbon::parse($validated['actual_start_at'])->toDateString() : null)
            ?? ($type === 'MAINTENANCE' && ! empty($validated['scheduled_at']) ? Carbon::parse($validated['scheduled_at'])->toDateString() : null)
            ?? now()->toDateString();

        $description = $validated['description']
            ?? match ($type) {
                'OPERATION' => 'Operasi fasilitas Jetty',
                'DAMAGE' => trim(($validated['failure_mode'] ?? 'Kerusakan komponen') . ' ' . ($validated['failure_cause'] ?? '')),
                'MAINTENANCE' => 'Pelaksanaan Preventive/Corrective Maintenance',
            };

        LogData::create([
            'asset_id' => $validated['asset_id'],
            'component_id' => $type === 'OPERATION' ? null : ($validated['component_id'] ?? null),
            'user_id' => Auth::id(),
            'type' => $type,
            'log_date' => $logDate,
            'description' => $description,
            'status' => 'OPEN',
            'operation_start_at' => $type === 'OPERATION' ? ($validated['operation_start_at'] ?? null) : null,
            'operation_end_at' => null,
            'failure_start_at' => $type === 'DAMAGE' ? ($validated['failure_start_at'] ?? null) : null,
            'repair_end_at' => null,
            'failure_mode' => $type === 'DAMAGE' ? ($validated['failure_mode'] ?? null) : null,
            'failure_cause' => $type === 'DAMAGE' ? ($validated['failure_cause'] ?? null) : null,
            'downtime_minutes' => 0,
            'scheduled_at' => $type === 'MAINTENANCE' ? ($validated['scheduled_at'] ?? null) : null,
            'actual_start_at' => $type === 'MAINTENANCE' ? ($validated['actual_start_at'] ?? null) : null,
            'maintenance_end_at' => null,
        ]);

        return redirect()->route('logs.index')->with('success', 'Log Data berhasil disimpan.');
    }

    public function show(LogData $log): View
    {
        $log->load(['asset', 'component', 'user']);

        return view('logs.show', compact('log'));
    }

    public function edit(LogData $log): View
    {
        $assets = Asset::with('components')->orderBy('code')->get();
        $components = AssetComponent::orderBy('code')->get();
        $scheduleMap = $this->getScheduleMap();

        return view('logs.edit', compact('log', 'assets', 'components', 'scheduleMap'));
    }

    public function update(Request $request, LogData $log): RedirectResponse
    {
        $validated = $this->validateLog($request, isCreate: false);
        $type = $validated['type'];

        $downtimeMinutes = 0;
        if ($type === 'DAMAGE' && ! empty($validated['failure_start_at']) && ! empty($log->repair_end_at)) {
            $downtimeMinutes = (int) max(0, Carbon::parse($validated['failure_start_at'])->diffInMinutes($log->repair_end_at));
        }

        $logDate = $validated['log_date']
            ?? ($type === 'DAMAGE' && ! empty($validated['failure_start_at']) ? Carbon::parse($validated['failure_start_at'])->toDateString() : null)
            ?? ($type === 'MAINTENANCE' && ! empty($validated['actual_start_at']) ? Carbon::parse($validated['actual_start_at'])->toDateString() : null)
            ?? $log->log_date?->toDateString()
            ?? now()->toDateString();

        $log->update([
            'asset_id' => $validated['asset_id'],
            'component_id' => $type === 'OPERATION' ? null : ($validated['component_id'] ?? null),
            'type' => $type,
            'log_date' => $logDate,
            'description' => $validated['description'] ?? $log->description,
            'status' => $validated['status'] ?? $log->status,
            'operation_start_at' => $type === 'OPERATION' ? ($validated['operation_start_at'] ?? null) : null,
            'operation_end_at' => $type === 'OPERATION' ? ($validated['operation_end_at'] ?? null) : null,
            'failure_start_at' => $type === 'DAMAGE' ? ($validated['failure_start_at'] ?? null) : null,
            'failure_mode' => $type === 'DAMAGE' ? ($validated['failure_mode'] ?? null) : null,
            'failure_cause' => $type === 'DAMAGE' ? ($validated['failure_cause'] ?? null) : null,
            'downtime_minutes' => $downtimeMinutes,
            'scheduled_at' => $type === 'MAINTENANCE' ? ($validated['scheduled_at'] ?? null) : null,
            'actual_start_at' => $type === 'MAINTENANCE' ? ($validated['actual_start_at'] ?? null) : null,
            'maintenance_end_at' => $type === 'MAINTENANCE' ? ($validated['maintenance_end_at'] ?? null) : null,
        ]);

        if ($type === 'MAINTENANCE' && $log->status === 'CLOSED' && $log->component_id) {
            $this->closeOpenDamageLogs($log->asset_id, $log->component_id, $log->maintenance_end_at ?? now());
        }

        return redirect()->route('logs.index')->with('success', 'Log Data berhasil diperbarui.');
    }

    public function completeForm(LogData $log): View
    {
        $log->load(['asset', 'component']);

        return view('logs.complete', compact('log'));
    }

    public function complete(Request $request, LogData $log): RedirectResponse
    {
        $validated = $request->validate([
            'completion_at' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $completionAt = Carbon::parse($validated['completion_at']);

        $desc = ! empty($validated['description']) ? $validated['description'] : $log->description;

        if ($log->type === 'OPERATION') {
            $log->update([
                'operation_end_at' => $completionAt,
                'description' => $desc,
                'status' => 'CLOSED',
            ]);
        } elseif ($log->type === 'MAINTENANCE') {
            $log->update([
                'maintenance_end_at' => $completionAt,
                'description' => $desc,
                'status' => 'CLOSED',
            ]);

            if ($log->component_id) {
                $this->closeOpenDamageLogs($log->asset_id, $log->component_id, $completionAt);
            }
        } else {
            $downtime = $log->failure_start_at
                ? (int) max(0, $log->failure_start_at->diffInMinutes($completionAt, false))
                : $log->downtime_minutes;

            $log->update([
                'repair_end_at' => $completionAt,
                'description' => $desc,
                'status' => 'CLOSED',
                'downtime_minutes' => $downtime,
            ]);
        }

        $durationLabel = $log->fresh()->duration_label;

        return redirect()->route('logs.index')->with('success', "Log Data berhasil di-update (selesai). Lama waktu: {$durationLabel}.");
    }

    public function exportCsv(Request $request): BinaryFileResponse
    {
        $typeFilter = $request->query('type');
        $query = LogData::with(['asset', 'component'])->orderBy('log_date')->orderBy('id');

        if (in_array($typeFilter, ['DAMAGE', 'OPERATION', 'MAINTENANCE'], true)) {
            $query->where('type', $typeFilter);
            $suffix = strtolower($typeFilter);
        } else {
            $typeFilter = '';
            $suffix = 'all';
        }

        $logs = $query->get();
        $tmpFile = $this->excelExportService->generateXlsx($logs, $typeFilter);
        $filename = "log-data-{$suffix}-" . now()->format('Ymd-His') . '.xlsx';

        return response()->download($tmpFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function destroy(LogData $log): RedirectResponse
    {
        $log->delete();

        return redirect()->route('logs.index')->with('success', 'Log Data berhasil dihapus.');
    }

    public function destroyAll(Request $request): RedirectResponse
    {
        $typeFilter = $request->input('type');

        if (in_array($typeFilter, ['DAMAGE', 'OPERATION', 'MAINTENANCE'], true)) {
            $count = LogData::where('type', $typeFilter)->delete();
            return redirect()->route('logs.index')->with('success', "{$count} Log Data tipe {$typeFilter} berhasil dihapus.");
        }

        $count = LogData::query()->delete();

        return redirect()->route('logs.index')->with('success', "Semua Log Data ({$count} data) berhasil dihapus.");
    }

    private function closeOpenDamageLogs(int $assetId, int $componentId, Carbon $endAt): void
    {
        $openDamages = LogData::where('type', 'DAMAGE')
            ->where('asset_id', $assetId)
            ->where('component_id', $componentId)
            ->where('status', 'OPEN')
            ->get();

        foreach ($openDamages as $dmg) {
            $downtime = $dmg->failure_start_at
                ? (int) max(0, $dmg->failure_start_at->diffInMinutes($endAt, false))
                : $dmg->downtime_minutes;

            $dmg->update([
                'repair_end_at' => $endAt,
                'status' => 'CLOSED',
                'downtime_minutes' => $downtime,
            ]);
        }
    }

    private function getScheduleMap(): array
    {
        $summary = $this->kpiService->getSummary();
        $map = [];
        foreach ($summary['priorities'] as $item) {
            $map[$item['component_id']] = $item['scheduled_datetime'];
        }
        return $map;
    }

    private function validateLog(Request $request, bool $isCreate): array
    {
        $type = $request->input('type');

        return $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'component_id' => [Rule::requiredIf($type !== 'OPERATION'), 'nullable', 'exists:asset_components,id'],
            'type' => ['required', Rule::in(['DAMAGE', 'OPERATION', 'MAINTENANCE'])],
            'log_date' => [Rule::requiredIf($type === 'OPERATION'), 'nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', Rule::in(['OPEN', 'CLOSED'])],
            'operation_start_at' => [Rule::requiredIf($type === 'OPERATION'), 'nullable', 'date'],
            'operation_end_at' => ['nullable', 'date'],
            'failure_start_at' => [Rule::requiredIf($type === 'DAMAGE'), 'nullable', 'date'],
            'failure_mode' => ['nullable', 'string', 'max:255'],
            'failure_cause' => ['nullable', 'string', 'max:255'],
            'scheduled_at' => [Rule::requiredIf($type === 'MAINTENANCE'), 'nullable', 'date'],
            'actual_start_at' => [Rule::requiredIf($type === 'MAINTENANCE'), 'nullable', 'date'],
            'maintenance_end_at' => ['nullable', 'date'],
        ]);
    }
}
