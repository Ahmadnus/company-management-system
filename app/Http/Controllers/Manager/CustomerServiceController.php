<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Customer, CustomerService, Service, Notification, User};
use Illuminate\Http\Request;

class CustomerServiceController extends Controller
{
    // ── قائمة خدمات عميل معين ────────────────────────────────────
    public function index(Customer $customer)
    {
        $services        = $customer->customerServices()->with('service')->get();
        $availableServices = Service::active()->orderBy('name')->get();

        return view('manager.customers.services.index',
            compact('customer', 'services', 'availableServices'));
    }

    // ── إضافة خدمة لعميل ─────────────────────────────────────────
    public function store(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'service_id'  => 'required|exists:services,id',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after:start_date',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:active,pending,cancelled',
            'auto_renew'  => 'boolean',
            'notes'       => 'nullable|string|max:1000',
        ]);

        $data['customer_id'] = $customer->id;
        $data['created_by']  = auth()->id();
        $data['auto_renew']  = $request->boolean('auto_renew');

        $sub = CustomerService::create($data);

        AuditLog::record(
            'created',
            "أضاف خدمة «{$sub->service->name}» للعميل «{$customer->name}»",
            $sub
        );

        return back()->with('success', "تم إضافة خدمة «{$sub->service->name}» بنجاح.");
    }

    // ── تعديل اشتراك ─────────────────────────────────────────────
    public function update(Request $request, Customer $customer, CustomerService $subscription)
    {
        abort_unless($subscription->customer_id === $customer->id, 404);

        $data = $request->validate([
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after:start_date',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:active,expired,cancelled,pending',
            'auto_renew'  => 'boolean',
            'notes'       => 'nullable|string|max:1000',
        ]);

        $data['auto_renew'] = $request->boolean('auto_renew');
        $subscription->update($data);

        AuditLog::record(
            'updated',
            "عدّل اشتراك خدمة «{$subscription->service->name}» للعميل «{$customer->name}»",
            $subscription
        );

        return back()->with('success', 'تم تحديث الاشتراك بنجاح.');
    }

    // ── حذف اشتراك ───────────────────────────────────────────────
    public function destroy(Customer $customer, CustomerService $subscription)
    {
        abort_unless($subscription->customer_id === $customer->id, 404);

        $name = $subscription->service->name;
        $subscription->delete();

        AuditLog::record(
            'deleted',
            "حذف خدمة «{$name}» من العميل «{$customer->name}»",
        );

        return back()->with('success', "تم حذف خدمة «{$name}».");
    }

    // ── صفحة كل الاشتراكات المنتهية قريباً (للمدير) ──────────────
    public function expiringSoon()
    {
        $subscriptions = CustomerService::expiringSoon(30)
            ->with(['customer', 'service'])
            ->orderBy('end_date')
            ->get();

        $overdue = CustomerService::overdue()
            ->with(['customer', 'service'])
            ->orderBy('end_date')
            ->get();

        return view('manager.services.expiring',
            compact('subscriptions', 'overdue'));
    }

    // ── CRUD لأنواع الخدمات ───────────────────────────────────────
    public function servicesList()
    {
        $services = Service::withCount('customerServices')
                           ->orderBy('name')
                           ->paginate(20);
        return view('manager.services.index', compact('services'));
    }

    public function servicesStore(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100|unique:services,name',
            'description'   => 'nullable|string|max:500',
            'default_price' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,quarterly,yearly,one_time',
            'icon'          => 'nullable|string|max:10',
        ]);

        $data['created_by'] = auth()->id();
        $service = Service::create($data);

        AuditLog::record('created', "أنشأ خدمة جديدة: «{$service->name}»", $service);

        return back()->with('success', "تم إنشاء خدمة «{$service->name}» بنجاح.");
    }

    public function servicesUpdate(Request $request, Service $service)
    {
        $data = $request->validate([
            'name'          => "required|string|max:100|unique:services,name,{$service->id}",
            'description'   => 'nullable|string|max:500',
            'default_price' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,quarterly,yearly,one_time',
            'icon'          => 'nullable|string|max:10',
            'is_active'     => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $service->update($data);

        return back()->with('success', 'تم تحديث الخدمة بنجاح.');
    }

    public function servicesDestroy(Service $service)
    {
        if ($service->customerServices()->exists()) {
            return back()->with('error',
                'لا يمكن حذف هذه الخدمة لأنها مرتبطة باشتراكات.');
        }
        $name = $service->name;
        $service->delete();
        return back()->with('success', "تم حذف خدمة «{$name}».");
    }
}
