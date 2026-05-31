@extends('layouts.app')
@section('title', 'أنواع الخدمات')
@section('page-title', 'الخدمات')

@section('content')
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading">أنواع الخدمات</h1>
    <p class="page-subheading">إدارة قائمة الخدمات المتاحة للعملاء</p>
  </div>
  <div class="page-header-right">
    <a href="{{ route('manager.services.expiring') }}" class="btn btn-secondary">
      ⚠ تنتهي قريباً
    </a>
    <button class="btn btn-primary" data-modal-open="addServiceModal">
      + إضافة خدمة
    </button>
  </div>
</div>

{{-- جدول الخدمات --}}
<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>الخدمة</th>
          <th>دورة الفاتورة</th>
          <th>السعر الافتراضي</th>
          <th>الاشتراكات</th>
          <th>الحالة</th>
          <th>الإجراءات</th>
        </tr>
      </thead>
      <tbody>
        @forelse($services as $service)
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;flex-direction:row-reverse">
              <span style="font-size:22px">{{ $service->icon ?? '🔧' }}</span>
              <div style="text-align:right">
                <div class="td-primary">{{ $service->name }}</div>
                @if($service->description)
                <div class="text-xs text-muted mt-1">{{ Str::limit($service->description, 55) }}</div>
                @endif
              </div>
            </div>
          </td>
          <td><span class="badge indigo">{{ $service->billing_cycle_label }}</span></td>
          <td><span style="color:var(--green);font-weight:700">${{ number_format($service->default_price, 2) }}</span></td>
          <td>
            <span class="badge blue">{{ $service->customer_services_count }} اشتراك</span>
          </td>
          <td>
            <span class="badge {{ $service->is_active ? 'green' : 'gray' }}">
              {{ $service->is_active ? 'نشط' : 'موقوف' }}
            </span>
          </td>
          <td>
            <div style="display:flex;gap:6px">
              <button class="btn btn-ghost btn-sm"
                onclick="openEditService({{ $service->id }}, '{{ addslashes($service->name) }}', '{{ addslashes($service->description) }}', {{ $service->default_price }}, '{{ $service->billing_cycle }}', '{{ $service->icon }}', {{ $service->is_active ? 'true' : 'false' }})">
                تعديل
              </button>
              @if($service->customer_services_count == 0)
              <form method="POST" action="{{ route('manager.services.destroy', $service) }}">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red)"
                  data-confirm="حذف خدمة «{{ $service->name }}»؟">
                  حذف
                </button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6">
          <div class="empty-state" style="padding:56px">
            <span style="font-size:40px">🔧</span>
            <h3>لا توجد خدمات بعد</h3>
            <p>ابدأ بإضافة خدماتك مثل: استضافة، دومين، صيانة…</p>
            <button class="btn btn-primary" data-modal-open="addServiceModal" style="margin-top:8px">
              + إضافة خدمة
            </button>
          </div>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($services->hasPages())
  <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
    <span class="text-sm text-muted">{{ $services->total() }} خدمة</span>
    <div class="pagination">
      @if($services->onFirstPage())<span class="page-link disabled">›</span>@else<a class="page-link" href="{{ $services->previousPageUrl() }}">›</a>@endif
      @foreach($services->getUrlRange(max(1,$services->currentPage()-2),min($services->lastPage(),$services->currentPage()+2)) as $page=>$url)
      <a class="page-link {{ $page==$services->currentPage()?'active':'' }}" href="{{ $url }}">{{ $page }}</a>
      @endforeach
      @if($services->hasMorePages())<a class="page-link" href="{{ $services->nextPageUrl() }}">‹</a>@else<span class="page-link disabled">‹</span>@endif
    </div>
  </div>
  @endif
</div>

{{-- مودال إضافة خدمة --}}
<div class="modal-overlay" id="addServiceModal">
  <div class="modal" style="max-width:480px">
    <div class="modal-header">
      <h3 class="modal-title">إضافة خدمة جديدة</h3>
      <button class="modal-close" onclick="document.getElementById('addServiceModal').classList.remove('open')">✕</button>
    </div>
    <form method="POST" action="{{ route('manager.services.store') }}">
      @csrf
      <div class="modal-body" style="display:flex;flex-direction:column;gap:16px">
        <div style="display:grid;grid-template-columns:1fr auto;gap:12px;align-items:end">
          <div class="form-group">
            <label class="form-label">اسم الخدمة <span class="required">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="مثال: استضافة ويب" required>
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">الأيقونة</label>
            <input type="text" name="icon" class="form-control" placeholder="🌐" style="width:64px;text-align:center;font-size:20px">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-control" rows="2" placeholder="وصف مختصر للخدمة…"></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">السعر الافتراضي ($) <span class="required">*</span></label>
            <input type="number" name="default_price" class="form-control" placeholder="0.00" min="0" step="0.01" required>
            @error('default_price')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">دورة الفاتورة <span class="required">*</span></label>
            <select name="billing_cycle" class="form-select" required>
              @foreach(\App\Models\Service::BILLING_CYCLES as $k => $v)
              <option value="{{ $k }}">{{ $v }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">إضافة الخدمة</button>
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addServiceModal').classList.remove('open')">إلغاء</button>
      </div>
    </form>
  </div>
</div>

{{-- مودال تعديل خدمة --}}
<div class="modal-overlay" id="editServiceModal">
  <div class="modal" style="max-width:480px">
    <div class="modal-header">
      <h3 class="modal-title">تعديل الخدمة</h3>
      <button class="modal-close" onclick="document.getElementById('editServiceModal').classList.remove('open')">✕</button>
    </div>
    <form method="POST" id="editServiceForm">
      @csrf @method('PUT')
      <div class="modal-body" style="display:flex;flex-direction:column;gap:16px">
        <div style="display:grid;grid-template-columns:1fr auto;gap:12px;align-items:end">
          <div class="form-group">
            <label class="form-label">اسم الخدمة <span class="required">*</span></label>
            <input type="text" name="name" id="edit_name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">الأيقونة</label>
            <input type="text" name="icon" id="edit_icon" class="form-control" style="width:64px;text-align:center;font-size:20px">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">السعر الافتراضي ($)</label>
            <input type="number" name="default_price" id="edit_price" class="form-control" min="0" step="0.01">
          </div>
          <div class="form-group">
            <label class="form-label">دورة الفاتورة</label>
            <select name="billing_cycle" id="edit_billing" class="form-select">
              @foreach(\App\Models\Service::BILLING_CYCLES as $k => $v)
              <option value="{{ $k }}">{{ $v }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="checkbox-group" style="cursor:pointer">
            <span>الخدمة نشطة</span>
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" id="edit_active" value="1" style="accent-color:var(--indigo)">
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editServiceModal').classList.remove('open')">إلغاء</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function openEditService(id, name, desc, price, cycle, icon, isActive) {
  document.getElementById('editServiceForm').action = '/manager/services/' + id;
  document.getElementById('edit_name').value        = name;
  document.getElementById('edit_description').value = desc;
  document.getElementById('edit_price').value       = price;
  document.getElementById('edit_billing').value     = cycle;
  document.getElementById('edit_icon').value        = icon;
  document.getElementById('edit_active').checked    = isActive;
  document.getElementById('editServiceModal').classList.add('open');
}
// Auto-open add modal if validation failed
@if($errors->any())
document.getElementById('addServiceModal').classList.add('open');
@endif
</script>
@endpush
@endsection
