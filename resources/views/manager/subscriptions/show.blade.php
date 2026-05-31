@extends('layouts.app')
@section('title', $subscription->service_name)
@section('page-title', 'تفاصيل الاشتراك')

@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.subscriptions.index') }}">الاشتراكات</a>
  <span class="breadcrumb-sep">›</span>
  <a href="{{ route('manager.customers.show', $subscription->customer) }}">{{ $subscription->customer->name }}</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">{{ $subscription->service_name }}</span>
</div>

<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading" style="font-size:20px">{{ $subscription->service_name }}</h1>
    <div style="display:flex;gap:8px;margin-top:6px;flex-wrap:wrap">
      <span class="badge {{ $subscription->status_color }}">{{ $subscription->status_label }}</span>
      <span class="badge indigo">{{ $subscription->service_type_label }}</span>
      @if($subscription->is_expiring_soon)
        <span class="badge amber">⚠ ينتهي خلال {{ $subscription->days_remaining }} يوم</span>
      @endif
      @if($subscription->is_overdue)
        <span class="badge red">❌ منتهي الصلاحية</span>
      @endif
      @if($subscription->auto_renew)
        <span class="badge green">🔄 تجديد تلقائي</span>
      @endif
    </div>
  </div>
  <div class="page-header-right">
    <a href="{{ route('manager.subscriptions.edit', $subscription) }}" class="btn btn-secondary">تعديل</a>
    <form method="POST" action="{{ route('manager.subscriptions.destroy', $subscription) }}" style="display:inline">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-danger"
        data-confirm="حذف هذا الاشتراك نهائياً؟ لا يمكن التراجع.">حذف</button>
    </form>
  </div>
</div>

{{-- تنبيه الانتهاء --}}
@if($subscription->is_overdue)
<div class="alert error" style="margin-bottom:20px">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
  هذا الاشتراك انتهى منذ {{ $subscription->end_date->diffForHumans() }}. يرجى تجديده أو تغيير حالته.
</div>
@elseif($subscription->is_expiring_soon)
<div class="alert warning" style="margin-bottom:20px">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
  ينتهي هذا الاشتراك خلال <strong>{{ $subscription->days_remaining }} يوم</strong>
  ({{ $subscription->end_date->format('d/m/Y') }}). لا تنسَ تجديده.
</div>
@endif

<div class="detail-grid">

{{-- يمين: التفاصيل --}}
<div style="display:flex;flex-direction:column;gap:20px">

  @if($subscription->description)
  <div class="card">
    <div class="card-header"><h3 class="card-title">الوصف</h3></div>
    <div class="card-body">
      <p style="color:var(--text-secondary);line-height:1.8">{{ $subscription->description }}</p>
    </div>
  </div>
  @endif

  {{-- شريط التقدم --}}
  @if($subscription->end_date && $subscription->start_date)
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">مدة الاشتراك</h3>
      <span style="font-size:20px;font-weight:900;
        color:{{ $subscription->progress_percent >= 90 ? 'var(--red)' : ($subscription->progress_percent >= 70 ? 'var(--amber)' : 'var(--green)') }}">
        {{ $subscription->progress_percent }}%
      </span>
    </div>
    <div class="card-body">
      <div class="progress-bar-wrap" style="height:10px;margin-bottom:12px">
        <div class="progress-bar-fill {{ $subscription->progress_percent>=90?'red':($subscription->progress_percent>=70?'amber':'green') }}"
          style="width:{{ $subscription->progress_percent }}%"></div>
      </div>
      <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted)">
        <span>{{ $subscription->start_date->format('d/m/Y') }}</span>
        <span>{{ $subscription->end_date->format('d/m/Y') }}</span>
      </div>
      @if($subscription->status === 'active')
      <div style="text-align:center;margin-top:10px">
        <span class="badge {{ $subscription->days_remaining<=7?'red':($subscription->days_remaining<=30?'amber':'green') }}"
          style="font-size:13px;padding:5px 14px">
          {{ $subscription->days_remaining }} يوم متبقٍ
        </span>
      </div>
      @endif
    </div>
  </div>
  @endif

  @if($subscription->notes)
  <div class="card">
    <div class="card-header"><h3 class="card-title">ملاحظات</h3></div>
    <div class="card-body">
      <p style="color:var(--text-secondary);line-height:1.8;white-space:pre-wrap">{{ $subscription->notes }}</p>
    </div>
  </div>
  @endif

</div>

{{-- يسار: المعلومات --}}
<div style="display:flex;flex-direction:column;gap:18px">

  <div class="card">
    <div class="card-header"><h3 class="card-title">معلومات الاشتراك</h3></div>
    <div class="card-body">
      <div class="detail-meta-list">
        <div class="detail-meta-item">
          <span class="detail-meta-label">العميل</span>
          <a href="{{ route('manager.customers.show', $subscription->customer) }}"
            style="color:var(--indigo-light);font-size:13.5px">{{ $subscription->customer->name }}</a>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">نوع الخدمة</span>
          <span class="detail-meta-value">{{ $subscription->service_type_label }}</span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">الحالة</span>
          <span class="badge {{ $subscription->status_color }}">{{ $subscription->status_label }}</span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">السعر</span>
          <span style="color:var(--green);font-weight:700;font-size:15px">
            ${{ number_format($subscription->price, 2) }}
          </span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">تاريخ البدء</span>
          <span class="detail-meta-value">{{ $subscription->start_date->format('d/m/Y') }}</span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">تاريخ الانتهاء</span>
          <span class="detail-meta-value"
            style="color:{{ $subscription->is_expiring_soon ? 'var(--amber)' : '' }}">
            {{ $subscription->end_date?->format('d/m/Y') ?? '—' }}
          </span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">المدة</span>
          <span class="detail-meta-value">{{ $subscription->duration_months }} شهر</span>
        </div>
        @if($subscription->renewal_date)
        <div class="detail-meta-item">
          <span class="detail-meta-label">تاريخ التجديد</span>
          <span class="detail-meta-value">{{ $subscription->renewal_date->format('d/m/Y') }}</span>
        </div>
        @endif
        <div class="detail-meta-item">
          <span class="detail-meta-label">تجديد تلقائي</span>
          <span class="badge {{ $subscription->auto_renew ? 'green' : 'gray' }}">
            {{ $subscription->auto_renew ? 'نعم' : 'لا' }}
          </span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">أنشأه</span>
          <span class="detail-meta-value">{{ $subscription->creator->name }}</span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">تاريخ الإضافة</span>
          <span class="detail-meta-value">{{ $subscription->created_at->format('d/m/Y') }}</span>
        </div>
      </div>
    </div>
  </div>

  <div style="display:flex;flex-direction:column;gap:10px">
    <a href="{{ route('manager.subscriptions.edit', $subscription) }}"
      class="btn btn-primary" style="justify-content:center">
      ✏️ تعديل الاشتراك
    </a>
    <a href="{{ route('manager.customers.show', $subscription->customer) }}"
      class="btn btn-secondary" style="justify-content:center">
      👤 ملف العميل
    </a>
    <a href="{{ route('manager.subscriptions.create') }}?customer_id={{ $subscription->customer_id }}"
      class="btn btn-ghost" style="justify-content:center">
      + اشتراك جديد لنفس العميل
    </a>
  </div>

</div>
</div>
@endsection
