@extends('layouts.app')

@section('title', 'Log Data - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Log Data</h2>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            @if(auth()->user()->isManager() && $logs->isNotEmpty())
                <form action="{{ route('logs.destroy.all') }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus {{ $typeFilter ? 'semua log data tipe ' . $typeFilter : 'SEMUA log data' }}?')">
                    @csrf
                    @method('DELETE')
                    @if($typeFilter !== '')
                        <input type="hidden" name="type" value="{{ $typeFilter }}">
                    @endif
                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-2 rounded-lg text-sm cursor-pointer">
                        Delete All
                    </button>
                </form>
            @endif
            @if(auth()->user()->isOperator())
                <a href="{{ route('logs.create') }}"
                   class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-5 py-2 rounded-lg text-sm">
                    + Add
                </a>
            @endif
        </div>
    </div>

    {{-- Filter Type + Download CSV --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5 bg-slate-50 border border-slate-300 rounded-xl p-3">
        <form method="GET" action="{{ route('logs.index') }}" class="flex flex-wrap items-center gap-3">
            <label for="typeFilter" class="text-sm font-bold text-slate-700">Filter Type:</label>
            <select id="typeFilter" name="type" onchange="this.form.submit()"
                    class="border-2 border-black rounded-lg px-3 py-1.5 text-sm font-bold bg-white">
                <option value="" {{ $typeFilter === '' ? 'selected' : '' }}>Semua Type</option>
                <option value="OPERATION" {{ $typeFilter === 'OPERATION' ? 'selected' : '' }}>OPERATION</option>
                <option value="DAMAGE" {{ $typeFilter === 'DAMAGE' ? 'selected' : '' }}>DAMAGE</option>
                <option value="MAINTENANCE" {{ $typeFilter === 'MAINTENANCE' ? 'selected' : '' }}>MAINTENANCE</option>
            </select>
            @if($typeFilter !== '')
                <a href="{{ route('logs.index') }}" class="text-xs font-bold text-red-600 hover:underline">Reset Filter</a>
            @endif
        </form>

        <a href="{{ route('logs.export.csv', $typeFilter !== '' ? ['type' => $typeFilter] : []) }}"
           class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-4 py-1.5 rounded-lg text-sm">
            Download Excel{{ $typeFilter !== '' ? ' (' . $typeFilter . ')' : '' }}
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-black px-3 py-2.5 text-left">Asset</th>
                    <th class="border border-black px-3 py-2.5 text-left">Component</th>
                    <th class="border border-black px-3 py-2.5 text-center">Type</th>
                    <th class="border border-black px-3 py-2.5 text-center">Date</th>
                    <th class="border border-black px-3 py-2.5 text-center">Status</th>
                    <th class="border border-black px-3 py-2.5 text-center">Durasi</th>
                    <th class="border border-black px-3 py-2.5 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-black px-3 py-2.5 font-semibold">{{ $log->asset?->code }} — {{ $log->asset?->name ?? '-' }}</td>
                        <td class="border border-black px-3 py-2.5">
                            @if($log->component)
                                {{ $log->component->code ? $log->component->code . ' - ' : '' }}{{ $log->component->name }}
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="border border-black px-3 py-2.5 text-center">
                            @php
                                $typeBadge = match($log->type) {
                                    'DAMAGE' => 'bg-red-100 text-red-800',
                                    'OPERATION' => 'bg-emerald-100 text-emerald-800',
                                    default => 'bg-blue-100 text-blue-800',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded text-xs font-bold {{ $typeBadge }}">
                                {{ $log->type }}
                            </span>
                        </td>
                        <td class="border border-black px-3 py-2.5 text-center">{{ $log->log_date?->format('d M Y') }}</td>
                        <td class="border border-black px-3 py-2.5 text-center">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $log->status === 'CLOSED' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $log->status }}
                            </span>
                        </td>
                        <td class="border border-black px-3 py-2.5 text-center font-semibold text-slate-800">
                            {{ $log->duration_label }}
                        </td>
                        <td class="border border-black px-3 py-2.5 text-center">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                @if(auth()->user()->isOperator())
                                    <a href="{{ route('logs.complete.form', $log) }}"
                                       class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-3 py-1 rounded text-xs">
                                        Update
                                    </a>
                                @endif
                                <a href="{{ route('logs.show', $log) }}"
                                   class="bg-slate-700 hover:bg-slate-800 text-white font-bold px-3 py-1 rounded text-xs">
                                    View
                                </a>
                                @if(auth()->user()->isOperator())
                                    <a href="{{ route('logs.edit', $log) }}"
                                       class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-3 py-1 rounded text-xs">
                                        Edit
                                    </a>
                                @endif
                                @if(auth()->user()->isManager())
                                    <form action="{{ route('logs.destroy', $log) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus log data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white font-bold px-3 py-1 rounded text-xs cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="border border-black px-3 py-4 text-center text-slate-500">Belum ada log data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
