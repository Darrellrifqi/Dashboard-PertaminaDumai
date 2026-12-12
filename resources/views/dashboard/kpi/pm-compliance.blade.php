@extends('layouts.app')

@section('title', 'PM Compliance - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900">PM Compliance</h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('export.csv', 'pm-compliance') }}"
               class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-sm">
                Download CSV
            </a>
            <a href="{{ route('dashboard') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-4 py-2 rounded-lg text-sm">
                &larr; Dashboard
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="border border-slate-300 rounded-xl p-4 flex flex-col items-center justify-center">
            <h3 class="text-lg font-bold mb-3 self-start">Compliance Percentage</h3>
            <div class="w-56 h-56 relative">
                <canvas id="pmDonutChart"></canvas>
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <span class="text-2xl font-black">{{ $kpi['pm_compliance'] }}%</span>
                </div>
            </div>
        </div>
        <div class="border border-slate-300 rounded-xl p-4">
            <h3 class="text-lg font-bold mb-3">PM Compliance Trends (%)</h3>
            <div class="h-64"><canvas id="pmTrendChart"></canvas></div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-black px-3 py-2 text-left">Asset</th>
                    <th class="border border-black px-3 py-2 text-left">Components</th>
                    <th class="border border-black px-3 py-2 text-center">Scheduled Date</th>
                    <th class="border border-black px-3 py-2 text-center">Execution</th>
                    <th class="border border-black px-3 py-2 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kpi['maintenance_logs'] as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-black px-3 py-2 font-semibold">{{ $log->asset?->name ?? '-' }}</td>
                        <td class="border border-black px-3 py-2">{{ $log->component?->name ?? '-' }}</td>
                        <td class="border border-black px-3 py-2 text-center">{{ $log->scheduled_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="border border-black px-3 py-2 text-center">{{ $log->actual_start_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="border border-black px-3 py-2 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $log->status === 'CLOSED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $log->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border border-black px-3 py-4 text-center text-slate-500">Belum ada data maintenance.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('pmDonutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Closed', 'Open'],
            datasets: [{ data: [{{ $kpi['pm_closed'] }}, {{ max($kpi['pm_open'], 0) }}], backgroundColor: ['#059669', '#f59e0b'] }]
        },
        options: { cutout: '68%', plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('pmTrendChart'), {
        type: 'line',
        data: {
            labels: @json($kpi['monthly']['labels']),
            datasets: [{ label: 'PM Compliance (%)', data: @json($kpi['monthly']['pm_compliance']), borderColor: '#383eee', backgroundColor: 'rgba(56,62,238,0.15)', fill: true, tension: 0.3 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 100 } } }
    });
</script>
@endpush
