@extends('layouts.app')

@section('title', 'Log Data - View')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-8 shadow-xl max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-black text-slate-900">Log Data - View ({{ $log->type }})</h2>
        <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $log->status === 'CLOSED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
            {{ $log->status }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
        <div class="border border-slate-300 rounded-lg p-3">
            <p class="font-bold text-slate-500">Asset ID</p>
            <p class="text-base font-bold text-slate-900">{{ $log->asset?->code }} — {{ $log->asset?->name }}</p>
        </div>

        @if($log->type === 'OPERATION')
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Date</p>
                <p class="text-base font-bold text-slate-900">{{ $log->log_date?->format('d M Y') }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Waktu Start</p>
                <p class="text-base font-semibold">{{ $log->operation_start_at?->format('d M Y H:i') ?? '-' }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Waktu End</p>
                <p class="text-base font-semibold">{{ $log->operation_end_at?->format('d M Y H:i') ?? '-' }}</p>
            </div>
        @elseif($log->type === 'DAMAGE')
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Component</p>
                <p class="text-base font-bold text-slate-900">{{ $log->component ? $log->component->code . ' - ' . $log->component->name : '-' }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Failure Start</p>
                <p class="text-base font-semibold">{{ $log->failure_start_at?->format('d M Y H:i') ?? '-' }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Failure End</p>
                <p class="text-base font-semibold">{{ $log->repair_end_at?->format('d M Y H:i') ?? '' }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Failure Mode</p>
                <p class="text-base font-semibold">{{ $log->failure_mode ?? '-' }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Failure Cause</p>
                <p class="text-base font-semibold">{{ $log->failure_cause ?? '-' }}</p>
            </div>
        @else
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Component</p>
                <p class="text-base font-bold text-slate-900">{{ $log->component ? $log->component->code . ' - ' . $log->component->name : '-' }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Scheduled Date</p>
                <p class="text-base font-semibold">{{ $log->scheduled_at?->format('d M Y H:i') ?? '-' }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Actual Start</p>
                <p class="text-base font-semibold">{{ $log->actual_start_at?->format('d M Y H:i') ?? '-' }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Maintenance End</p>
                <p class="text-base font-semibold">{{ $log->maintenance_end_at?->format('d M Y H:i') ?? '-' }}</p>
            </div>
        @endif

        @if($log->status === 'CLOSED')
            <div class="sm:col-span-2 border border-emerald-300 bg-emerald-50 rounded-lg p-3">
                <p class="font-bold text-emerald-700">Lama Waktu (Awal s/d Selesai)</p>
                <p class="text-base font-extrabold text-emerald-900">{{ $log->duration_label }}</p>
            </div>
        @endif
    </div>

    <div class="flex items-center justify-between mt-6">
        <a href="{{ route('logs.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">Back</a>
        @if(auth()->user()->isOperator())
            <a href="{{ route('logs.edit', $log) }}" class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg">Edit</a>
        @endif
    </div>
</div>
@endsection
