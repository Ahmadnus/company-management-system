<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Task, TaskComment, TaskStatusHistory};
use App\Services\NotificationService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user  = auth()->user();
        $query = $user->assignedTasks()->with(['creator','customer'])->getQuery();

        if ($s = $request->search)    $query->search($s);
        if ($st = $request->status)   $query->where('status', $st);
        if ($pr = $request->priority) $query->where('priority', $pr);
        if ($sort = $request->sort) {
            match($sort) {
                'priority' => $query->orderByRaw("FIELD(priority,'urgent','high','medium','low')"),
                'due_date' => $query->orderBy('due_date'),
                default    => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $tasks = $query->paginate(12)->withQueryString();
        return view('employee.tasks.index', compact('tasks'));
    }

    public function show(Task $task)
    {
        // Ensure employee is assigned
        abort_unless($task->assignees->contains(auth()->id()), 403);
        $task->load(['creator','assignees','customer','comments.user','statusHistory.changedBy','attachments.uploadedBy']);
        return view('employee.tasks.show', compact('task'));
    }

    public function updateStatus(Request $request, Task $task)
    {
        abort_unless($task->assignees->contains(auth()->id()), 403);

        $data = $request->validate([
            'status' => 'required|in:new,in_progress,under_review,completed,late',
            'note'   => 'nullable|string|max:500',
        ]);

        $oldStatus = $task->status;
        $task->update(['status' => $data['status']]);

        TaskStatusHistory::create([
            'task_id'    => $task->id,
            'changed_by' => auth()->id(),
            'old_status' => $oldStatus,
            'new_status' => $data['status'],
            'note'       => $data['note'] ?? null,
        ]);

        // Notify manager
        NotificationService::taskUpdated($task->creator, $task, $data['status']);
        AuditLog::record('updated', "Employee updated task status to {$data['status']}: {$task->title}", $task);

        return back()->with('success', 'Status updated.');
    }

    public function updateProgress(Request $request, Task $task)
    {
        abort_unless($task->assignees->contains(auth()->id()), 403);
        $request->validate(['progress' => 'required|integer|min:0|max:100']);
        $task->update(['progress' => $request->progress]);
        return response()->json(['success' => true]);
    }
}
