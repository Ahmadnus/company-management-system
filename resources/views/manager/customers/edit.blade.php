@extends('layouts.app')
@section('title','تعديل العميل')
@section('page-title','تعديل العميل')
@section('content')
<div class="breadcrumb"><a href="{{ route('manager.customers.index') }}">العملاء</a><span class="breadcrumb-sep">›</span><a href="{{ route('manager.customers.show',$customer) }}">{{ $customer->name }}</a><span class="breadcrumb-sep">›</span><span class="breadcrumb-current">تعديل</span></div>
<div style="max-width:820px">
<form method="POST" action="{{ route('manager.customers.update',$customer) }}">
  @csrf @method('PUT')
  <div style="display:flex;flex-direction:column;gap:20px">
    <div class="card">
      <div class="card-header"><h3 class="card-title">معلومات العميل</h3></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:18px">
        <div class="form-row">
          <div class="form-group"><label class="form-label">الاسم الكامل <span class="required">*</span></label><input type="text" name="name" class="form-control" value="{{ old('name',$customer->name) }}" required>@error('name')<p class="form-error">{{ $message }}</p>@enderror</div>
          <div class="form-group"><label class="form-label">الشركة</label><input type="text" name="company" class="form-control" value="{{ old('company',$customer->company) }}"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">البريد الإلكتروني</label><input type="email" name="email" class="form-control" value="{{ old('email',$customer->email) }}">@error('email')<p class="form-error">{{ $message }}</p>@enderror</div>
          <div class="form-group"><label class="form-label">رقم الهاتف</label><input type="text" name="phone" class="form-control" value="{{ old('phone',$customer->phone) }}"></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">القطاع</label><input type="text" name="industry" class="form-control" value="{{ old('industry',$customer->industry) }}"></div>
          <div class="form-group"><label class="form-label">المصدر</label><input type="text" name="source" class="form-control" value="{{ old('source',$customer->source) }}"></div>
        </div>
        <div class="form-group"><label class="form-label">العنوان</label><input type="text" name="address" class="form-control" value="{{ old('address',$customer->address) }}"></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">المدينة</label><input type="text" name="city" class="form-control" value="{{ old('city',$customer->city) }}"></div>
          <div class="form-group"><label class="form-label">الدولة</label><input type="text" name="country" class="form-control" value="{{ old('country',$customer->country) }}"></div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الحالة <span class="required">*</span></label>
            <select name="status" class="form-select" required>
              <option value="active" {{ old('status',$customer->status)=='active'?'selected':'' }}>نشط</option>
              <option value="prospect" {{ old('status',$customer->status)=='prospect'?'selected':'' }}>محتمل</option>
              <option value="inactive" {{ old('status',$customer->status)=='inactive'?'selected':'' }}>غير نشط</option>
              <option value="churned" {{ old('status',$customer->status)=='churned'?'selected':'' }}>مغادر</option>
            </select>
          </div>
          <div class="form-group"><label class="form-label">القيمة التقديرية ($)</label><input type="number" name="value" class="form-control" value="{{ old('value',$customer->value) }}" min="0" step="0.01"></div>
        </div>
        <div class="form-group">
          <label class="form-label">تعيين لموظف</label>
          <select name="assigned_to" class="form-select">
            <option value="">— غير معين —</option>
            @foreach($employees as $emp)<option value="{{ $emp->id }}" {{ old('assigned_to',$customer->assigned_to)==$emp->id?'selected':'' }}>{{ $emp->name }} ({{ $emp->department }})</option>@endforeach
          </select>
        </div>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary btn-lg">حفظ التغييرات</button>
      <a href="{{ route('manager.customers.show',$customer) }}" class="btn btn-secondary btn-lg">إلغاء</a>
    </div>
  </div>
</form>
</div>
@endsection
