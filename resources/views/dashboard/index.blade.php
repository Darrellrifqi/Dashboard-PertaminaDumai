@extends('layouts.app')

@section('title', 'Dashboard Monitoring Preventive Maintenance')

@section('content')
{{-- Top 3 KPI Cards: MTBF, MTTR, Availability --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
    <a href="{{ route('kpi.mtbf') }}" class="bg-white border-2 border-black rounded-xl p-5 shadow-md hover:shadow-xl transition flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-black text-slate-900">MTBF</h2>
            <span class="text-xs font-bold px-2.5 py-1 rounded bg-blue-100 text-blue-800">Detail &rarr;</span>
        </div>
        <p class="text-3xl font-extrabold text-slate-900 mt-3 text-center">{{ number_format($kpi['mtbf'], 2) }} <span class="text-base font-semibold text-slate-500">Jam</span></p>
    </a>

    <a href="{{ route('kpi.mttr') }}" class="bg-white border-2 border-black rounded-xl p-5 shadow-md hover:shadow-xl transition flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-black text-slate-900">MTTR</h2>
            <span class="text-xs font-bold px-2.5 py-1 rounded bg-blue-100 text-blue-800">Detail &rarr;</span>
        </div>
        <p class="text-3xl font-extrabold text-slate-900 mt-3 text-center">{{ number_format($kpi['mttr'], 2) }} <span class="text-base font-semibold text-slate-500">Jam</span></p>
    </a>

    <a href="{{ route('kpi.availability') }}" class="bg-white border-2 border-black rounded-xl p-5 shadow-md hover:shadow-xl transition flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-black text-slate-900">Availability</h2>
            <span class="text-xs font-bold px-2.5 py-1 rounded bg-blue-100 text-blue-800">Detail &rarr;</span>
        </div>
        <p class="text-3xl font-extrabold text-emerald-700 mt-3 text-center">{{ number_format($kpi['availability'], 2) }}%</p>
    </a>
</div>

{{-- Middle Section: PM Compliance + Maintenance Priority --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    {{-- PM Compliance --}}
    <div class="bg-white border-2 border-black rounded-xl p-5 shadow-md">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-2xl font-black text-slate-900">PM Compliance</h2>
            <a href="{{ route('kpi.pm-compliance') }}"
               class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-1.5 rounded text-sm transition">
                View
            </a>
        </div>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-6 py-2">
            <div class="w-52 h-52 relative">
                <canvas id="pmComplianceChart"></canvas>
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <span class="text-2xl font-black text-slate-900">{{ $kpi['pm_compliance'] }}%</span>
                </div>
            </div>
            <div class="space-y-2 text-sm font-semibold">
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded bg-emerald-600 inline-block"></span>
                    <span>Selesai (Closed): {{ $kpi['pm_closed'] }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded bg-amber-400 inline-block"></span>
                    <span>Belum Selesai (Open): {{ $kpi['pm_open'] }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Maintenance Priority --}}
    <div class="bg-white border-2 border-black rounded-xl p-5 shadow-md flex flex-col">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-2xl font-black text-slate-900">Maintenance Priority</h2>
            <a href="{{ route('kpi.priority') }}"
               class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-1.5 rounded text-sm transition">
                View
            </a>
        </div>
        <div class="overflow-x-auto flex-1">
            <table class="w-full border-collapse border border-black text-sm">
                <thead>
                    <tr class="bg-slate-100 text-black font-bold">
                        <th class="border border-black px-3 py-2 text-center w-16">Rank</th>
                        <th class="border border-black px-3 py-2 text-left">Fasilitas</th>
                        <th class="border border-black px-3 py-2 text-left">Komponen</th>
                        <th class="border border-black px-3 py-2 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(array_slice($kpi['priorities'], 0, 4) as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="border border-black px-3 py-2.5 text-center font-bold">{{ $item['rank'] }}</td>
                            <td class="border border-black px-3 py-2.5 font-semibold">{{ $item['asset_name'] }}</td>
                            <td class="border border-black px-3 py-2.5">{{ $item['component_name'] }}</td>
                            <td class="border border-black px-3 py-2.5 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                                    {{ $item['status'] === 'Critical' ? 'bg-red-100 text-red-800' : ($item['status'] === 'Warning' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="border border-black px-3 py-4 text-center text-slate-500">Belum ada data prioritas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Bottom Section: Damage Frequency + Total Downtime --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white border-2 border-black rounded-xl p-5 shadow-md">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h2 class="text-2xl font-black text-slate-900">Damage Frequency</h2>
                <span class="text-xs font-bold text-slate-600">Total (30 Hari): {{ $kpi['total_failures'] }} Kejadian</span>
            </div>
            <a href="{{ route('kpi.damage-frequency') }}"
               class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-1.5 rounded text-sm transition">
                View
            </a>
        </div>
        <div class="h-56">
            <canvas id="damageFrequencyChart"></canvas>
        </div>
    </div>

    <div class="bg-white border-2 border-black rounded-xl p-5 shadow-md">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h2 class="text-2xl font-black text-slate-900">Total Downtime</h2>
                <span class="text-xs font-bold text-slate-600">Total (30 Hari): {{ number_format($kpi['total_downtime_hours'], 2) }} Jam</span>
            </div>
            <a href="{{ route('kpi.total-downtime') }}"
               class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-1.5 rounded text-sm transition">
                View
            </a>
        </div>
        <div class="h-56">
            <canvas id="totalDowntimeChart"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const labels = @json($kpi['monthly']['labels']);

    new Chart(document.getElementById('pmComplianceChart'), {
        type: 'doughnut',
        data: {
            labels: ['Closed', 'Open'],
            datasets: [{
                data: [{{ $kpi['pm_closed'] }}, {{ max($kpi['pm_open'], 0) }}],
                backgroundColor: ['#059669', '#f59e0b'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            cutout: '68%',
            plugins: { legend: { display: false } }
        }
    });

    new Chart(document.getElementById('damageFrequencyChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Kerusakan',
                data: @json($kpi['monthly']['damage_frequency']),
                backgroundColor: '#ef4444',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    new Chart(document.getElementById('totalDowntimeChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Downtime (Jam)',
                data: @json($kpi['monthly']['downtime_hours']),
                backgroundColor: '#383eee',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endpush
