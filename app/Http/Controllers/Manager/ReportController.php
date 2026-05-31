<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Customer, Task, User};
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $tasksByStatus   = Task::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        $tasksByPriority = Task::selectRaw('priority, count(*) as total')->groupBy('priority')->pluck('total','priority');
        $tasksByMonth    = Task::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, count(*) as total')
                               ->where('created_at', '>=', now()->subMonths(6))
                               ->groupBy('month')->orderBy('month')->pluck('total','month');

        $employeeStats = User::employees()
            ->withCount([
                'assignedTasks',
                'assignedTasks as completed_count'   => fn($q) => $q->where('status','completed'),
                'assignedTasks as overdue_count'     => fn($q) => $q->whereDate('due_date','<',now())->whereNotIn('status',['completed','cancelled']),
                'assignedTasks as in_progress_count' => fn($q) => $q->where('status','in_progress'),
            ])->get();

        $customerStats = [
            'total'    => Customer::count(),
            'active'   => Customer::where('status','active')->count(),
            'prospect' => Customer::where('status','prospect')->count(),
            'churned'  => Customer::where('status','churned')->count(),
        ];

        $recentActivity = AuditLog::with('user')->latest()->take(20)->get();

        $overdueTasks = Task::with(['assignees','customer'])->overdue()->latest('due_date')->take(10)->get();

        return view('manager.reports.index', compact(
            'tasksByStatus','tasksByPriority','tasksByMonth',
            'employeeStats','customerStats','recentActivity','overdueTasks'
        ));
    }
}
