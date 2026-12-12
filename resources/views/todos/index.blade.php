@extends('layouts.app')

@section('title', 'To Do List - Dashboard Monitoring Preventive Maintenance')

@section('content')
<div class="bg-white border-2 border-black rounded-2xl p-6 shadow-xl">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-slate-900">To Do List</h2>
            <p class="text-sm text-slate-600">Daftar tugas pemeliharaan dan persetujuan task.</p>
        </div>
        <a href="{{ route('todos.create') }}"
           class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-5 py-2 rounded-lg text-sm">
            + Add Task
        </a>
    </div>

    {{-- Summary Cards (Matches Figma To Do List) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="border-2 border-black rounded-xl p-4 text-center bg-slate-50">
            <p class="text-xs font-bold uppercase text-slate-500">Total Task</p>
            <p class="text-3xl font-black text-slate-900 mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="border-2 border-black rounded-xl p-4 text-center bg-amber-50">
            <p class="text-xs font-bold uppercase text-amber-700">Pending Approval</p>
            <p class="text-3xl font-black text-amber-800 mt-1">{{ $summary['pending_approval'] }}</p>
        </div>
        <div class="border-2 border-black rounded-xl p-4 text-center bg-blue-50">
            <p class="text-xs font-bold uppercase text-blue-700">In Progress</p>
            <p class="text-3xl font-black text-blue-800 mt-1">{{ $summary['in_progress'] }}</p>
        </div>
        <div class="border-2 border-black rounded-xl p-4 text-center bg-emerald-50">
            <p class="text-xs font-bold uppercase text-emerald-700">Complete</p>
            <p class="text-3xl font-black text-emerald-800 mt-1">{{ $summary['completed'] }}</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-black text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border border-black px-3 py-2.5 text-left">Task Type</th>
                    <th class="border border-black px-3 py-2.5 text-left">Task & Description</th>
                    <th class="border border-black px-3 py-2.5 text-center">Due Date</th>
                    <th class="border border-black px-3 py-2.5 text-center">Status</th>
                    <th class="border border-black px-3 py-2.5 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                    <tr class="hover:bg-slate-50">
                        <td class="border border-black px-3 py-2.5 font-semibold">{{ $task->task_type }}</td>
                        <td class="border border-black px-3 py-2.5">
                            <p class="font-bold text-slate-900">{{ $task->task_name }}</p>
                            <p class="text-xs text-slate-600">{{ $task->description }}</p>
                        </td>
                        <td class="border border-black px-3 py-2.5 text-center">{{ $task->due_date?->format('d M Y') }}</td>
                        <td class="border border-black px-3 py-2.5 text-center">
                            @php
                                $stClass = match($task->status) {
                                    'Completed' => 'bg-emerald-100 text-emerald-800',
                                    'In Progress' => 'bg-blue-100 text-blue-800',
                                    'Pending Approval' => 'bg-amber-100 text-amber-800',
                                    'Rejected' => 'bg-red-100 text-red-800',
                                    default => 'bg-slate-100 text-slate-800',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $stClass }}">{{ $task->status }}</span>
                        </td>
                        <td class="border border-black px-3 py-2.5 text-center">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <a href="{{ route('todos.show', $task) }}"
                                   class="bg-slate-700 hover:bg-slate-800 text-white font-bold px-3 py-1 rounded text-xs">View</a>
                                <a href="{{ route('todos.edit', $task) }}"
                                   class="bg-[#383eee] hover:bg-blue-700 text-white font-bold px-3 py-1 rounded text-xs">Update</a>
                                @if(auth()->user()->isManager())
                                    <a href="{{ route('todos.action', $task) }}"
                                       class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-3 py-1 rounded text-xs">Action</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border border-black px-3 py-4 text-center text-slate-500">Belum ada task.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
