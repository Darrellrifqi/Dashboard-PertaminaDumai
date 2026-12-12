@extends('layouts.app')

@section('title', 'Task Action - Manager')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-8 shadow-xl max-w-2xl mx-auto">
    <h2 class="text-2xl font-black text-slate-900 mb-6">Task Action (Manager Approval)</h2>

    <form action="{{ route('todos.decide', $todo) }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Task Name</label>
            <input type="text" value="{{ $todo->task_name }}" disabled class="w-full bg-slate-100 border border-slate-400 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Due Date</label>
            <input type="text" value="{{ $todo->due_date?->format('d M Y') }}" disabled class="w-full bg-slate-100 border border-slate-400 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Description</label>
            <textarea rows="3" disabled class="w-full bg-slate-100 border border-slate-400 rounded-lg px-3 py-2">{{ $todo->description }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Notes</label>
            <textarea name="notes" rows="3" class="w-full border-2 border-black rounded-lg px-3 py-2" placeholder="Tambahkan catatan persetujuan atau penolakan...">{{ old('notes', $todo->notes) }}</textarea>
        </div>

        <div class="flex items-center justify-between pt-4 gap-3">
            <a href="{{ route('todos.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">Back</a>
            <div class="flex gap-3">
                <button type="submit" name="decision" value="reject"
                        class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2 rounded-lg cursor-pointer">
                    Reject
                </button>
                <button type="submit" name="decision" value="approve"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2 rounded-lg cursor-pointer">
                    Approve
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
