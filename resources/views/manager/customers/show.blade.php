@extends('layouts.app')
@section('title', $customer->name)
@section('page-title', 'تفاصيل العميل')

@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.customers.index') }}">العملاء</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">{{ $customer->name }}</span>
</div>

@php
  $statusAr     = ['active'=>'نشط','inactive'=>'غير نشط','prospect'=>'محتمل','churned'=>'مغادر'];
  $statusColors = ['active'=>'green','inactive'=>'gray','prospect'=>'blue','churned'=>'red'];
@endphp

{{-- رأس الصفحة --}}
<div class="page-header">
  <div style="display:flex;align-items:center;gap:16px;flex-direction:row-reverse">
    <img src="{{ $customer->avatar_url }}" class="user-avatar"
         style="width:56px;height:56px;border:3px solid var(--border)">
    <div style="text-align:right">
      <h1 class="page-heading">{{ $customer->name }}</h1>
      <div style="display:flex;gap:8px;margin-top:4px;flex-wrap:wrap">
        @if($customer->company)
          <span style="font-size:13px;color:var(--text-muted)">{{ $customer->company }}</span>
        @endif
        <span class="badge {{ $statusColors[$customer->status]??'gray' }}">
          {{ $statusAr[$customer->status]??$customer->status }}
        </span>
      </div>
    </div>
  </div>
  <div class="page-header-right">
    <a href="{{ route('manager.customers.edit', $customer) }}" class="btn btn-secondary">تعديل</a>
    <form method="POST" action="{{ route('manager.customers.destroy', $customer) }}" style="display:inline">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-danger" data-confirm="حذف العميل {{ $customer->name }}؟">حذف</button>
    </form>
  </div>
</div>

<div class="detail-grid">

