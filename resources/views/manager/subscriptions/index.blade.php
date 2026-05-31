@extends('layouts.app')
@section('title','الاشتراكات')
@section('page-title','إدارة الاشتراكات')

@section('content')

{{-- بطاقات الإحصاء --}}
<div class="stats-grid stagger">
  <div class="stat-card indigo">
    <div class="stat-icon indigo">📦</div>
    <div class="stat-value">{{ $stats['total'] }}</div>
    <div class="stat-label">إجمالي الاشتراكات</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green">✅</div>
    <div class="stat-value">{{ $stats['active'] }}</div>
    <div class="stat-label">نشطة</div>
  </div>
  <div class="stat-card amber">
    <div class="stat-icon amber">⚠</div>
    <div class="stat-value">{{ $stats['expiring_soon'] }}</div>
    <div class="stat-label">تنتهي خلال 30 يوم</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon red">❌</div>
    <div class="stat-value">{{ $stats['expired'] }}</div>
    <div class="stat-label">منتهية</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green">💰</div>
    <div class="stat-value">${{ number_format($stats['revenue'],0) }}</div>
    <div class="stat-label">إيرادات الاشتراكات</div>
  </div>
</div>

{{-- رأس الصفحة --}}
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading">الاشتراكات</h1>
    <p class="page-subheading">إدارة جميع اشتراكات العملاء في خدمات الشركة</p>
  </div>
  <a href="{{ route('manager.subscriptions.create') }}" class="btn btn-primary">
    + اشتراك جديد
  </a>
</div>

{{-- فلاتر --}}
<form method="GET">
<div class="filters-bar">
  <input type="text" name="search" class="form-control"
    placeholder="ابحث بالخدمة أو العميل…"
    value="{{ request('search') }}" style="min-width:200px">
  <div class="filter-sep"></div>

  <select name="customer_id" class="form-select">
    <option value="">كل العملاء</option>
    @foreach($customers as $c)
    <option value="{{ $c->id }}" {{ request('customer_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>
    @endforeach
  </select>

  <select name="service_type" class="form-select">
    <option value="">كل الأنواع</option>
    @foreach($serviceTypes as $k=>$v)
    <option value="{{ $k }}" {{ request('service_type')===$k?'selected':'' }}>{{ $v }}</option>
    @endforeach
  </select>

  <select name="status" class="form-select">
    <option value="">كل الحالات</option>
    @foreach(\App\Models\CustomerSubscription::STATUSES as $k=>$v)
    <option value="{{ $k }}" {{ request('status')===$k?'selected':'' }}>{{ $v }}</option>
    @endforeach
  </select>

  <input type="date" name="date_from" class="form-control" title="من تاريخ" value="{{ request('date_from') }}" style="width:150px">
  <input type="date" name="date_to"   class="form-control" title="إلى تاريخ" value="{{ request('date_to') }}"   style="width:150px">

  <label style="display:flex;align-items:center;gap:6px;cursor:pointer;font-size:13px;color:var(--text-secondary);white-space:nowrap">
    <input type="checkbox" name="expiring_soon" value="1" {{ request('expiring_soon')?'checked':'' }} style="accent-color:var(--amber)">
    تنتهي قريباً
  </label>

  <button type="submit" class="btn btn-secondary">تصفية</button>
  @if(request()->hasAny(['search','customer_id','service_type','status','date_from','date_to','expiring_soon']))
  <a href="{{ route('manager.subscriptions.index') }}" class="btn btn-ghost">مسح</a>
  @endif
</div>
</form>

{{-- الجدول --}}
<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>الخدمة</th>
          <th>العميل</th>
          <th>النوع</th>
          <th>الحالة</th>
          <th>البداية</th>
          <th>الانتهاء</th>
          <th>المتبقي</th>
          <th>السعر</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($subscriptions as $sub)
        @php
          $days = $sub->days_remaining;
          $urgency = $sub->status==='expired' ? 'red'
                   : ($sub->is_expiring_soon && $days<=7 ? 'red'
                   : ($sub->is_expiring_soon ? 'amber' : ''));
        @endphp
        <tr style="background:{{ $sub->is_expiring_soon ? 'rgba(245,158,11,.03)' : '' }}">
          <td>
            <div style="font-weight:600;color:var(--text-primary)">{{ $sub->service_name }}</div>
            @if($sub->description)
            <div class="text-xs text-muted mt-1">{{ Str::limit($sub->description,45) }}</div>
            @endif
          </td>
          <td>
            <a href="{{ route('manager.customers.show', $sub->customer) }}"
              style="color:var(--indigo-light);font-weight:500">{{ $sub->customer->name }}</a>
            @if($sub->customer->company)
            <div class="text-xs text-muted">{{ $sub->customer->company }}</div>
            @endif
          </td>
          <td>
            <span class="badge indigo" style="font-size:10px">{{ $sub->service_type_label }}</span>
          </td>
          <td>
            <span class="badge {{ $sub->status_color }}">{{ $sub->status_label }}</span>
            @if($sub->auto_renew)<div style="font-size:10px;color:var(--green);margin-top:2px">🔄 تجديد تلقائي</div>@endif
          </td>
          <td style="font-size:13px;color:var(--text-secondary)">{{ $sub->start_date->format('d/m/Y') }}</td>
          <td style="font-size:13px;color:{{ $urgency ? 'var(--'.$urgency.')' : 'var(--text-secondary)' }}">
            {{ $sub->end_date?->format('d/m/Y') ?? '—' }}
          </td>
          <td>
            @if($sub->end_date && $sub->status==='active')
              <span class="badge {{ $urgency ?: 'blue' }}">{{ $days }} يوم</span>
            @else
              <span class="text-muted">—</span>
            @endif
          </td>
          <td style="color:var(--green);font-weight:700">${{ number_format($sub->price,2) }}</td>
          <td>
            <div style="display:flex;gap:5px">
              <a href="{{ route('manager.subscriptions.show', $sub) }}" class="btn btn-ghost btn-sm">عرض</a>
              <a href="{{ route('manager.subscriptions.edit', $sub) }}" class="btn btn-ghost btn-sm">تعديل</a>
              <form method="POST" action="{{ route('manager.subscriptions.destroy', $sub) }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red)"
                  data-confirm="حذف اشتراك «{{ $sub->service_name }}»؟">✕</button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="9">
          <div class="empty-state" style="padding:64px">
            <span style="font-size:40px">📦</span>
            <h3>لا توجد اشتراكات</h3>
            <p>ابدأ بإضافة اشتراك جديد لأحد العملاء.</p>
            <a href="{{ route('manager.subscriptions.create') }}" class="btn btn-primary" style="margin-top:8px">
              + اشتراك جديد
            </a>
          </div>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($subscriptions->hasPages())
  <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
    <span class="text-sm text-muted">
      عرض {{ $subscriptions->firstItem() }}–{{ $subscriptions->lastItem() }} من {{ $subscriptions->total() }}
    </span>
    <div class="pagination">
      @if($subscriptions->onFirstPage())<span class="page-link disabled">›</span>@else<a class="page-link" href="{{ $subscriptions->previousPageUrl() }}">›</a>@endif
      @foreach($subscriptions->getUrlRange(max(1,$subscriptions->currentPage()-2),min($subscriptions->lastPage(),$subscriptions->currentPage()+2)) as $page=>$url)
      <a class="page-link {{ $page==$subscriptions->currentPage()?'active':'' }}" href="{{ $url }}">{{ $page }}</a>
      @endforeach
      @if($subscriptions->hasMorePages())<a class="page-link" href="{{ $subscriptions->nextPageUrl() }}">‹</a>@else<span class="page-link disabled">‹</span>@endif
    </div>
  </div>
  @endif
</div>
@endsection
