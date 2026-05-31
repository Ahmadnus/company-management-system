@extends('layouts.app')
@section('title', 'اشتراكات ' . $customer->name)
@section('page-title', 'اشتراكات العميل')

@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.customers.index') }}">العملاء</a>
  <span class="breadcrumb-sep">›</span>
  <a href="{{ route('manager.customers.show', $customer) }}">{{ $customer->name }}</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">الاشتراكات</span>
</div>

{{-- رأس العميل --}}
<div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;padding:18px 22px;
  background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);
  flex-direction:row-reverse">
  <img src="{{ $customer->avatar_url }}" class="user-avatar"
    style="width:52px;height:52px;border:2px solid var(--border)">
  <div style="text-align:right;flex:1">
    <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:800">{{ $customer->name }}</h2>
    @if($customer->company)
    <div style="font-size:13px;color:var(--text-muted)">{{ $customer->company }}</div>
    @endif
  </div>
  <div style="display:flex;gap:10px">
    <a href="{{ route('manager.customers.show', $customer) }}" class="btn btn-ghost btn-sm">← ملف العميل</a>
    <a href="{{ route('manager.subscriptions.create') }}?customer_id={{ $customer->id }}"
      class="btn btn-primary">+ اشتراك جديد</a>
  </div>
</div>

{{-- إحصاءات --}}
<div class="stats-grid" style="grid-template-columns:repeat(5,1fr);margin-bottom:24px">
  <div class="stat-card indigo"><div class="stat-icon indigo">📦</div><div class="stat-value">{{ $stats['total'] }}</div><div class="stat-label">الإجمالي</div></div>
  <div class="stat-card green"><div class="stat-icon green">✅</div><div class="stat-value">{{ $stats['active'] }}</div><div class="stat-label">نشطة</div></div>
  <div class="stat-card amber"><div class="stat-icon amber">⚠</div><div class="stat-value">{{ $stats['expiring_soon'] }}</div><div class="stat-label">تنتهي قريباً</div></div>
  <div class="stat-card red"><div class="stat-icon red">❌</div><div class="stat-value">{{ $stats['expired'] }}</div><div class="stat-label">منتهية</div></div>
  <div class="stat-card green"><div class="stat-icon green">💰</div><div class="stat-value">${{ number_format($stats['revenue'],0) }}</div><div class="stat-label">الإيرادات</div></div>
</div>

{{-- قائمة الاشتراكات --}}
<div class="card">
  <div class="card-header">
    <h3 class="card-title">الاشتراكات ({{ $subscriptions->count() }})</h3>
  </div>

  @forelse($subscriptions as $sub)
  @php $days = $sub->days_remaining; @endphp
  <div style="padding:18px 22px;border-bottom:1px solid var(--border-light);
    background:{{ $sub->is_expiring_soon ? 'rgba(245,158,11,.03)' : '' }}">
    <div style="display:flex;align-items:flex-start;gap:14px;flex-direction:row-reverse">

      {{-- نوع الخدمة --}}
      <div style="width:44px;height:44px;border-radius:var(--radius-md);
        background:var(--indigo-dim);display:flex;align-items:center;
        justify-content:center;font-size:20px;flex-shrink:0">
        @php $icons=['hosting'=>'🌐','domain'=>'🔗','maintenance'=>'🔧','ssl'=>'🔒','email'=>'📧','design'=>'🎨','development'=>'💻','seo'=>'📈','other'=>'📦']; @endphp
        {{ $icons[$sub->service_type] ?? '📦' }}
      </div>

      {{-- تفاصيل --}}
      <div style="flex:1;text-align:right">
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;flex-direction:row-reverse;margin-bottom:5px">
          <a href="{{ route('manager.subscriptions.show', $sub) }}"
            style="font-size:15px;font-weight:700;color:var(--text-primary);text-decoration:none">
            {{ $sub->service_name }}
          </a>
          <span class="badge {{ $sub->status_color }}">{{ $sub->status_label }}</span>
          @if($sub->is_expiring_soon)
            <span class="badge amber">⚠ {{ $days }} يوم</span>
          @endif
          @if($sub->auto_renew)
            <span class="badge green" style="font-size:10px">🔄 تلقائي</span>
          @endif
        </div>

        <div style="display:flex;gap:18px;flex-wrap:wrap;font-size:12px;color:var(--text-muted)">
          <span>📅 {{ $sub->start_date->format('d/m/Y') }}</span>
          @if($sub->end_date)
            <span style="color:{{ $sub->is_expiring_soon ? 'var(--amber)' : 'inherit' }}">
              🏁 {{ $sub->end_date->format('d/m/Y') }}
            </span>
          @endif
          <span class="badge indigo" style="font-size:10px">{{ $sub->service_type_label }}</span>
          <span style="color:var(--green);font-weight:600">💰 ${{ number_format($sub->price,2) }}</span>
        </div>

        @if($sub->end_date && $sub->status === 'active')
        <div style="margin-top:8px;max-width:300px">
          <div class="progress-bar-wrap" style="height:4px">
            <div class="progress-bar-fill {{ $sub->progress_percent>=90?'red':($sub->progress_percent>=70?'amber':'green') }}"
              style="width:{{ $sub->progress_percent }}%"></div>
          </div>
        </div>
        @endif
      </div>

      {{-- أزرار --}}
      <div style="display:flex;gap:6px;flex-shrink:0">
        <a href="{{ route('manager.subscriptions.show', $sub) }}" class="btn btn-ghost btn-sm">عرض</a>
        <a href="{{ route('manager.subscriptions.edit', $sub) }}" class="btn btn-ghost btn-sm">تعديل</a>
        <form method="POST" action="{{ route('manager.subscriptions.destroy', $sub) }}" style="display:inline">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red)"
            data-confirm="حذف «{{ $sub->service_name }}»؟">✕</button>
        </form>
      </div>

    </div>
  </div>
  @empty
  <div class="empty-state" style="padding:64px">
    <span style="font-size:40px">📦</span>
    <h3>لا توجد اشتراكات</h3>
    <p>أضف أول اشتراك لهذا العميل.</p>
    <a href="{{ route('manager.subscriptions.create') }}?customer_id={{ $customer->id }}"
      class="btn btn-primary" style="margin-top:8px">+ اشتراك جديد</a>
  </div>
  @endforelse
</div>
@endsection