{{-- ── العمود الرئيسي ─────────────────────────────────────────── --}}
<div style="display:flex;flex-direction:column;gap:20px">

  {{-- ── قسم الخدمات ────────────────────────────────────────── --}}
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">
        الخدمات المشتركة
        @if($customer->customerServices->count())
          <span class="badge indigo" style="margin-right:6px">{{ $customer->customerServices->count() }}</span>
        @endif
      </h3>
      <button class="btn btn-primary btn-sm" data-modal-open="addServiceModal">
        + ربط خدمة
      </button>
    </div>

    @if($customer->customerServices->count())
    <div style="display:flex;flex-direction:column">
      @foreach($customer->customerServices as $sub)
      @php
        $daysLeft = $sub->days_remaining;
        $subColors = ['active'=>'green','expired'=>'red','cancelled'=>'gray','pending'=>'amber'];
        $subLabels = ['active'=>'نشط','expired'=>'منتهي','cancelled'=>'ملغى','pending'=>'معلق'];
      @endphp
      <div style="padding:16px 20px;border-bottom:1px solid var(--border-light);
                  background:{{ $sub->is_expiring_soon ? 'rgba(245,158,11,.04)' : '' }}">
        <div style="display:flex;align-items:flex-start;gap:12px;flex-direction:row-reverse">

          {{-- أيقونة --}}
          <div style="width:42px;height:42px;border-radius:var(--radius-md);background:var(--indigo-dim);
                      display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">
            {{ $sub->service->icon ?? '🔧' }}
          </div>

          {{-- تفاصيل --}}
          <div style="flex:1;text-align:right">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;flex-direction:row-reverse;margin-bottom:5px">
              <span style="font-size:14px;font-weight:700;color:var(--text-primary)">
                {{ $sub->service->name }}
              </span>
              <span class="badge {{ $subColors[$sub->status]??'gray' }}">
                {{ $subLabels[$sub->status]??$sub->status }}
              </span>
              @if($sub->is_expiring_soon)
                <span class="badge amber">⚠ ينتهي خلال {{ $daysLeft }} يوم</span>
              @endif
              @if($sub->auto_renew)
                <span class="badge green" style="font-size:10px">🔄 تجديد تلقائي</span>
              @endif
            </div>

            <div style="display:flex;gap:18px;flex-wrap:wrap;font-size:12px;color:var(--text-muted)">
              <span>📅 {{ $sub->start_date->format('d/m/Y') }}</span>
              @if($sub->end_date)
                <span style="color:{{ $sub->is_expiring_soon ? 'var(--amber)' : 'inherit' }}">
                  🏁 {{ $sub->end_date->format('d/m/Y') }}
                </span>
                @if($sub->status === 'active')
                  <span>⏳ {{ $daysLeft }} يوم متبقٍ</span>
                @endif
              @endif
              <span style="color:var(--green);font-weight:600">
                💰 ${{ number_format($sub->price, 2) }}
              </span>
            </div>

            @if($sub->notes)
            <div style="margin-top:6px;font-size:12px;color:var(--text-secondary);
                        background:var(--bg-elevated);padding:5px 10px;border-radius:var(--radius-md);
                        display:inline-block;border-right:3px solid var(--indigo)">
              {{ $sub->notes }}
            </div>
            @endif

            {{-- شريط تقدم الاشتراك --}}
            @if($sub->end_date && $sub->status === 'active')
            @php
              $totalDays   = max($sub->start_date->diffInDays($sub->end_date), 1);
              $elapsedDays = $sub->start_date->diffInDays(now());
              $pct         = min(100, round($elapsedDays / $totalDays * 100));
            @endphp
            <div style="margin-top:8px;max-width:280px">
              <div class="progress-bar-wrap" style="height:4px">
                <div class="progress-bar-fill {{ $pct >= 90 ? 'red' : ($pct >= 70 ? 'amber' : 'green') }}"
                     style="width:{{ $pct }}%"></div>
              </div>
            </div>
            @endif
          </div>

          {{-- أزرار --}}
          <div style="display:flex;gap:6px;flex-shrink:0">
            <button class="btn btn-ghost btn-sm"
              onclick="openEdit(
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
                data-confirm="إزالة خدمة {{ $sub->service->name }} من {{ $customer->name }}؟">
                ✕
              </button>
            </form>
          </div>

        </div>
      </div>
      @endforeach
    </div>
    @else
    <div class="empty-state" style="padding:40px">
      <span style="font-size:36px">📦</span>
      <h3>لا توجد خدمات مرتبطة</h3>
      <p>اضغط "ربط خدمة" لإضافة خدمة لهذا العميل</p>
    </div>
    @endif
  </div>

  {{-- ── الاشتراكات ──────────────────────────────────────────── --}}
  @php $subs = $customer->subscriptions; @endphp
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">
        الاشتراكات
        @if($subs->count())
          <span class="badge indigo" style="margin-right:6px">{{ $subs->count() }}</span>
        @endif
      </h3>
      <div style="display:flex;gap:8px">
        @if($subs->count())
        <a href="{{ route('manager.customers.subscriptions', $customer) }}"
          class="btn btn-ghost btn-sm">عرض الكل →</a>
        @endif
        <a href="{{ route('manager.subscriptions.create') }}?customer_id={{ $customer->id }}"
          class="btn btn-primary btn-sm">+ اشتراك جديد</a>
      </div>
    </div>

    @if($subs->count())
    <div style="display:flex;flex-direction:column">
      @foreach($subs->take(4) as $sub)
      @php $icons=['hosting'=>'🌐','domain'=>'🔗','maintenance'=>'🔧','ssl'=>'🔒','email'=>'📧','design'=>'🎨','development'=>'💻','seo'=>'📈','other'=>'📦']; @endphp
      <div style="display:flex;align-items:center;gap:12px;padding:13px 20px;
        border-bottom:1px solid var(--border-light);flex-direction:row-reverse">
        <div style="width:36px;height:36px;border-radius:var(--radius-md);
          background:var(--indigo-dim);display:flex;align-items:center;
          justify-content:center;font-size:16px;flex-shrink:0">
          {{ $icons[$sub->service_type] ?? '📦' }}
        </div>
        <div style="flex:1;min-width:0;text-align:right">
          <div style="font-size:13.5px;font-weight:600;color:var(--text-primary)">
            {{ $sub->service_name }}
          </div>
          <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px">
            @if($sub->end_date)
              {{ $sub->status === 'active' ? $sub->days_remaining.' يوم متبقٍ' : $sub->end_date->format('d/m/Y') }}
            @else
              بدون تاريخ انتهاء
            @endif
            · ${{ number_format($sub->price,2) }}
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-shrink:0">
          <span class="badge {{ $sub->status_color }}" style="font-size:10px">{{ $sub->status_label }}</span>
          @if($sub->is_expiring_soon)
            <span class="badge amber" style="font-size:10px">⚠ {{ $sub->days_remaining }}ي</span>
          @endif
          <a href="{{ route('manager.subscriptions.show', $sub) }}"
            class="btn btn-ghost btn-sm" style="padding:3px 8px">عرض</a>
        </div>
      </div>
      @endforeach
      @if($subs->count() > 4)
      <div style="padding:10px 20px;text-align:center">
        <a href="{{ route('manager.customers.subscriptions', $customer) }}"
          style="font-size:13px;color:var(--indigo-light)">
          عرض باقي {{ $subs->count() - 4 }} اشتراكات →
        </a>
      </div>
      @endif
    </div>
    @else
    <div class="empty-state" style="padding:32px">
      <span style="font-size:28px">📦</span>
      <p style="font-size:13px">لا توجد اشتراكات بعد.</p>
    </div>
    @endif
  </div>

  {{-- ── المهام ──────────────────────────────────────────────── --}}
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">المهام المرتبطة ({{ $customer->tasks->count() }})</h3>
      <a href="{{ route('manager.tasks.create') }}?customer_id={{ $customer->id }}"
         class="btn btn-ghost btn-sm">+ مهمة جديدة</a>
    </div>
    @if($customer->tasks->count())
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>العنوان</th><th>الحالة</th><th>الأولوية</th><th>الاستحقاق</th></tr></thead>
        <tbody>
          @foreach($customer->tasks as $task)
          <tr>
            <td><a href="{{ route('manager.tasks.show', $task) }}" style="color:var(--indigo-light)">{{ $task->title }}</a></td>
            <td><span class="badge {{ $task->status_color }}">{{ $task->status_label }}</span></td>
            <td><span class="badge {{ $task->priority_color }}">{{ $task->priority_label }}</span></td>
            <td style="font-size:13px;color:{{ $task->is_overdue?'var(--red)':'var(--text-secondary)' }}">
              {{ $task->due_date?->format('d/m/Y') ?? '—' }}
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="empty-state" style="padding:28px">
      <p style="font-size:13px">لا توجد مهام مرتبطة بهذا العميل.</p>
    </div>
    @endif
  </div>

  {{-- ── الملاحظات ───────────────────────────────────────────── --}}
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">الملاحظات ({{ $customer->notes->count() }})</h3>
    </div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:12px">
      @foreach($customer->notes as $note)
      <div style="background:var(--bg-elevated);border:1px solid var(--border-light);
                  border-radius:var(--radius-md);padding:14px 16px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px">
          <form method="POST" action="{{ route('manager.customers.notes.destroy', [$customer, $note]) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-ghost btn-sm"
              style="padding:2px 6px;color:var(--text-muted)" data-confirm="حذف الملاحظة؟">✕</button>
          </form>
          <div style="text-align:right">
            @if($note->title)
              <div style="font-size:13.5px;font-weight:600;color:var(--text-primary)">{{ $note->title }}</div>
            @endif
            <div style="font-size:11px;color:var(--text-muted)">
              {{ $note->user->name }} · {{ $note->created_at->diffForHumans() }}
            </div>
          </div>
        </div>
        <p style="font-size:13.5px;color:var(--text-secondary);line-height:1.6;text-align:right">
          {{ $note->body }}
        </p>
      </div>
      @endforeach
      <form method="POST" action="{{ route('manager.customers.notes.store', $customer) }}">
        @csrf
        <div class="form-group" style="margin-bottom:10px">
          <input type="text" name="title" class="form-control"
            placeholder="عنوان الملاحظة (اختياري)" style="margin-bottom:8px">
          <textarea name="body" class="form-control" rows="3"
            placeholder="اكتب ملاحظة…" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">إضافة ملاحظة</button>
      </form>
    </div>
  </div>

