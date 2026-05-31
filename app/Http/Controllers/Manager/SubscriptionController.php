<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manager\SubscriptionRequest;
use App\Models\{AuditLog, Customer, CustomerSubscription, Notification, User};
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    // ── قائمة كل الاشتراكات ──────────────────────────────────────
    public function index(Request $request)
    {
        $query = CustomerSubscription::with('customer')->latest();

        if ($s = $request->search)          $query->search($s);
        if ($st = $request->status)         $query->where('status', $st);
        if ($type = $request->service_type) $query->ofType($type);
        if ($cid = $request->customer_id)   $query->forCustomer($cid);

        if ($request->expiring_soon)        $query->expiringSoon(30);

        if ($from = $request->date_from)    $query->whereDate('start_date', '>=', $from);
        if ($to   = $request->date_to)      $query->whereDate('end_date', '<=', $to);

        $subscriptions = $query->paginate(20)->withQueryString();

        $stats = [
            'total'         => CustomerSubscription::count(),
            'active'        => CustomerSubscription::active()->count(),
            'expired'       => CustomerSubscription::expired()->count(),
            'expiring_soon' => CustomerSubscription::expiringSoon(30)->count(),
            'revenue'       => CustomerSubscription::active()->sum('price'),
        ];

        $customers     = Customer::orderBy('name')->get();
        $serviceTypes  = CustomerSubscription::SERVICE_TYPES;

        return view('manager.subscriptions.index',
            compact('subscriptions', 'stats', 'customers', 'serviceTypes'));
    }

    // ── إنشاء اشتراك جديد ────────────────────────────────────────
    public function create(Request $request)
    {
        $customers    = Customer::orderBy('name')->get();
        $serviceTypes = CustomerSubscription::SERVICE_TYPES;
        $preCustomer  = $request->customer_id
            ? Customer::find($request->customer_id)
            : null;

        return view('manager.subscriptions.create',
            compact('customers', 'serviceTypes', 'preCustomer'));
    }

    public function store(SubscriptionRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        $subscription = CustomerSubscription::create($data);
        $subscription->load('customer');

        // تنبيه فوري إذا كانت الخدمة ستنتهي قريباً
        if ($subscription->is_expiring_soon) {
            $this->notifyManagers($subscription, 'new');
        }

        AuditLog::record(
            'created',
            "أضاف اشتراك «{$subscription->service_name}» للعميل «{$subscription->customer->name}»",
            $subscription
        );

        return redirect()
            ->route('manager.subscriptions.show', $subscription)
            ->with('success', "تم إنشاء الاشتراك بنجاح.");
    }

    // ── عرض اشتراك ───────────────────────────────────────────────
    public function show(CustomerSubscription $subscription)
    {
        $subscription->load('customer', 'creator');
        return view('manager.subscriptions.show', compact('subscription'));
    }

    // ── تعديل اشتراك ─────────────────────────────────────────────
    public function edit(CustomerSubscription $subscription)
    {
        $customers    = Customer::orderBy('name')->get();
        $serviceTypes = CustomerSubscription::SERVICE_TYPES;
        return view('manager.subscriptions.edit',
            compact('subscription', 'customers', 'serviceTypes'));
    }

    public function update(SubscriptionRequest $request, CustomerSubscription $subscription)
    {
        $old = $subscription->status;
        $subscription->update($request->validated());

        // إذا تغيرت الحالة لـ expired — أرسل تنبيه
        if ($old !== 'expired' && $subscription->fresh()->status === 'expired') {
            $this->notifyManagers($subscription, 'expired');
        }

        AuditLog::record(
            'updated',
            "عدّل اشتراك «{$subscription->service_name}» للعميل «{$subscription->customer->name}»",
            $subscription
        );

        return redirect()
            ->route('manager.subscriptions.show', $subscription)
            ->with('success', 'تم تحديث الاشتراك بنجاح.');
    }

    // ── حذف اشتراك ───────────────────────────────────────────────
    public function destroy(CustomerSubscription $subscription)
    {
        $name     = $subscription->service_name;
        $customer = $subscription->customer->name;

        AuditLog::record('deleted', "حذف اشتراك «{$name}» من العميل «{$customer}»", $subscription);
        $subscription->delete();

        return redirect()
            ->route('manager.subscriptions.index')
            ->with('success', "تم حذف اشتراك «{$name}».");
    }

    // ── اشتراكات عميل معين (يُستدعى من صفحة العميل) ──────────────
    public function forCustomer(Request $request, Customer $customer)
    {
        $subscriptions = $customer->subscriptions()
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->get();

        $serviceTypes  = CustomerSubscription::SERVICE_TYPES;
        $stats = [
            'total'         => $customer->subscriptions()->count(),
            'active'        => $customer->activeSubscriptions()->count(),
            'expiring_soon' => $customer->subscriptions()->expiringSoon(30)->count(),
            'expired'       => $customer->subscriptions()->expired()->count(),
            'revenue'       => $customer->activeSubscriptions()->sum('price'),
        ];

        return view('manager.subscriptions.customer',
            compact('customer', 'subscriptions', 'serviceTypes', 'stats'));
    }

    // ── تخزين من صفحة العميل (inline form) ───────────────────────
    public function storeForCustomer(SubscriptionRequest $request, Customer $customer)
    {
        $data                = $request->validated();
        $data['customer_id'] = $customer->id;
        $data['created_by']  = auth()->id();

        $subscription = CustomerSubscription::create($data);

        if ($subscription->is_expiring_soon) {
            $this->notifyManagers($subscription, 'new');
        }

        AuditLog::record(
            'created',
            "أضاف اشتراك «{$subscription->service_name}» للعميل «{$customer->name}»",
            $subscription
        );

        return back()->with('success', "تم إضافة خدمة «{$subscription->service_name}» بنجاح.");
    }

    // ── Helper: إرسال إشعار للمديرين ──────────────────────────────
    private function notifyManagers(CustomerSubscription $sub, string $event): void
    {
        $managers = User::where('role', 'manager')->where('is_active', true)->get();

        [$title, $body] = match($event) {
            'expired' => [
                "❌ انتهى اشتراك: {$sub->service_name}",
                "انتهى اشتراك «{$sub->service_name}» للعميل «{$sub->customer->name}».",
            ],
            'expiring' => [
                "⚠ اشتراك ينتهي خلال {$sub->days_remaining} يوم",
                "«{$sub->service_name}» للعميل «{$sub->customer->name}» ينتهي في {$sub->end_date?->format('d/m/Y')}.",
            ],
            default => [
                "📦 اشتراك جديد يستحق متابعة",
                "تم إضافة «{$sub->service_name}» للعميل «{$sub->customer->name}» وينتهي قريباً.",
            ],
        };

        foreach ($managers as $manager) {
            Notification::create([
                'user_id' => $manager->id,
                'type'    => 'subscription_alert',
                'title'   => $title,
                'body'    => $body,
                'link'    => route('manager.subscriptions.show', $sub),
            ]);
        }
    }
}
