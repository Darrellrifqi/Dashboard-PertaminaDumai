@extends('layouts.app')

@section('title', 'Maintenance Priority - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Maintenance Priority</h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('export.csv', 'priority') }}"
               class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-sm">
                Download CSV
            </a>
            <a href="{{ route('dashboard') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-4 py-2 rounded-lg text-sm">
                &larr; Dashboard
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-black px-3 py-2 text-center w-14">Rank</th>
                    <th class="border border-black px-3 py-2 text-left">Asset</th>
                    <th class="border border-black px-3 py-2 text-left">Component</th>
                    <th class="border border-black px-3 py-2 text-center">Interval</th>
                    <th class="border border-black px-3 py-2 text-center">Last Maintenance</th>
                    <th class="border border-black px-3 py-2 text-center">Scheduled Date</th>
                    <th class="border border-black px-3 py-2 text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kpi['priorities'] as $row)
                    <tr class="hover:bg-slate-50 {{ $row['is_urgent_damage'] ? 'bg-red-50/70' : '' }}">
                        <td class="border border-black px-3 py-2.5 text-center font-bold">{{ $row['rank'] }}</td>
                        <td class="border border-black px-3 py-2.5 font-semibold">{{ $row['asset_code'] }} — {{ $row['asset_name'] }}</td>
                        <td class="border border-black px-3 py-2.5">{{ $row['component_name'] }}</td>
                        <td class="border border-black px-3 py-2.5 text-center">{{ $row['interval_days'] }} hari</td>
                        <td class="border border-black px-3 py-2.5 text-center">{{ $row['last_maintenance'] }}</td>
                        <td class="border border-black px-3 py-2.5 text-center font-bold">{{ $row['date'] }}</td>
                        <td class="border border-black px-3 py-2.5 text-center">
                            @php
                                $badge = match(true) {
                                    str_contains($row['status'], 'Urgent') || $row['status'] === 'Overdue' => 'bg-red-100 text-red-800',
                                    $row['status'] === 'Warning' => 'bg-amber-100 text-amber-800',
                                    default => 'bg-emerald-100 text-emerald-800',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badge }}">
                                {{ $row['status'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="border border-black px-3 py-4 text-center text-slate-500">Belum ada data prioritas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