</div>

{{-- ── العمود الجانبي ──────────────────────────────────────────── --}}
<div style="display:flex;flex-direction:column;gap:18px">

  <div class="card">
    <div class="card-header"><h3 class="card-title">معلومات التواصل</h3></div>
    <div class="card-body">
      <div class="detail-meta-list">
        @if($customer->email)
        <div class="detail-meta-item">
          <span class="detail-meta-label">البريد</span>
          <a href="mailto:{{ $customer->email }}" style="color:var(--indigo-light);font-size:13.5px">
            {{ $customer->email }}
          </a>
        </div>
        @endif
        @if($customer->phone)
        <div class="detail-meta-item">
          <span class="detail-meta-label">الهاتف</span>
          <span class="detail-meta-value">{{ $customer->phone }}</span>
        </div>
        @endif
        @if($customer->industry)
        <div class="detail-meta-item">
          <span class="detail-meta-label">القطاع</span>
          <span class="detail-meta-value">{{ $customer->industry }}</span>
        </div>
        @endif
        @if($customer->city || $customer->country)
        <div class="detail-meta-item">
          <span class="detail-meta-label">الموقع</span>
          <span class="detail-meta-value">
            {{ implode(', ', array_filter([$customer->city, $customer->country])) }}
          </span>
        </div>
        @endif
        @if($customer->source)
        <div class="detail-meta-item">
          <span class="detail-meta-label">المصدر</span>
          <span class="detail-meta-value">{{ $customer->source }}</span>
        </div>
        @endif
        <div class="detail-meta-item">
          <span class="detail-meta-label">القيمة</span>
          <span class="detail-meta-value" style="color:var(--green);font-weight:700">
            ${{ number_format($customer->value, 0) }}
          </span>
        </div>
        @if($customer->assignedTo)
        <div class="detail-meta-item">
          <span class="detail-meta-label">معين لـ</span>
          <div style="display:flex;align-items:center;gap:8px;flex-direction:row-reverse">
            <img src="{{ $customer->assignedTo->avatar_url }}" class="user-avatar" style="width:22px;height:22px">
            <span class="detail-meta-value">{{ $customer->assignedTo->name }}</span>
          </div>
        </div>
        @endif
        <div class="detail-meta-item">
          <span class="detail-meta-label">تاريخ الإضافة</span>
          <span class="detail-meta-value">{{ $customer->created_at->format('d/m/Y') }}</span>
        </div>
      </div>
    </div>
  </div>

  {{-- ملخص الخدمات --}}
  @if($customer->customerServices->count())
  <div class="card">
    <div class="card-header"><h3 class="card-title">ملخص الخدمات</h3></div>
    <div class="card-body">
      <div class="detail-meta-list">
        <div class="detail-meta-item">
          <span class="detail-meta-label">نشطة</span>
          <span class="badge green">{{ $customer->customerServices->where('status','active')->count() }}</span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">تنتهي قريباً</span>
          <span class="badge amber">{{ $customer->customerServices->filter(fn($s)=>$s->is_expiring_soon)->count() }}</span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">منتهية</span>
          <span class="badge red">{{ $customer->customerServices->where('status','expired')->count() }}</span>
        </div>
        <div class="detail-meta-item">
          <span class="detail-meta-label">إجمالي الاشتراكات</span>
          <span class="detail-meta-value" style="color:var(--green);font-weight:700">
            ${{ number_format($customer->customerServices->where('status','active')->sum('price'), 2) }}
          </span>
        </div>
      </div>
    </div>
  </div>
  @endif

