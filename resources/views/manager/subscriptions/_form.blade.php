{{-- حقل مشترك يُستخدم في create و edit --}}
@php $isEdit = isset($subscription); @endphp

<div style="display:flex;flex-direction:column;gap:20px">

  {{-- العميل والخدمة --}}
  <div class="card">
    <div class="card-header"><h3 class="card-title">بيانات الاشتراك</h3></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:18px">

      @if(!$isEdit)
      <div class="form-group">
        <label class="form-label">العميل <span class="required">*</span></label>
        <select name="customer_id" class="form-select" required>
          <option value="">— اختر عميلاً —</option>
          @foreach($customers as $c)
          <option value="{{ $c->id }}"
            {{ (old('customer_id', $preCustomer?->id) == $c->id) ? 'selected' : '' }}>
            {{ $c->name }} @if($c->company)({{ $c->company }})@endif
          </option>
          @endforeach
        </select>
        @error('customer_id')<p class="form-error">{{ $message }}</p>@enderror
      </div>
      @endif

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">اسم الخدمة <span class="required">*</span></label>
          <input type="text" name="service_name" class="form-control"
            value="{{ old('service_name', $subscription->service_name ?? '') }}"
            placeholder="مثال: استضافة موقع أحمد" required autofocus>
          @error('service_name')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">نوع الخدمة</label>
          <select name="service_type" class="form-select">
            <option value="">— اختر النوع —</option>
            @foreach($serviceTypes as $k=>$v)
            <option value="{{ $k }}"
              {{ old('service_type', $subscription->service_type ?? '') === $k ? 'selected' : '' }}>
              {{ $v }}
            </option>
            @endforeach
          </select>
          @error('service_type')<p class="form-error">{{ $message }}</p>@enderror
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">الوصف</label>
        <textarea name="description" class="form-control" rows="2"
          placeholder="وصف تفصيلي للخدمة المقدمة…" data-max="2000">{{ old('description', $subscription->description ?? '') }}</textarea>
        @error('description')<p class="form-error">{{ $message }}</p>@enderror
      </div>

    </div>
  </div>

  {{-- التواريخ والمدة --}}
  <div class="card">
    <div class="card-header"><h3 class="card-title">المدة والتواريخ</h3></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:18px">

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">تاريخ البدء <span class="required">*</span></label>
          <input type="date" name="start_date" id="startDate" class="form-control"
            value="{{ old('start_date', isset($subscription) ? $subscription->start_date->format('Y-m-d') : date('Y-m-d')) }}"
            required onchange="calcEnd()">
          @error('start_date')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">المدة (أشهر)</label>
          <input type="number" name="duration_months" id="durationMonths" class="form-control"
            value="{{ old('duration_months', $subscription->duration_months ?? 12) }}"
            min="1" max="120" placeholder="12" onchange="calcEnd()">
          @error('duration_months')<p class="form-error">{{ $message }}</p>@enderror
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">تاريخ الانتهاء</label>
          <input type="date" name="end_date" id="endDate" class="form-control"
            value="{{ old('end_date', isset($subscription) ? $subscription->end_date?->format('Y-m-d') : '') }}">
          <p class="form-hint">يُحسب تلقائياً من تاريخ البدء + المدة</p>
          @error('end_date')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">تاريخ التجديد</label>
          <input type="date" name="renewal_date" class="form-control"
            value="{{ old('renewal_date', isset($subscription) ? $subscription->renewal_date?->format('Y-m-d') : '') }}">
          @error('renewal_date')<p class="form-error">{{ $message }}</p>@enderror
        </div>
      </div>

    </div>
  </div>

  {{-- السعر والحالة --}}
  <div class="card">
    <div class="card-header"><h3 class="card-title">الحالة والسعر</h3></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:18px">

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">السعر ($) <span class="required">*</span></label>
          <input type="number" name="price" class="form-control"
            value="{{ old('price', $subscription->price ?? '') }}"
            min="0" step="0.01" placeholder="0.00" required>
          @error('price')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">الحالة <span class="required">*</span></label>
          <select name="status" class="form-select" required>
            @foreach(\App\Models\CustomerSubscription::STATUSES as $k=>$v)
            <option value="{{ $k }}"
              {{ old('status', $subscription->status ?? 'active') === $k ? 'selected' : '' }}>
              {{ $v }}
            </option>
            @endforeach
          </select>
          @error('status')<p class="form-error">{{ $message }}</p>@enderror
        </div>
      </div>

      <div class="form-group">
        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;
                      flex-direction:row-reverse;justify-content:flex-end">
          <span style="font-size:13.5px;color:var(--text-secondary)">تجديد تلقائي عند الانتهاء</span>
          <input type="hidden" name="auto_renew" value="0">
          <input type="checkbox" name="auto_renew" value="1"
            {{ old('auto_renew', $subscription->auto_renew ?? false) ? 'checked' : '' }}
            style="accent-color:var(--indigo);width:16px;height:16px">
        </label>
      </div>

      <div class="form-group">
        <label class="form-label">ملاحظات</label>
        <textarea name="notes" class="form-control" rows="3"
          placeholder="أي تفاصيل إضافية عن الاشتراك…" data-max="2000">{{ old('notes', $subscription->notes ?? '') }}</textarea>
        @error('notes')<p class="form-error">{{ $message }}</p>@enderror
      </div>

    </div>
  </div>

</div>

@push('scripts')
<script>
function calcEnd() {
  const start    = document.getElementById('startDate').value;
  const months   = parseInt(document.getElementById('durationMonths').value) || 0;
  const endField = document.getElementById('endDate');
  if (start && months) {
    const d = new Date(start);
    d.setMonth(d.getMonth() + months);
    endField.value = d.toISOString().split('T')[0];
  }
}
// Calc on load for create
document.addEventListener('DOMContentLoaded', () => {
  @if(!$isEdit) calcEnd(); @endif
});
</script>
@endpush
