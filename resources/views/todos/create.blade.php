@extends('layouts.app')

@section('title', 'Add Task - To Do List')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-8 shadow-xl max-w-2xl mx-auto">
    <h2 class="text-2xl font-black text-slate-900 mb-6">Tambah Task To Do List</h2>

    <form action="{{ route('todos.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Task Name</label>
            <input type="text" name="task_name" value="{{ old('task_name') }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Task Type</label>
                <select name="task_type" class="w-full border-2 border-black rounded-lg px-3 py-2 bg-white">
                    <option value="Preventive Maintenance">Preventive Maintenance</option>
                    <option value="Corrective Maintenance">Corrective Maintenance</option>
                    <option value="Inspection">Inspection</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Asset (Opsional)</label>
                <select name="asset_id" class="w-full border-2 border-black rounded-lg px-3 py-2 bg-white">
                    <option value="">-- Pilih Asset --</option>
                    @foreach($assets as $asset)
                        <option value="{{ $asset->id }}">{{ $asset->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Due Date</label>
            <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(3)->toDateString()) }}" required class="w-full border-2 border-black rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full border-2 border-black rounded-lg px-3 py-2">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Notes</label>
            <textarea name="notes" rows="2" class="w-full border-2 border-black rounded-lg px-3 py-2">{{ old('notes') }}</textarea>
        </div>
        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('todos.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">Back</a>
            <button type="submit" class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg cursor-pointer">Submit</button>
        </div>
    </form>
</div>
@endsection