</div>
</div>

{{-- ══ مودال ربط خدمة جديدة ══════════════════════════════════════ --}}
<div class="modal-overlay" id="addServiceModal">
  <div class="modal" style="max-width:500px">
    <div class="modal-header">
      <h3 class="modal-title">ربط خدمة بـ {{ $customer->name }}</h3>
      <button class="modal-close"
        onclick="document.getElementById('addServiceModal').classList.remove('open')">✕</button>
    </div>
    <form method="POST" action="{{ route('manager.customers.services.store', $customer) }}">
      @csrf
      <div class="modal-body" style="display:flex;flex-direction:column;gap:16px">

        <div class="form-group">
          <label class="form-label">الخدمة <span class="required">*</span></label>
          <select name="service_id" class="form-select" required id="svcSelect"
            onchange="autoFillPrice(this)">
            <option value="">— اختر خدمة —</option>
            @foreach($availableServices as $svc)
            <option value="{{ $svc->id }}" data-price="{{ $svc->default_price }}">
              {{ $svc->icon ?? '🔧' }} {{ $svc->name }}
              — ${{ number_format($svc->default_price, 2) }} / {{ $svc->billing_cycle_label }}
            </option>
            @endforeach
          </select>
          @error('service_id')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">تاريخ البدء <span class="required">*</span></label>
            <input type="date" name="start_date" id="startDate" class="form-control"
              value="{{ date('Y-m-d') }}" required onchange="calcEndDate()">
            @error('start_date')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ الانتهاء</label>
            <input type="date" name="end_date" id="endDate" class="form-control">
            @error('end_date')<p class="form-error">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">السعر ($) <span class="required">*</span></label>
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
          <textarea name="notes" class="form-control" rows="2"
            placeholder="مثال: الخطة الاحترافية، 10 مستخدمين…"></textarea>
        </div>

        <div class="form-group">
          <label style="display:flex;align-items:center;gap:10px;cursor:pointer;
                        flex-direction:row-reverse;justify-content:flex-end">
            <span style="font-size:13.5px;color:var(--text-secondary)">تجديد تلقائي عند الانتهاء</span>
            <input type="hidden" name="auto_renew" value="0">
            <input type="checkbox" name="auto_renew" value="1"
              style="accent-color:var(--indigo);width:16px;height:16px">
          </label>
        </div>

      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">ربط الخدمة</button>
        <button type="button" class="btn btn-ghost"
          onclick="document.getElementById('addServiceModal').classList.remove('open')">إلغاء</button>
      </div>
    </form>
  </div>
