<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\TodoTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TodoTaskController extends Controller
{
    public function index(): View
    {
        $tasks = TodoTask::with(['asset', 'component', 'assignee', 'approver'])
            ->orderBy('due_date')
            ->get();

        $summary = [
            'total' => $tasks->count(),
            'pending_approval' => $tasks->where('status', 'Pending Approval')->count(),
            'in_progress' => $tasks->where('status', 'In Progress')->count(),
            'completed' => $tasks->where('status', 'Completed')->count(),
        ];

        return view('todos.index', compact('tasks', 'summary'));
    }

    public function create(): View
    {
        $assets = Asset::orderBy('code')->get();

        return view('todos.create', compact('assets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asset_id' => ['nullable', 'exists:assets,id'],
            'task_name' => ['required', 'string', 'max:255'],
            'task_type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'due_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        TodoTask::create([
            'asset_id' => $validated['asset_id'] ?? null,
            'assigned_to' => Auth::id(),
            'task_name' => $validated['task_name'],
            'task_type' => $validated['task_type'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'],
            'status' => Auth::user()->isManager() ? 'In Progress' : 'Pending Approval',
            'notes' => $validated['notes'] ?? null,
            'approved_by' => Auth::user()->isManager() ? Auth::id() : null,
        ]);

        return redirect()->route('todos.index')->with('success', 'Task To Do List berhasil ditambahkan.');
    }

    public function show(TodoTask $todo): View
    {
        $todo->load(['asset', 'component', 'assignee', 'approver']);

        return view('todos.show', compact('todo'));
    }

    public function edit(TodoTask $todo): View
    {
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, TodoTask $todo): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['In Progress', 'Pending', 'Completed'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $todo->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $todo->notes,
        ]);

        return redirect()->route('todos.index')->with('success', 'To Do List berhasil diperbarui.');
    }

    public function action(TodoTask $todo): View
    {
        $todo->load(['asset', 'component', 'assignee']);

        return view('todos.action', compact('todo'));
    }

    public function decide(Request $request, TodoTask $todo): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $todo->update([
            'status' => $validated['decision'] === 'approve' ? 'In Progress' : 'Rejected',
            'notes' => $validated['notes'] ?? $todo->notes,
            'approved_by' => Auth::id(),
        ]);

        $label = $validated['decision'] === 'approve' ? 'disetujui' : 'ditolak';

        return redirect()->route('todos.index')->with('success', "Task '{$todo->task_name}' telah {$label}.");
    }
}
