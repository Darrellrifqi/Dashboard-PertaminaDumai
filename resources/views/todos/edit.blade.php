@extends('layouts.app')

@section('title', 'Update To Do List')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-8 shadow-xl max-w-2xl mx-auto">
    <h2 class="text-2xl font-black text-slate-900 mb-6">Update To Do List</h2>

    <form action="{{ route('todos.update', $todo) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Task Name</label>
            <input type="text" value="{{ $todo->task_name }}" disabled class="w-full bg-slate-100 border border-slate-400 rounded-lg px-3 py-2 text-slate-700">
        </div>
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Due Date</label>
            <input type="text" value="{{ $todo->due_date?->format('d M Y') }}" disabled class="w-full bg-slate-100 border border-slate-400 rounded-lg px-3 py-2 text-slate-700">
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Update Status</label>
            <div class="grid grid-cols-3 gap-3">
                @foreach(['In Progress', 'Pending', 'Completed'] as $st)
                    <label class="flex items-center justify-center border-2 border-black rounded-lg py-2.5 cursor-pointer font-bold text-sm has-[:checked]:bg-[#383eee] has-[:checked]:text-white">
                        <input type="radio" name="status" value="{{ $st }}" {{ old('status', $todo->status) === $st ? 'checked' : '' }} class="hidden">
                        <span>{{ $st }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-1">Notes</label>
            <textarea name="notes" rows="3" class="w-full border-2 border-black rounded-lg px-3 py-2">{{ old('notes', $todo->notes) }}</textarea>
        </div>

        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('todos.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">Back</a>
            <button type="submit" class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg cursor-pointer">Submit</button>
        </div>
    </form>
</div>
@endsection