</div>

{{-- ══ مودال تعديل اشتراك ════════════════════════════════════════ --}}
<div class="modal-overlay" id="editModal">
  <div class="modal" style="max-width:500px">
    <div class="modal-header">
      <h3 class="modal-title">تعديل الاشتراك</h3>
      <button class="modal-close"
        onclick="document.getElementById('editModal').classList.remove('open')">✕</button>
    </div>
    <form method="POST" id="editForm">
      @csrf @method('PUT')
      <div class="modal-body" style="display:flex;flex-direction:column;gap:16px">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">تاريخ البدء <span class="required">*</span></label>
            <input type="date" name="start_date" id="e_start" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ الانتهاء</label>
            <input type="date" name="end_date" id="e_end" class="form-control">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">السعر ($) <span class="required">*</span></label>
            <input type="number" name="price" id="e_price" class="form-control" min="0" step="0.01" required>
          </div>
          <div class="form-group">
            <label class="form-label">الحالة <span class="required">*</span></label>
            <select name="status" id="e_status" class="form-select" required>
              <option value="active">نشط</option>
              <option value="expired">منتهي</option>
              <option value="cancelled">ملغى</option>
              <option value="pending">معلق</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">ملاحظات</label>
          <textarea name="notes" id="e_notes" class="form-control" rows="2"></textarea>
        </div>
        <div class="form-group">
          <label style="display:flex;align-items:center;gap:10px;cursor:pointer;
                        flex-direction:row-reverse;justify-content:flex-end">
            <span style="font-size:13.5px;color:var(--text-secondary)">تجديد تلقائي</span>
            <input type="hidden" name="auto_renew" value="0">
            <input type="checkbox" name="auto_renew" id="e_renew" value="1"
              style="accent-color:var(--indigo);width:16px;height:16px">
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
        <button type="button" class="btn btn-ghost"
          onclick="document.getElementById('editModal').classList.remove('open')">إلغاء</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
// ملء السعر تلقائياً عند اختيار الخدمة + اقتراح تاريخ انتهاء بعد سنة
function autoFillPrice(sel) {
  const opt = sel.options[sel.selectedIndex];
  if (opt.dataset.price) {
    document.getElementById('priceInput').value = parseFloat(opt.dataset.price).toFixed(2);
  }
  calcEndDate();
}

function calcEndDate() {
  const start = document.getElementById('startDate').value;
  if (start) {
    const d = new Date(start);
    d.setFullYear(d.getFullYear() + 1);
    document.getElementById('endDate').value = d.toISOString().split('T')[0];
  }
}

// فتح مودال التعديل مع ملء البيانات
function openEdit(id, start, end, price, status, autoRenew, notes) {
  const base = '{{ route("manager.customers.services.update", [$customer, ":id"]) }}';
  document.getElementById('editForm').action = base.replace(':id', id);
  document.getElementById('e_start').value   = start;
  document.getElementById('e_end').value     = end;
  document.getElementById('e_price').value   = parseFloat(price).toFixed(2);
  document.getElementById('e_status').value  = status;
  document.getElementById('e_renew').checked = autoRenew;
  document.getElementById('e_notes').value   = notes;
  document.getElementById('editModal').classList.add('open');
}
</script>
@endpush

@endsection
