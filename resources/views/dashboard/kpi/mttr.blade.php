@extends('layouts.app')

@section('title', 'MTTR - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Mean Time To Repair (MTTR)</h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('export.csv', 'mttr') }}"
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
            <h3 class="text-lg font-bold mb-3">MTTR Trends (Jam)</h3>
            <div class="h-64"><canvas id="mttrTrendChart"></canvas></div>
        </div>
        <div class="border border-slate-300 rounded-xl p-4">
            <h3 class="text-lg font-bold mb-3">MTTR by Asset (Jam)</h3>
            <div class="h-64"><canvas id="mttrAssetChart"></canvas></div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-black px-3 py-2 text-left">Asset</th>
                    <th class="border border-black px-3 py-2 text-left">Incident</th>
                    <th class="border border-black px-3 py-2 text-center">Start Repair</th>
                    <th class="border border-black px-3 py-2 text-center">End Repair</th>
                    <th class="border border-black px-3 py-2 text-center">Downtime Duration</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kpi['damage_logs'] as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-black px-3 py-2 font-semibold">{{ $log->asset?->name ?? '-' }}</td>
                        <td class="border border-black px-3 py-2">{{ $log->description }}</td>
                        <td class="border border-black px-3 py-2 text-center">{{ $log->failure_start_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="border border-black px-3 py-2 text-center">{{ $log->repair_end_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="border border-black px-3 py-2 text-center font-bold">{{ $log->downtime_minutes }} Menit</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border border-black px-3 py-4 text-center text-slate-500">Belum ada data kerusakan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('mttrTrendChart'), {
        type: 'line',
        data: {
            labels: @json($kpi['monthly']['labels']),
            datasets: [{ label: 'MTTR (Jam)', data: @json($kpi['monthly']['mttr']), borderColor: '#383eee', backgroundColor: 'rgba(56,62,238,0.15)', fill: true, tension: 0.3 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('mttrAssetChart'), {
        type: 'bar',
        data: {
            labels: @json(collect($kpi['asset_breakdown'])->pluck('name')),
            datasets: [{ label: 'MTTR (Jam)', data: @json(collect($kpi['asset_breakdown'])->pluck('mttr')), backgroundColor: '#f97316', borderRadius: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush
