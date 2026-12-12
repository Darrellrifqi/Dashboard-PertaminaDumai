@extends('layouts.app')

@section('title', 'EWS Indicator - ' . $asset->name)

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Early Warning System — {{ $asset->name }}</h2>
            <p class="text-sm text-slate-600">
                Asset ID: <strong>{{ $asset->code }}</strong> |
                Worst Case Status:
                <strong class="{{ $assetData['ews']['overall'] === 'merah' ? 'text-red-600' : ($assetData['ews']['overall'] === 'kuning' ? 'text-amber-600' : 'text-emerald-600') }}">
                    {{ strtoupper($assetData['ews']['overall']) }} ({{ $assetData['ews']['overall_label'] }})
                </strong>
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('export.csv', 'ews') }}"
               class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-sm">
                Download CSV
            </a>
            <a href="{{ route('ews.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-4 py-2 rounded-lg text-sm">
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead>
                <tr class="bg-slate-100 font-bold text-center">
                    <th rowspan="2" class="border border-black px-3 py-2 text-left">KPI</th>
                    <th rowspan="2" class="border border-black px-3 py-2">Angka / Nilai</th>
                    <th colspan="3" class="border border-black px-3 py-2">Indicator</th>
                    <th rowspan="2" class="border border-black px-3 py-2">Status</th>
                </tr>
                <tr class="font-bold text-center">
                    <th class="border border-black px-3 py-1.5 bg-emerald-100 text-emerald-900">Hijau</th>
                    <th class="border border-black px-3 py-1.5 bg-amber-100 text-amber-900">Kuning</th>
                    <th class="border border-black px-3 py-1.5 bg-red-100 text-red-900">Merah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assetData['ews']['indicators'] as $ind)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-black px-3 py-3 font-bold text-slate-900">{{ $ind['label'] }}</td>
                        <td class="border border-black px-3 py-3 text-center font-extrabold">{{ $ind['value'] }}</td>
                        <td class="border border-black px-3 py-3 text-center {{ $ind['color'] === 'hijau' ? 'bg-emerald-200/80 font-extrabold' : 'text-slate-500' }}">
                            {{ $ind['green'] }}
                        </td>
                        <td class="border border-black px-3 py-3 text-center {{ $ind['color'] === 'kuning' ? 'bg-amber-200/80 font-extrabold' : 'text-slate-500' }}">
                            {{ $ind['yellow'] }}
                        </td>
                        <td class="border border-black px-3 py-3 text-center {{ $ind['color'] === 'merah' ? 'bg-red-200/80 font-extrabold' : 'text-slate-500' }}">
                            {{ $ind['red'] }}
                        </td>
                        <td class="border border-black px-3 py-3 text-center">
                            <span class="px-3 py-0.5 rounded-full text-xs font-extrabold uppercase
                                {{ $ind['color'] === 'merah' ? 'bg-red-600 text-white' : ($ind['color'] === 'kuning' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white') }}">
                                {{ $ind['color'] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
