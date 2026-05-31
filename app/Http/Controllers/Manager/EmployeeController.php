<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = User::employees();

        if ($s = $request->search) {
            $query->where(fn($q) => $q->where('name','like',"%$s%")->orWhere('email','like',"%$s%")->orWhere('department','like',"%$s%"));
        }
        if ($dept = $request->department) $query->where('department', $dept);

        $employees   = $query->withCount(['assignedTasks', 'assignedTasks as completed_tasks_count' => fn($q) => $q->where('status','completed')])->paginate(12)->withQueryString();
        $departments = User::employees()->whereNotNull('department')->distinct()->pluck('department');

        return view('manager.employees.index', compact('employees','departments'));
    }

    public function create()
    {
        return view('manager.employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|string|min:8|confirmed',
            'phone'      => 'nullable|string|max:30',
            'department' => 'nullable|string|max:100',
            'position'   => 'nullable|string|max:100',
            'bio'        => 'nullable|string|max:1000',
            'avatar'     => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = basename($data['avatar']);
        }

        $data['password'] = Hash::make($data['password']);
        $data['role']     = 'employee';

        $employee = User::create($data);
        AuditLog::record('created', "Created employee: {$employee->name}", $employee);

        return redirect()->route('manager.employees.show', $employee)->with('success', 'Employee added.');
    }

    public function show(User $employee)
    {
        abort_if($employee->role !== 'employee', 404);
        $employee->load(['assignedTasks' => fn($q) => $q->with('customer')->latest()->take(10)]);
        $stats = [
            'total'      => $employee->assignedTasks()->count(),
            'completed'  => $employee->assignedTasks()->where('status','completed')->count(),
            'in_progress'=> $employee->assignedTasks()->where('status','in_progress')->count(),
            'overdue'    => $employee->assignedTasks()->overdue()->count(),
        ];
        return view('manager.employees.show', compact('employee','stats'));
    }

    public function edit(User $employee)
    {
        abort_if($employee->role !== 'employee', 404);
        return view('manager.employees.edit', compact('employee'));
    }

    public function update(Request $request, User $employee)
    {
        abort_if($employee->role !== 'employee', 404);
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,'.$employee->id,
            'phone'      => 'nullable|string|max:30',
            'department' => 'nullable|string|max:100',
            'position'   => 'nullable|string|max:100',
            'bio'        => 'nullable|string|max:1000',
            'is_active'  => 'nullable|boolean',
            'avatar'     => 'nullable|image|max:2048',
            'password'   => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = basename($request->file('avatar')->store('avatars','public'));
        }
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['is_active'] = $request->boolean('is_active');

        AuditLog::record('updated', "Updated employee: {$employee->name}", $employee);
        $employee->update($data);

        return redirect()->route('manager.employees.show', $employee)->with('success', 'Employee updated.');
    }

    public function destroy(User $employee)
    {
        abort_if($employee->role !== 'employee', 404);
        AuditLog::record('deleted', "Deleted employee: {$employee->name}", $employee);
        $employee->delete();
        return redirect()->route('manager.employees.index')->with('success', 'Employee removed.');
    }
}
