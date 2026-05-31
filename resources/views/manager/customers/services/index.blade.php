@extends('layouts.app')
@section('title', 'خدمات ' . $customer->name)
@section('page-title', 'خدمات العميل')

@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.customers.index') }}">العملاء</a>
  <span class="breadcrumb-sep">›</span>
  <a href="{{ route('manager.customers.show', $customer) }}">{{ $customer->name }}</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">الخدمات</span>
</div>

{{-- رأس العميل --}}
<div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;padding:18px 22px;
  background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);
  flex-direction:row-reverse">
  <img src="{{ $customer->avatar_url }}" class="user-avatar" style="width:52px;height:52px;border:2px solid var(--border)">
  <div style="text-align:right;flex:1">
    <h2 style="font-family:var(--font-heading);font-size:18px;font-weight:800">{{ $customer->name }}</h2>
    @if($customer->company)<div style="font-size:13px;color:var(--text-muted)">{{ $customer->company }}</div>@endif
  </div>
  <div style="display:flex;gap:10px">
    <a href="{{ route('manager.customers.show', $customer) }}" class="btn btn-ghost btn-sm">← العودة للعميل</a>
    <button class="btn btn-primary" data-modal-open="addSubModal">+ إضافة خدمة</button>
  </div>
</div>

{{-- بطاقات الإحصاء --}}
@php
  $active    = $services->where('status','active')->count();
  $expiring  = $services->filter(fn($s) => $s->is_expiring_soon)->count();
  $expired   = $services->where('status','expired')->count();
  $totalVal  = $services->where('status','active')->sum('price');
@endphp
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:24px">
  <div class="stat-card green"><div class="stat-icon green">✅</div><div class="stat-value">{{ $active }}</div><div class="stat-label">خدمات نشطة</div></div>
  <div class="stat-card amber"><div class="stat-icon amber">⚠</div><div class="stat-value">{{ $expiring }}</div><div class="stat-label">تنتهي قريباً</div></div>
  <div class="stat-card red"><div class="stat-icon red">❌</div><div class="stat-value">{{ $expired }}</div><div class="stat-label">منتهية</div></div>
  <div class="stat-card indigo"><div class="stat-icon indigo">💰</div><div class="stat-value">${{ number_format($totalVal, 0) }}</div><div class="stat-label">إجمالي الاشتراكات</div></div>
</div>

