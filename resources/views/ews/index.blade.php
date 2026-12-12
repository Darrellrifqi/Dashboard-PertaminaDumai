@extends('layouts.app')

@section('title', 'Early Warning System - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-10 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900">Early Warning System</h2>
        </div>
        <a href="{{ route('export.csv', 'ews') }}"
           class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-lg text-sm">
            Download CSV
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($assetBreakdowns as $asset)
            @php
                $ews = $asset['ews'];
                $rotation = match($ews['overall']) {
                    'merah' => '55',
                    'kuning' => '0',
                    default => '-55',
                };
                $badgeClass = match($ews['overall']) {
                    'merah' => 'bg-red-100 text-red-800 border-red-400',
                    'kuning' => 'bg-amber-100 text-amber-800 border-amber-400',
                    default => 'bg-emerald-100 text-emerald-800 border-emerald-400',
                };
            @endphp
            <div class="flex flex-col items-center">
                <h3 class="text-3xl font-black text-slate-900 mb-3">{{ $asset['name'] }}</h3>
                <div class="w-full border-2 border-black rounded-2xl p-6 bg-slate-50 flex flex-col items-center shadow-sm">
                    {{-- EWS Semicircle Gauge SVG --}}
                    <svg viewBox="0 0 200 120" class="w-52 h-32 mb-2">
                        <path d="M 20 100 A 80 80 0 0 1 73 25" fill="none" stroke="#16a34a" stroke-width="22" />
                        <path d="M 73 25 A 80 80 0 0 1 127 25" fill="none" stroke="#eab308" stroke-width="22" />
                        <path d="M 127 25 A 80 80 0 0 1 180 100" fill="none" stroke="#dc2626" stroke-width="22" />
                        <g transform="translate(100,100) rotate({{ $rotation }})">
                            <polygon points="-4,0 4,0 0,-68" fill="#111827" />
                            <circle cx="0" cy="0" r="8" fill="#111827" />
                        </g>
                    </svg>
                    <span class="px-4 py-1 rounded-full text-xs font-extrabold border {{ $badgeClass }}">
                        Status: {{ strtoupper($ews['overall']) }} ({{ $ews['overall_label'] }})
                    </span>
                </div>
                <a href="{{ route('ews.show', $asset['id']) }}"
                   class="mt-4 bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2.5 rounded-lg shadow transition">
                    View Components
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection
