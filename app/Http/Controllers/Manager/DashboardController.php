<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Customer, Task, User};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tasks'      => Task::count(),
            'tasks_new'        => Task::where('status', 'new')->count(),
            'tasks_in_progress'=> Task::where('status', 'in_progress')->count(),
            'tasks_completed'  => Task::where('status', 'completed')->count(),
            'tasks_overdue'    => Task::overdue()->count(),
            'total_employees'  => User::employees()->count(),
            'total_customers'  => Customer::count(),
            'pending_review'   => Task::where('status', 'under_review')->count(),
        ];

        $recentTasks = Task::with(['assignees', 'customer'])
            ->latest()->take(8)->get();

        $overdueTask = Task::with('assignees')->overdue()->latest('due_date')->take(5)->get();

        $tasksByStatus = Task::selectRaw('status, count(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $tasksByPriority = Task::selectRaw('priority, count(*) as total')
            ->groupBy('priority')->pluck('total', 'priority');

        $topEmployees = User::employees()
            ->withCount(['assignedTasks as completed_tasks' => fn($q) => $q->where('status','completed')])
            ->withCount('assignedTasks')
            ->orderByDesc('completed_tasks')
            ->take(5)->get();

        $recentLogs = AuditLog::with('user')->latest()->take(10)->get();

        // إحصاءات الاشتراكات
        $subStats = [
            'total'         => \App\Models\CustomerSubscription::count(),
            'active'        => \App\Models\CustomerSubscription::active()->count(),
            'expiring_soon' => \App\Models\CustomerSubscription::expiringSoon(30)->count(),
            'revenue'       => \App\Models\CustomerSubscription::active()->sum('price'),
        ];
        $expiringSoonSubs = \App\Models\CustomerSubscription::expiringSoon(30)
            ->with('customer')->orderBy('end_date')->take(5)->get();

        return view('manager.dashboard', compact(
            'stats', 'recentTasks', 'overdueTask',
            'tasksByStatus', 'tasksByPriority', 'topEmployees', 'recentLogs',
            'subStats', 'expiringSoonSubs'
        ));
    }
}
