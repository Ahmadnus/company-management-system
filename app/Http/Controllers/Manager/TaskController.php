<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Customer, Task, TaskAttachment, TaskStatusHistory, User};
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with(['creator', 'assignees', 'customer'])
                     ->latest();

        if ($search = $request->search) {
            $query->search($search);
        }
        if ($status = $request->status) {
            $query->where('status', $status);
        }
        if ($priority = $request->priority) {
            $query->where('priority', $priority);
        }
        if ($assignee = $request->assignee) {
            $query->whereHas('assignees', fn($q) => $q->where('users.id', $assignee));
        }
        if ($sort = $request->sort) {
            match ($sort) {
                'priority'   => $query->orderByRaw("FIELD(priority, 'urgent','high','medium','low')"),
                'due_date'   => $query->orderBy('due_date'),
                'title'      => $query->orderBy('title'),
                default      => $query->latest(),
            };
        }

        $tasks     = $query->paginate(15)->withQueryString();
        $employees = User::employees()->get();
        $customers = Customer::orderBy('name')->get();

        return view('manager.tasks.index', compact('tasks', 'employees', 'customers'));
    }

    public function create()
    {
        $employees = User::employees()->get();
        $customers = Customer::orderBy('name')->get();
        return view('manager.tasks.create', compact('employees', 'customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'priority'     => 'required|in:low,medium,high,urgent',
            'status'       => 'required|in:new,in_progress,under_review,completed,late,cancelled',
            'start_date'   => 'nullable|date',
            'due_date'     => 'nullable|date|after_or_equal:start_date',
            'assignees'    => 'required|array|min:1',
            'assignees.*'  => 'exists:users,id',
            'customer_id'  => 'nullable|exists:customers,id',
            'attachments'  => 'nullable|array',
            'attachments.*'=> 'file|max:20480',
        ]);

        $task = Task::create([
            ...$data,
            'created_by' => auth()->id(),
        ]);

        $syncData = collect($data['assignees'])->mapWithKeys(fn($id) => [
            $id => ['assigned_by' => auth()->id()]
        ])->toArray();
        $task->assignees()->sync($syncData);

        // Notify each assignee
        foreach ($task->assignees as $emp) {
            NotificationService::taskAssigned($emp, $task);
        }

        // Handle file uploads
        $this->handleAttachments($request, $task);

        // Status history
        TaskStatusHistory::create([
            'task_id'    => $task->id,
            'changed_by' => auth()->id(),
            'old_status' => null,
            'new_status' => $task->status,
            'note'       => 'Task created',
        ]);

        AuditLog::record('created', "Created task: {$task->title}", $task, [], $task->toArray());

        return redirect()->route('manager.tasks.show', $task)
                         ->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        $task->load(['creator', 'assignees', 'customer', 'comments.user', 'statusHistory.changedBy', 'attachments.uploadedBy']);
        return view('manager.tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $employees = User::employees()->get();
        $customers = Customer::orderBy('name')->get();
        $task->load('assignees');
        return view('manager.tasks.edit', compact('task', 'employees', 'customers'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high,urgent',
            'status'      => 'required|in:new,in_progress,under_review,completed,late,cancelled',
            'start_date'  => 'nullable|date',
            'due_date'    => 'nullable|date',
            'assignees'   => 'required|array|min:1',
            'assignees.*' => 'exists:users,id',
            'customer_id' => 'nullable|exists:customers,id',
            'progress'    => 'nullable|integer|min:0|max:100',
        ]);

        $oldStatus = $task->status;
        $oldData   = $task->toArray();

        $task->update($data);

        $syncData = collect($data['assignees'])->mapWithKeys(fn($id) => [
            $id => ['assigned_by' => auth()->id()]
        ])->toArray();
        $task->assignees()->sync($syncData);

        if ($oldStatus !== $task->status) {
            TaskStatusHistory::create([
                'task_id'    => $task->id,
                'changed_by' => auth()->id(),
                'old_status' => $oldStatus,
                'new_status' => $task->status,
            ]);
        }

        $this->handleAttachments($request, $task);
        AuditLog::record('updated', "Updated task: {$task->title}", $task, $oldData, $task->fresh()->toArray());

        return redirect()->route('manager.tasks.show', $task)->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        AuditLog::record('deleted', "Deleted task: {$task->title}", $task);
        $task->delete();
        return redirect()->route('manager.tasks.index')->with('success', 'Task deleted.');
    }

    public function approve(Request $request, Task $task)
    {
        $data = $request->validate([
            'approved'  => 'required|boolean',
            'feedback'  => 'nullable|string|max:1000',
        ]);

        $task->update([
            'manager_approved' => $data['approved'],
            'manager_feedback' => $data['feedback'] ?? null,
            'status'           => $data['approved'] ? 'completed' : 'in_progress',
        ]);

        foreach ($task->assignees as $emp) {
            NotificationService::taskApproved($emp, $task, $data['approved']);
        }

        AuditLog::record('approved', "Manager " . ($data['approved'] ? 'approved' : 'rejected') . " task: {$task->title}", $task);

        return back()->with('success', $data['approved'] ? 'Task approved.' : 'Task sent back for revision.');
    }

    private function handleAttachments(Request $request, Task $task): void
    {
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $stored = $file->store('task_attachments', 'public');
                TaskAttachment::create([
                    'task_id'       => $task->id,
                    'uploaded_by'   => auth()->id(),
                    'original_name' => $file->getClientOriginalName(),
                    'stored_name'   => basename($stored),
                    'mime_type'     => $file->getMimeType(),
                    'size'          => $file->getSize(),
                ]);
            }
        }
    }
}