@extends('layouts.app')
@section('title', 'خدمات تنتهي قريباً')
@section('page-title', 'تنبيهات الخدمات')

@section('content')
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading">تنبيهات الخدمات</h1>
    <p class="page-subheading">الاشتراكات التي تنتهي خلال 30 يوم أو انتهت دون تحديث</p>
  </div>
  <a href="{{ route('manager.services.index') }}" class="btn btn-secondary">← قائمة الخدمات</a>
</div>

{{-- منتهية الصلاحية ولم تُحدَّث --}}
@if($overdue->count())
<div class="card" style="margin-bottom:22px;border-color:rgba(239,68,68,.3)">
  <div class="card-header" style="background:var(--red-dim)">
    <h3 class="card-title" style="color:var(--red)">🚨 منتهية الصلاحية ({{ $overdue->count() }})</h3>
    <span class="badge red">تحتاج تحديثاً فورياً</span>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>العميل</th><th>الخدمة</th><th>تاريخ الانتهاء</th><th>مدة التأخير</th><th>السعر</th><th>إجراء</th></tr></thead>
      <tbody>
        @foreach($overdue as $sub)
        <tr>
          <td>
            <a href="{{ route('manager.customers.show', $sub->customer) }}" style="color:var(--indigo-light);font-weight:600">
              {{ $sub->customer->name }}
            </a>
            @if($sub->customer->company)<div class="text-xs text-muted">{{ $sub->customer->company }}</div>@endif
          </td>
          <td>
            <div style="display:flex;align-items:center;gap:8px;flex-direction:row-reverse">
              <span style="font-size:18px">{{ $sub->service->icon ?? '🔧' }}</span>
              <span style="font-weight:500;color:var(--text-primary)">{{ $sub->service->name }}</span>
            </div>
          </td>
          <td style="color:var(--red)">{{ $sub->end_date?->format('d/m/Y') }}</td>
          <td><span class="badge red">تأخر {{ abs($sub->days_remaining) }} يوم</span></td>
          <td style="color:var(--green);font-weight:700">${{ number_format($sub->price, 2) }}</td>
          <td>
            <a href="{{ route('manager.customers.services.index', $sub->customer) }}"
               class="btn btn-secondary btn-sm">تحديث</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endif

{{-- تنتهي قريباً --}}
<div class="card">
  <div class="card-header">
    <h3 class="card-title" style="color:var(--amber)">⚠ تنتهي خلال 30 يوم ({{ $subscriptions->count() }})</h3>
  </div>
  @if($subscriptions->count())
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>العميل</th><th>الخدمة</th><th>تاريخ الانتهاء</th><th>الأيام المتبقية</th><th>التجديد التلقائي</th><th>السعر</th><th>إجراء</th></tr></thead>
      <tbody>
        @foreach($subscriptions as $sub)
        @php $days = $sub->days_remaining; $urgency = $days <= 7 ? 'red' : ($days <= 15 ? 'amber' : 'blue'); @endphp
        <tr>
          <td>
            <a href="{{ route('manager.customers.show', $sub->customer) }}" style="color:var(--indigo-light);font-weight:600">
              {{ $sub->customer->name }}
            </a>
            @if($sub->customer->company)<div class="text-xs text-muted">{{ $sub->customer->company }}</div>@endif
          </td>
          <td>
            <div style="display:flex;align-items:center;gap:8px;flex-direction:row-reverse">
              <span style="font-size:18px">{{ $sub->service->icon ?? '🔧' }}</span>
              <span style="font-weight:500;color:var(--text-primary)">{{ $sub->service->name }}</span>
            </div>
          </td>
          <td style="font-size:13px;color:var(--text-secondary)">{{ $sub->end_date?->format('d/m/Y') }}</td>
          <td><span class="badge {{ $urgency }}">{{ $days }} يوم</span></td>
          <td>
            @if($sub->auto_renew)
              <span class="badge green">✓ تلقائي</span>
            @else
              <span class="badge gray">يدوي</span>
            @endif
          </td>
          <td style="color:var(--green);font-weight:700">${{ number_format($sub->price, 2) }}</td>
          <td>
            <a href="{{ route('manager.customers.services.index', $sub->customer) }}"
               class="btn btn-ghost btn-sm">إدارة</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  @else
  <div class="empty-state" style="padding:56px">
    <span style="font-size:40px">✅</span>
    <h3>لا توجد اشتراكات تنتهي قريباً</h3>
    <p>جميع الخدمات بخير. سيتم إشعارك تلقائياً قبل 30 يوم من أي انتهاء.</p>
  </div>
  @endif
</div>
@endsection
