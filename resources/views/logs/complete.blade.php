@extends('layouts.app')

@section('title', 'Log Data - Update Selesai')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-8 shadow-xl max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900">
                Log Data - Update {{ $log->type === 'OPERATION' ? 'Waktu End' : ($log->type === 'DAMAGE' ? 'Failure End' : 'Maintenance End') }}
            </h2>
            <p class="text-sm text-slate-600">
                {{ $log->asset?->code }} — {{ $log->asset?->name }}
                @if($log->component) | {{ $log->component->code }} - {{ $log->component->name }} @endif
            </p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $log->status === 'CLOSED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
            {{ $log->status }}
        </span>
    </div>

    <form action="{{ route('logs.complete', $log) }}" method="POST" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">
                {{ $log->type === 'OPERATION' ? 'Waktu End (Calendar & Time)' : ($log->type === 'DAMAGE' ? 'Failure End (Calendar & Time)' : 'Maintenance End (Calendar & Time)') }}
            </label>
            @php
                $defaultVal = match($log->type) {
                    'OPERATION' => $log->operation_end_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i'),
                    'DAMAGE' => $log->repair_end_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i'),
                    default => $log->maintenance_end_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i'),
                };
            @endphp
            <input type="datetime-local" name="completion_at" value="{{ old('completion_at', $defaultVal) }}" required
                   class="w-full border-2 border-black rounded-lg px-3 py-2">
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Deskripsi / Catatan (Opsional)</label>
            <textarea name="description" rows="3" class="w-full border-2 border-black rounded-lg px-3 py-2">{{ old('description', $log->description) }}</textarea>
        </div>

        @if($log->type === 'MAINTENANCE')
            <p class="text-xs text-slate-600 bg-emerald-50 border border-emerald-300 rounded-lg p-3">
                Menyimpan form ini akan menutup log maintenance (<strong>CLOSED</strong>) dan otomatis menutup log <strong>DAMAGE</strong> yang masih <strong>OPEN</strong> pada komponen ini serta mengisi Failure End-nya.
            </p>
        @endif

        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('logs.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">Back</a>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2 rounded-lg cursor-pointer">
                Simpan Update
            </button>
        </div>
    </form>
</div>
@endsection
