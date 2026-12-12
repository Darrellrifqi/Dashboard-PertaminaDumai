@extends('layouts.app')

@section('title', 'Log Data - Edit')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-8 shadow-xl max-w-3xl mx-auto">
    <h2 class="text-2xl font-black text-slate-900 mb-6">Log Data - Edit ({{ $log->type }})</h2>

    <form action="{{ route('logs.update', $log) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="type" value="{{ $log->type }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Asset ID</label>
                <select id="assetSelect" name="asset_id" required class="w-full border-2 border-black rounded-lg px-3 py-2 bg-white">
                    @foreach($assets as $asset)
                        <option value="{{ $asset->id }}" {{ old('asset_id', $log->asset_id) == $asset->id ? 'selected' : '' }}>
                            {{ $asset->code }} — {{ $asset->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if($log->type !== 'OPERATION')
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Component</label>
                    <select id="componentSelect" name="component_id" required class="w-full border-2 border-black rounded-lg px-3 py-2 bg-white">
                        @foreach($components as $comp)
                            <option value="{{ $comp->id }}" data-asset="{{ $comp->asset_id }}" {{ old('component_id', $log->component_id) == $comp->id ? 'selected' : '' }}>
                                {{ $comp->code }} - {{ $comp->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>

        @if($log->type === 'OPERATION')
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Date</label>
                    <input type="date" name="log_date" value="{{ old('log_date', $log->log_date?->toDateString()) }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Waktu Start</label>
                    <input type="datetime-local" name="operation_start_at" value="{{ old('operation_start_at', $log->operation_start_at?->format('Y-m-d\TH:i')) }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Waktu End</label>
                    <input type="datetime-local" name="operation_end_at" value="{{ old('operation_end_at', $log->operation_end_at?->format('Y-m-d\TH:i')) }}" class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
            </div>
        @elseif($log->type === 'DAMAGE')
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Failure Start</label>
                <input type="datetime-local" name="failure_start_at" value="{{ old('failure_start_at', $log->failure_start_at?->format('Y-m-d\TH:i')) }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Failure Mode (Opsional)</label>
                    <input type="text" name="failure_mode" value="{{ old('failure_mode', $log->failure_mode) }}" class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Failure Cause (Opsional)</label>
                    <input type="text" name="failure_cause" value="{{ old('failure_cause', $log->failure_cause) }}" class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Scheduled Date</label>
                    <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $log->scheduled_at?->format('Y-m-d\TH:i')) }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Actual Start</label>
                    <input type="datetime-local" name="actual_start_at" value="{{ old('actual_start_at', $log->actual_start_at?->format('Y-m-d\TH:i')) }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Maintenance End</label>
                    <input type="datetime-local" name="maintenance_end_at" value="{{ old('maintenance_end_at', $log->maintenance_end_at?->format('Y-m-d\TH:i')) }}" class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
            </div>
        @endif

        @if($log->type !== 'OPERATION')
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full border-2 border-black rounded-lg px-3 py-2 bg-white font-bold">
                    <option value="OPEN" {{ old('status', $log->status) === 'OPEN' ? 'selected' : '' }}>OPEN</option>
                    <option value="CLOSED" {{ old('status', $log->status) === 'CLOSED' ? 'selected' : '' }}>CLOSED</option>
                </select>
            </div>
        @endif

        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('logs.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">Back</a>
            <button type="submit" class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg cursor-pointer">Submit</button>
        </div>
    </form>
</div>
@endsection
