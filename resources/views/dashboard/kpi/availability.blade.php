@extends('layouts.app')

@section('title', 'Availability - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Asset Availability</h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('export.csv', 'availability') }}"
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
            <h3 class="text-lg font-bold mb-3">Availability Trends (%)</h3>
            <div class="h-64"><canvas id="availTrendChart"></canvas></div>
        </div>
        <div class="border border-slate-300 rounded-xl p-4">
            <h3 class="text-lg font-bold mb-3">Asset Availability (%)</h3>
            <div class="h-64"><canvas id="availAssetChart"></canvas></div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-black px-3 py-2 text-left">Asset</th>
                    <th class="border border-black px-3 py-2 text-center">Status</th>
                    <th class="border border-black px-3 py-2 text-center">MTBF</th>
                    <th class="border border-black px-3 py-2 text-center">MTTR</th>
                    <th class="border border-black px-3 py-2 text-center">Availability</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kpi['asset_breakdown'] as $row)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-black px-3 py-2 font-semibold">{{ $row['name'] }}</td>
                        <td class="border border-black px-3 py-2 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                                {{ $row['status'] === 'Critical' ? 'bg-red-100 text-red-800' : ($row['status'] === 'Warning' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ $row['status'] }}
                            </span>
                        </td>
                        <td class="border border-black px-3 py-2 text-center">{{ number_format($row['mtbf'], 2) }} Jam</td>
                        <td class="border border-black px-3 py-2 text-center">{{ number_format($row['mttr'], 2) }} Jam</td>
                        <td class="border border-black px-3 py-2 text-center font-bold">{{ number_format($row['availability'], 2) }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('availTrendChart'), {
        type: 'line',
        data: {
            labels: @json($kpi['monthly']['labels']),
            datasets: [{ label: 'Availability (%)', data: @json($kpi['monthly']['availability']), borderColor: '#059669', backgroundColor: 'rgba(5,150,105,0.15)', fill: true, tension: 0.3 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { min: 90, max: 100 } } }
    });

    new Chart(document.getElementById('availAssetChart'), {
        type: 'bar',
        data: {
            labels: @json(collect($kpi['asset_breakdown'])->pluck('name')),
            datasets: [{ label: 'Availability (%)', data: @json(collect($kpi['asset_breakdown'])->pluck('availability')), backgroundColor: '#10b981', borderRadius: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { min: 90, max: 100 } } }
    });
</script>
@endpush
