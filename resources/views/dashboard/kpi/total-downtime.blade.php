@extends('layouts.app')

@section('title', 'Total Downtime - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Total Downtime</h2>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <form method="GET" action="{{ route('kpi.total-downtime') }}" class="flex items-center gap-2">
                <label for="monthFilter" class="text-sm font-bold text-slate-700">Bulan:</label>
                <select id="monthFilter" name="month" onchange="this.form.submit()"
                        class="border-2 border-black rounded-lg px-3 py-1.5 text-sm font-bold bg-white">
                    @foreach($kpi['available_months'] as $m)
                        <option value="{{ $m['value'] }}" {{ $kpi['selected_month'] === $m['value'] ? 'selected' : '' }}>
                            {{ $m['label'] }}
                        </option>
                    @endforeach
                    <option value="all" {{ $kpi['selected_month'] === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                </select>
            </form>

            <a href="{{ route('export.csv', ['type' => 'total-downtime', 'month' => $kpi['selected_month']]) }}"
               class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-sm">
                Download CSV
            </a>
            <a href="{{ route('dashboard') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-4 py-2 rounded-lg text-sm">
                &larr; Dashboard
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="border border-slate-300 rounded-xl p-4">
            <h3 class="text-lg font-bold mb-3">Total Downtime Trends (Per Bulan)</h3>
            <div class="h-64"><canvas id="downtimeTrendChart"></canvas></div>
        </div>
        <div class="border border-slate-300 rounded-xl p-4">
            <h3 class="text-lg font-bold mb-3">Total Downtime by Asset ({{ $kpi['period_label'] }})</h3>
            <div class="h-64"><canvas id="downtimeAssetChart"></canvas></div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-black px-3 py-2 text-left">Asset</th>
                    <th class="border border-black px-3 py-2 text-left">Component</th>
                    <th class="border border-black px-3 py-2 text-left">Incident</th>
                    <th class="border border-black px-3 py-2 text-center">Failure Start</th>
                    <th class="border border-black px-3 py-2 text-center">Failure End</th>
                    <th class="border border-black px-3 py-2 text-center">Downtime Duration</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kpi['damage_logs'] as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-black px-3 py-2 font-semibold">{{ $log->asset?->name ?? '-' }}</td>
                        <td class="border border-black px-3 py-2">{{ $log->component ? ($log->component->code . ' - ' . $log->component->name) : '-' }}</td>
                        <td class="border border-black px-3 py-2">{{ $log->description }}</td>
                        <td class="border border-black px-3 py-2 text-center">{{ $log->failure_start_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="border border-black px-3 py-2 text-center">{{ $log->repair_end_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="border border-black px-3 py-2 text-center font-bold">{{ $log->duration_label }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="border border-black px-3 py-4 text-center text-slate-500">Tidak ada data downtime pada periode {{ $kpi['period_label'] }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('downtimeTrendChart'), {
        type: 'line',
        data: {
            labels: @json($kpi['monthly']['labels']),
            datasets: [{ label: 'Total Downtime (Jam)', data: @json($kpi['monthly']['downtime_hours']), borderColor: '#383eee', backgroundColor: 'rgba(56,62,238,0.15)', fill: true, tension: 0.3 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('downtimeAssetChart'), {
        type: 'bar',
        data: {
            labels: @json(collect($kpi['asset_breakdown'])->pluck('name')),
            datasets: [{ label: 'Total Downtime (Jam)', data: @json(collect($kpi['asset_breakdown'])->pluck('downtime_hours')), backgroundColor: '#f97316', borderRadius: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush
