@extends('layouts.app')

@section('title', 'View To Do List')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 sm:p-8 shadow-xl max-w-2xl mx-auto">
    <h2 class="text-2xl font-black text-slate-900 mb-6">View To Do List</h2>

    <div class="space-y-4 text-sm">
        <div class="border border-slate-300 rounded-lg p-3">
            <p class="font-bold text-slate-500">Task Name</p>
            <p class="text-base font-bold text-slate-900">{{ $todo->task_name }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Task Type</p>
                <p class="text-base font-semibold">{{ $todo->task_type }}</p>
            </div>
            <div class="border border-slate-300 rounded-lg p-3">
                <p class="font-bold text-slate-500">Due Date</p>
                <p class="text-base font-semibold">{{ $todo->due_date?->format('d M Y') }}</p>
            </div>
        </div>
        <div class="border border-slate-300 rounded-lg p-3">
            <p class="font-bold text-slate-500">Description</p>
            <p class="text-base">{{ $todo->description ?: '-' }}</p>
        </div>
        <div class="border border-slate-300 rounded-lg p-3">
            <p class="font-bold text-slate-500">Notes</p>
            <p class="text-base">{{ $todo->notes ?: '-' }}</p>
        </div>
        <div class="border border-slate-300 rounded-lg p-3">
            <p class="font-bold text-slate-500">Status</p>
            <p class="text-base font-extrabold text-slate-900">{{ $todo->status }}</p>
        </div>
    </div>

    <div class="mt-6 flex justify-between">
        <a href="{{ route('todos.index') }}" class="bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold px-6 py-2 rounded-lg">Back</a>
        <a href="{{ route('todos.edit', $todo) }}" class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-6 py-2 rounded-lg">Update Status</a>
    </div>
</div>
@endsection