{{-- قائمة الاشتراكات --}}
<div class="card">
  <div class="card-header">
    <h3 class="card-title">الاشتراكات ({{ $services->count() }})</h3>
  </div>

  @if($services->isEmpty())
  <div class="empty-state" style="padding:64px">
    <span style="font-size:40px">📦</span>
    <h3>لا توجد خدمات مضافة</h3>
    <p>أضف أولى الخدمات لهذا العميل.</p>
    <button class="btn btn-primary" data-modal-open="addSubModal" style="margin-top:8px">+ إضافة خدمة</button>
  </div>
  @else

  <div style="display:flex;flex-direction:column;gap:0">
    @foreach($services as $sub)
    @php $daysLeft = $sub->days_remaining; @endphp
    <div style="padding:18px 22px;border-bottom:1px solid var(--border-light);
      background:{{ $sub->is_expiring_soon ? 'rgba(245,158,11,.04)' : '' }}">
      <div style="display:flex;align-items:flex-start;gap:14px;flex-direction:row-reverse">

        {{-- أيقونة الخدمة --}}
        <div style="width:46px;height:46px;border-radius:var(--radius-md);
          background:var(--indigo-dim);display:flex;align-items:center;
          justify-content:center;font-size:22px;flex-shrink:0">
          {{ $sub->service->icon ?? '🔧' }}
        </div>

        {{-- التفاصيل --}}
        <div style="flex:1;text-align:right">
          <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px;flex-direction:row-reverse">
            <span style="font-size:15px;font-weight:700;color:var(--text-primary)">{{ $sub->service->name }}</span>
            <span class="badge {{ $sub->status_color }}">{{ $sub->status_label }}</span>
            @if($sub->is_expiring_soon)
              <span class="badge amber">⚠ تنتهي خلال {{ $daysLeft }} يوم</span>
            @endif
            @if($sub->auto_renew)
              <span class="badge green" style="font-size:10px">🔄 تجديد تلقائي</span>
            @endif
          </div>

          <div style="display:flex;gap:20px;flex-wrap:wrap;font-size:12.5px;color:var(--text-muted)">
            <span>📅 البداية: {{ $sub->start_date->format('d/m/Y') }}</span>
            @if($sub->end_date)
            <span style="color:{{ $sub->is_expiring_soon ? 'var(--amber)' : '' }}">
              🏁 الانتهاء: {{ $sub->end_date->format('d/m/Y') }}
            </span>
            @endif
            <span style="color:var(--green);font-weight:600">
              💰 ${{ number_format($sub->price, 2) }}
              / {{ $sub->service->billing_cycle_label }}
            </span>
            @if($sub->end_date && $sub->status === 'active')
            <span>⏳ {{ $daysLeft }} يوم متبقٍ</span>
            @endif
          </div>

          @if($sub->notes)
          <div style="margin-top:6px;font-size:12.5px;color:var(--text-secondary);
            background:var(--bg-elevated);padding:7px 12px;border-radius:var(--radius-md);
            border-right:3px solid var(--indigo);display:inline-block;text-align:right">
            {{ $sub->notes }}
          </div>
          @endif

          @if($sub->end_date && $sub->status === 'active')
          <div style="margin-top:10px;max-width:300px">
            @php
              $total = $sub->start_date->diffInDays($sub->end_date);
              $elapsed = $sub->start_date->diffInDays(now());
              $pct = $total > 0 ? min(100, round($elapsed / $total * 100)) : 0;
            @endphp
            <div style="display:flex;justify-content:space-between;margin-bottom:3px">
              <span style="font-size:10px;color:var(--text-muted)">{{ $pct }}% مضى</span>
              <span style="font-size:10px;color:var(--text-muted)">مدة الاشتراك</span>
            </div>
            <div class="progress-bar-wrap" style="height:5px">
              <div class="progress-bar-fill {{ $pct >= 90 ? 'red' : ($pct >= 70 ? 'amber' : 'green') }}"
                style="width:{{ $pct }}%"></div>
            </div>
          </div>
          @endif
        </div>

        {{-- أزرار --}}
        <div style="display:flex;gap:6px;flex-shrink:0">
          <button class="btn btn-ghost btn-sm"
            onclick="openEditSub(
              {{ $sub->id }},
              '{{ $sub->start_date->format('Y-m-d') }}',
              '{{ $sub->end_date?->format('Y-m-d') ?? '' }}',
              {{ $sub->price }},
              '{{ $sub->status }}',
              {{ $sub->auto_renew ? 'true' : 'false' }},
              '{{ addslashes($sub->notes ?? '') }}'
            )">تعديل</button>
          <form method="POST"
            action="{{ route('manager.customers.services.destroy', [$customer, $sub]) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red)"
              data-confirm="حذف اشتراك «{{ $sub->service->name }}»؟">
              حذف
            </button>
          </form>
        </div>

      </div>
    </div>
    @endforeach
  </div>
  @endif
</div>

{{-- مودال إضافة اشتراك --}}
<div class="modal-overlay" id="addSubModal">
  <div class="modal" style="max-width:520px">
    <div class="modal-header">
      <h3 class="modal-title">إضافة خدمة لـ {{ $customer->name }}</h3>
      <button class="modal-close" onclick="document.getElementById('addSubModal').classList.remove('open')">✕</button>
    </div>
    <form method="POST" action="{{ route('manager.customers.services.store', $customer) }}">
      @csrf
      <div class="modal-body" style="display:flex;flex-direction:column;gap:16px">

        <div class="form-group">
          <label class="form-label">نوع الخدمة <span class="required">*</span></label>
          <select name="service_id" class="form-select" required id="serviceSelect"
            onchange="fillDefaultPrice(this)">
            <option value="">— اختر خدمة —</option>
            @foreach($availableServices as $svc)
            <option value="{{ $svc->id }}"
              data-price="{{ $svc->default_price }}"
              data-cycle="{{ $svc->billing_cycle_label }}">
              {{ $svc->icon ?? '🔧' }} {{ $svc->name }} — ${{ number_format($svc->default_price, 2) }}
            </option>
            @endforeach
          </select>
          @error('service_id')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">تاريخ البدء <span class="required">*</span></label>
            <input type="date" name="start_date" class="form-control"
              value="{{ date('Y-m-d') }}" required>
            @error('start_date')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ الانتهاء</label>
            <input type="date" name="end_date" class="form-control" id="endDateInput">
            @error('end_date')<p class="form-error">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">السعر المتفق عليه ($) <span class="required">*</span></label>
            <input type="number" name="price" id="priceInput" class="form-control"
              placeholder="0.00" min="0" step="0.01" required>
            @error('price')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">الحالة <span class="required">*</span></label>
            <select name="status" class="form-select" required>
              <option value="active">نشط</option>
              <option value="pending">معلق</option>
              <option value="cancelled">ملغى</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">ملاحظات</label>
          <textarea name="notes" class="form-control" rows="2" placeholder="أي ملاحظات خاصة بهذا الاشتراك…"></textarea>
        </div>

        <div class="form-group">
          <label class="checkbox-group" style="cursor:pointer;flex-direction:row-reverse;justify-content:flex-end">
            <span style="font-size:13.5px;color:var(--text-secondary)">تجديد تلقائي عند الانتهاء</span>
            <input type="hidden" name="auto_renew" value="0">
            <input type="checkbox" name="auto_renew" value="1" style="accent-color:var(--indigo)">
          </label>
        </div>

      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">إضافة الخدمة</button>
        <button type="button" class="btn btn-ghost"
          onclick="document.getElementById('addSubModal').classList.remove('open')">إلغاء</button>
      </div>
    </form>
  </div>
