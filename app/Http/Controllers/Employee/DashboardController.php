<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total'       => $user->assignedTasks()->count(),
            'new'         => $user->assignedTasks()->where('status','new')->count(),
            'in_progress' => $user->assignedTasks()->where('status','in_progress')->count(),
            'completed'   => $user->assignedTasks()->where('status','completed')->count(),
            'overdue'     => $user->assignedTasks()->overdue()->count(),
        ];

        $recentTasks  = $user->assignedTasks()->with('customer')->latest()->take(6)->get();
        $urgentTasks  = $user->assignedTasks()->with('customer')
                             ->whereIn('priority',['urgent','high'])
                             ->whereNotIn('status',['completed','cancelled'])
                             ->orderByRaw("FIELD(priority,'urgent','high')")->take(5)->get();
        $overdueTasks = $user->assignedTasks()->overdue()->with('customer')->take(5)->get();

        return view('employee.dashboard', compact('stats','recentTasks','urgentTasks','overdueTasks'));
    }
}
