<?php

namespace App\Http\Controllers;

use App\Models\{AuditLog, Task, TaskComment};
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        // Check access
        $user = auth()->user();
        if ($user->isEmployee()) {
            abort_unless($task->assignees->contains($user->id), 403);
        }

        $data = $request->validate([
            'body'        => 'required|string|max:2000',
            'is_internal' => 'nullable|boolean',
        ]);

        TaskComment::create([
            'task_id'     => $task->id,
            'user_id'     => $user->id,
            'body'        => $data['body'],
            'is_internal' => $user->isManager() && $request->boolean('is_internal'),
        ]);

        AuditLog::record('commented', "Added comment to task: {$task->title}", $task);

        return back()->with('success', 'Comment added.');
    }

    public function destroy(Task $task, TaskComment $comment)
    {
        abort_unless(auth()->id() === $comment->user_id || auth()->user()->isManager(), 403);
        $comment->delete();
        return back()->with('success', 'Comment deleted.');
    }
}