</div>

{{-- مودال تعديل اشتراك --}}
<div class="modal-overlay" id="editSubModal">
  <div class="modal" style="max-width:520px">
    <div class="modal-header">
      <h3 class="modal-title">تعديل الاشتراك</h3>
      <button class="modal-close" onclick="document.getElementById('editSubModal').classList.remove('open')">✕</button>
    </div>
    <form method="POST" id="editSubForm">
      @csrf @method('PUT')
      <div class="modal-body" style="display:flex;flex-direction:column;gap:16px">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">تاريخ البدء <span class="required">*</span></label>
            <input type="date" name="start_date" id="esub_start" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ الانتهاء</label>
            <input type="date" name="end_date" id="esub_end" class="form-control">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">السعر ($) <span class="required">*</span></label>
            <input type="number" name="price" id="esub_price" class="form-control" min="0" step="0.01" required>
          </div>
          <div class="form-group">
            <label class="form-label">الحالة <span class="required">*</span></label>
            <select name="status" id="esub_status" class="form-select" required>
              <option value="active">نشط</option>
              <option value="expired">منتهي</option>
              <option value="cancelled">ملغى</option>
              <option value="pending">معلق</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">ملاحظات</label>
          <textarea name="notes" id="esub_notes" class="form-control" rows="2"></textarea>
        </div>
        <div class="form-group">
          <label class="checkbox-group" style="cursor:pointer;flex-direction:row-reverse;justify-content:flex-end">
            <span style="font-size:13.5px;color:var(--text-secondary)">تجديد تلقائي</span>
            <input type="hidden" name="auto_renew" value="0">
            <input type="checkbox" name="auto_renew" id="esub_renew" value="1" style="accent-color:var(--indigo)">
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
        <button type="button" class="btn btn-ghost"
          onclick="document.getElementById('editSubModal').classList.remove('open')">إلغاء</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
// ملء السعر الافتراضي عند اختيار الخدمة
function fillDefaultPrice(sel) {
  const opt = sel.options[sel.selectedIndex];
  if (opt.dataset.price) {
    document.getElementById('priceInput').value = parseFloat(opt.dataset.price).toFixed(2);
  }
  // اقتراح تاريخ انتهاء بعد سنة
  const start = document.querySelector('[name=start_date]').value;
  if (start) {
    const d = new Date(start);
    d.setFullYear(d.getFullYear() + 1);
    document.getElementById('endDateInput').value = d.toISOString().split('T')[0];
  }
}

// فتح مودال التعديل
function openEditSub(id, start, end, price, status, autoRenew, notes) {
  const base = '{{ route("manager.customers.services.update", [$customer, ":id"]) }}';
  document.getElementById('editSubForm').action = base.replace(':id', id);
  document.getElementById('esub_start').value   = start;
  document.getElementById('esub_end').value     = end;
  document.getElementById('esub_price').value   = parseFloat(price).toFixed(2);
  document.getElementById('esub_status').value  = status;
  document.getElementById('esub_renew').checked = autoRenew;
  document.getElementById('esub_notes').value   = notes;
  document.getElementById('editSubModal').classList.add('open');
}
</script>
@endpush
@endsection
