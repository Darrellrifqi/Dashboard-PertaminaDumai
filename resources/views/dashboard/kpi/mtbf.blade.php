@extends('layouts.app')

@section('title', 'MTBF - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Mean Time Between Failures (MTBF)</h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('export.csv', 'mtbf') }}"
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
            <h3 class="text-lg font-bold mb-3">MTBF Trends (Jam)</h3>
            <div class="h-64"><canvas id="mtbfTrendChart"></canvas></div>
        </div>
        <div class="border border-slate-300 rounded-xl p-4">
            <h3 class="text-lg font-bold mb-3">MTBF by Asset (Jam)</h3>
            <div class="h-64"><canvas id="mtbfAssetChart"></canvas></div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-black px-3 py-2 text-left">Asset</th>
                    <th class="border border-black px-3 py-2 text-center">Incident</th>
                    <th class="border border-black px-3 py-2 text-center">Running Hours</th>
                    <th class="border border-black px-3 py-2 text-center">Time Between Failures (MTBF)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kpi['asset_breakdown'] as $row)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-black px-3 py-2 font-semibold">{{ $row['name'] }}</td>
                        <td class="border border-black px-3 py-2 text-center">{{ $row['incidents'] }}</td>
                        <td class="border border-black px-3 py-2 text-center">{{ number_format($row['running_hours'], 0) }} Jam</td>
                        <td class="border border-black px-3 py-2 text-center font-bold">{{ number_format($row['mtbf'], 2) }} Jam</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('mtbfTrendChart'), {
        type: 'line',
        data: {
            labels: @json($kpi['monthly']['labels']),
            datasets: [{ label: 'MTBF (Jam)', data: @json($kpi['monthly']['mtbf']), borderColor: '#059669', backgroundColor: 'rgba(5,150,105,0.15)', fill: true, tension: 0.3 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('mtbfAssetChart'), {
        type: 'bar',
        data: {
            labels: @json(collect($kpi['asset_breakdown'])->pluck('name')),
            datasets: [{ label: 'MTBF (Jam)', data: @json(collect($kpi['asset_breakdown'])->pluck('mtbf')), backgroundColor: '#383eee', borderRadius: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush
