<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $assignedTasksQuery = $user->assignedTasks()
            ->with(['customer', 'creator'])
            ->latest('tasks.created_at');

        $stats = [
            'total'       => (clone $assignedTasksQuery)->count(),
            'new'         => (clone $assignedTasksQuery)->where('status', 'new')->count(),
            'in_progress' => (clone $assignedTasksQuery)->where('status', 'in_progress')->count(),
            'completed'   => (clone $assignedTasksQuery)->where('status', 'completed')->count(),
            'overdue'     => (clone $assignedTasksQuery)->overdue()->count(),
        ];

        $recentTasks = $assignedTasksQuery
            ->take(6)
            ->get();

        $urgentTasks = $user->assignedTasks()
            ->with(['customer', 'creator'])
            ->whereIn('priority', ['urgent', 'high'])
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderByRaw("FIELD(priority, 'urgent', 'high')")
            ->latest('tasks.created_at')
            ->take(5)
            ->get();

        $overdueTasks = $user->assignedTasks()
            ->with(['customer', 'creator'])
            ->overdue()
            ->latest('tasks.due_date')
            ->take(5)
            ->get();

        $completionRate = $stats['total'] > 0
            ? round(($stats['completed'] / $stats['total']) * 100)
            : 0;

        return view('employee.dashboard', compact(
            'stats',
            'recentTasks',
            'urgentTasks',
            'overdueTasks',
            'completionRate'
        ));
    }
}