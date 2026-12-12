@extends('layouts.app')

@section('title', 'Damage Frequency - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Damage Frequency (Frekuensi Kerusakan)</h2>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <form method="GET" action="{{ route('kpi.damage-frequency') }}" class="flex items-center gap-2">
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

            <a href="{{ route('export.csv', ['type' => 'damage-frequency', 'month' => $kpi['selected_month']]) }}"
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
            <h3 class="text-lg font-bold mb-3">Damage Frequency Trends (Per Bulan)</h3>
            <div class="h-64"><canvas id="dmgFreqTrendChart"></canvas></div>
        </div>
        <div class="border border-slate-300 rounded-xl p-4">
            <h3 class="text-lg font-bold mb-3">Damage Frequency by Asset ({{ $kpi['period_label'] }})</h3>
            <div class="h-64"><canvas id="dmgFreqAssetChart"></canvas></div>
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
                    <th class="border border-black px-3 py-2 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kpi['damage_logs'] as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-black px-3 py-2 font-semibold">{{ $log->asset?->name ?? '-' }}</td>
                        <td class="border border-black px-3 py-2">{{ $log->component ? ($log->component->code . ' - ' . $log->component->name) : '-' }}</td>
                        <td class="border border-black px-3 py-2">{{ $log->description }}</td>
                        <td class="border border-black px-3 py-2 text-center">{{ $log->failure_start_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td class="border border-black px-3 py-2 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $log->status === 'CLOSED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $log->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border border-black px-3 py-4 text-center text-slate-500">Tidak ada data kerusakan pada periode {{ $kpi['period_label'] }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('dmgFreqTrendChart'), {
        type: 'line',
        data: {
            labels: @json($kpi['monthly']['labels']),
            datasets: [{ label: 'Frekuensi Kerusakan', data: @json($kpi['monthly']['damage_frequency']), borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,0.15)', fill: true, tension: 0.3 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });

    new Chart(document.getElementById('dmgFreqAssetChart'), {
        type: 'bar',
        data: {
            labels: @json(collect($kpi['asset_breakdown'])->pluck('name')),
            datasets: [{ label: 'Jumlah Kejadian', data: @json(collect($kpi['asset_breakdown'])->pluck('damage_frequency')), backgroundColor: '#ef4444', borderRadius: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
</script>
@endpush
