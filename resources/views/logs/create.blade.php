@extends('layouts.app')

@section('title', 'Log Data - Entry')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-8 shadow-xl max-w-3xl mx-auto">
    <h2 class="text-2xl font-black text-slate-900 mb-6">Log Data - Entry</h2>

    <form action="{{ route('logs.store') }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Type</label>
                <div class="grid grid-cols-3 gap-2">
                    <label class="flex items-center justify-center border-2 border-black rounded-lg py-2 px-2 text-xs sm:text-sm cursor-pointer font-bold has-[:checked]:bg-emerald-600 has-[:checked]:text-white">
                        <input type="radio" name="type" value="OPERATION" {{ old('type', 'OPERATION') === 'OPERATION' ? 'checked' : '' }} class="hidden" onchange="syncLogType()">
                        <span>OPERATION</span>
                    </label>
                    <label class="flex items-center justify-center border-2 border-black rounded-lg py-2 px-2 text-xs sm:text-sm cursor-pointer font-bold has-[:checked]:bg-red-600 has-[:checked]:text-white">
                        <input type="radio" name="type" value="DAMAGE" {{ old('type') === 'DAMAGE' ? 'checked' : '' }} class="hidden" onchange="syncLogType()">
                        <span>DAMAGE</span>
                    </label>
                    <label class="flex items-center justify-center border-2 border-black rounded-lg py-2 px-2 text-xs sm:text-sm cursor-pointer font-bold has-[:checked]:bg-blue-600 has-[:checked]:text-white">
                        <input type="radio" name="type" value="MAINTENANCE" {{ old('type') === 'MAINTENANCE' ? 'checked' : '' }} class="hidden" onchange="syncLogType()">
                        <span>MAINTENANCE</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Asset ID</label>
                <select id="assetSelect" name="asset_id" required class="w-full border-2 border-black rounded-lg px-3 py-2 bg-white">
                    @foreach($assets as $asset)
                        <option value="{{ $asset->id }}" {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                            {{ $asset->code }} — {{ $asset->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Component Dropdown (Damage & Maintenance) --}}
        <div id="componentWrapper" class="hidden">
            <label class="block text-sm font-bold text-slate-700 mb-1">Component</label>
            <select id="componentSelect" name="component_id" class="w-full border-2 border-black rounded-lg px-3 py-2 bg-white" onchange="fillScheduledDate()">
                @foreach($components as $comp)
                    <option value="{{ $comp->id }}" data-asset="{{ $comp->asset_id }}" {{ old('component_id') == $comp->id ? 'selected' : '' }}>
                        {{ $comp->code }} - {{ $comp->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- OPERATION Fields --}}
        <div id="operationFields" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Date</label>
                    <input id="opDateInput" type="date" name="log_date" value="{{ old('log_date', now()->toDateString()) }}"
                           class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Waktu Start</label>
                    <input id="opStartInput" type="datetime-local" name="operation_start_at" value="{{ old('operation_start_at', now()->format('Y-m-d\TH:i')) }}"
                           class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
            </div>
            <p class="text-xs text-slate-500">Waktu End diisi setelah operasi selesai melalui tombol <strong>Update</strong> pada daftar Log Data.</p>
        </div>

        {{-- DAMAGE Fields --}}
        <div id="damageFields" class="hidden space-y-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Failure Start</label>
                <input id="dmgStartInput" type="datetime-local" name="failure_start_at" value="{{ old('failure_start_at', now()->format('Y-m-d\TH:i')) }}"
                       class="w-full border-2 border-black rounded-lg px-3 py-2">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Failure Mode (Opsional)</label>
                    <input type="text" name="failure_mode" value="{{ old('failure_mode') }}" placeholder="Contoh: Bearing Fault"
                           class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Failure Cause (Opsional)</label>
                    <input type="text" name="failure_cause" value="{{ old('failure_cause') }}" placeholder="Contoh: Lubrication loss"
                           class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
            </div>
        </div>

        {{-- MAINTENANCE Fields --}}
        <div id="maintenanceFields" class="hidden space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Scheduled Date (Otomatis dari Maintenance Priority)</label>
                    <input id="mntScheduledInput" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}"
                           class="w-full border-2 border-black rounded-lg px-3 py-2 bg-blue-50/40">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Actual Start</label>
                    <input id="mntStartInput" type="datetime-local" name="actual_start_at" value="{{ old('actual_start_at', now()->format('Y-m-d\TH:i')) }}"
                           class="w-full border-2 border-black rounded-lg px-3 py-2">
                </div>
            </div>
            <p class="text-xs text-slate-500">Maintenance End diisi setelah pekerjaan selesai melalui tombol <strong>Update</strong> pada daftar Log Data.</p>
        </div>

        {{-- Status otomatis OPEN saat Add --}}
        <input type="hidden" name="status" value="OPEN">
        <div id="statusWrapper" class="hidden bg-amber-50 border border-amber-300 rounded-lg px-4 py-2.5 text-xs font-semibold text-amber-900">
            Status awal otomatis <strong>OPEN</strong>, dan akan berubah menjadi <strong>CLOSED</strong> setelah di-update selesai.
        </div>

        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('logs.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">Back</a>
            <button type="submit" class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg cursor-pointer">Submit</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const scheduleMap = @json($scheduleMap);

    function filterComponents() {
        const assetId = document.getElementById('assetSelect').value;
        const compSelect = document.getElementById('componentSelect');
        let firstVisible = null;
        Array.from(compSelect.options).forEach(opt => {
            const match = opt.dataset.asset === assetId;
            opt.hidden = !match;
            if (match && !firstVisible) firstVisible = opt;
        });
        if (compSelect.selectedOptions[0]?.hidden && firstVisible) {
            compSelect.value = firstVisible.value;
        }
        fillScheduledDate();
    }

    function fillScheduledDate() {
        const compId = document.getElementById('componentSelect').value;
        const schedInput = document.getElementById('mntScheduledInput');
        if (compId && scheduleMap[compId]) {
            schedInput.value = scheduleMap[compId];
        }
    }

    function syncLogType() {
        const type = document.querySelector('input[name="type"]:checked')?.value || 'OPERATION';

        const isOp = type === 'OPERATION';
        const isDmg = type === 'DAMAGE';
        const isMnt = type === 'MAINTENANCE';

        document.getElementById('componentWrapper').classList.toggle('hidden', isOp);
        document.getElementById('statusWrapper').classList.toggle('hidden', isOp);
        document.getElementById('operationFields').classList.toggle('hidden', !isOp);
        document.getElementById('damageFields').classList.toggle('hidden', !isDmg);
        document.getElementById('maintenanceFields').classList.toggle('hidden', !isMnt);

        document.getElementById('opDateInput').required = isOp;
        document.getElementById('opStartInput').required = isOp;
        document.getElementById('dmgStartInput').required = isDmg;
        document.getElementById('mntScheduledInput').required = isMnt;
        document.getElementById('mntStartInput').required = isMnt;

        if (isMnt) {
            fillScheduledDate();
        }
    }

    document.getElementById('assetSelect').addEventListener('change', filterComponents);
    filterComponents();
    syncLogType();
</script>
@endpush
