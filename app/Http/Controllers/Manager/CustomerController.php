<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Customer, CustomerNote, User};
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::with(['assignedTo','createdBy'])->withCount('tasks');

        if ($s = $request->search)    $query->search($s);
        if ($st = $request->status)   $query->where('status', $st);
        if ($sort = $request->sort) {
            match($sort) {
                'name'  => $query->orderBy('name'),
                'value' => $query->orderByDesc('value'),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $customers = $query->paginate(15)->withQueryString();
        $employees = User::employees()->get();
        return view('manager.customers.index', compact('customers','employees'));
    }

    public function create()
    {
        $employees = User::employees()->get();
        return view('manager.customers.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'nullable|email|max:255',
            'phone'       => 'nullable|string|max:30',
            'company'     => 'nullable|string|max:255',
            'industry'    => 'nullable|string|max:100',
            'address'     => 'nullable|string|max:500',
            'city'        => 'nullable|string|max:100',
            'country'     => 'nullable|string|max:100',
            'status'      => 'required|in:active,inactive,prospect,churned',
            'source'      => 'nullable|string|max:100',
            'value'       => 'nullable|numeric|min:0',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        $data['created_by'] = auth()->id();
        $customer = Customer::create($data);
        AuditLog::record('created', "Created customer: {$customer->name}", $customer);
        return redirect()->route('manager.customers.show', $customer)->with('success','Customer created.');
    }

    public function show(Customer $customer)
    {
        $customer->load([
            'assignedTo', 'createdBy',
            'notes.user', 'tasks',
            'attachments',
            'customerServices.service',
        ]);

        $availableServices = \App\Models\Service::active()->orderBy('name')->get();

        return view('manager.customers.show', compact('customer', 'availableServices'));
    }

    public function edit(Customer $customer)
    {
        $employees = User::employees()->get();
        return view('manager.customers.edit', compact('customer','employees'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'nullable|email|max:255',
            'phone'       => 'nullable|string|max:30',
            'company'     => 'nullable|string|max:255',
            'industry'    => 'nullable|string|max:100',
            'address'     => 'nullable|string|max:500',
            'city'        => 'nullable|string|max:100',
            'country'     => 'nullable|string|max:100',
            'status'      => 'required|in:active,inactive,prospect,churned',
            'source'      => 'nullable|string|max:100',
            'value'       => 'nullable|numeric|min:0',
            'assigned_to' => 'nullable|exists:users,id',
        ]);
        AuditLog::record('updated', "Updated customer: {$customer->name}", $customer);
        $customer->update($data);
        return redirect()->route('manager.customers.show', $customer)->with('success','Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        AuditLog::record('deleted', "Deleted customer: {$customer->name}", $customer);
        $customer->delete();
        return redirect()->route('manager.customers.index')->with('success','Customer deleted.');
    }

    public function storeNote(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'title'      => 'nullable|string|max:255',
            'body'       => 'required|string',
            'is_private' => 'nullable|boolean',
        ]);
        $data['user_id']    = auth()->id();
        $data['is_private'] = $request->boolean('is_private');
        $customer->notes()->create($data);
        return back()->with('success','Note added.');
    }

    public function destroyNote(Customer $customer, CustomerNote $note)
    {
        $note->delete();
        return back()->with('success','Note deleted.');
    }
}
