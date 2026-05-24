@extends('layouts.app')
@section('title', 'تعديل بيانات الموظف')
@section('page-title', 'تعديل الموظف')

@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.employees.index') }}">الموظفون</a>
  <span class="breadcrumb-sep">›</span>
  <a href="{{ route('manager.employees.show', $employee) }}">{{ $employee->name }}</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">تعديل</span>
</div>

<div style="max-width:760px">
<form method="POST" action="{{ route('manager.employees.update', $employee) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div style="display:flex;flex-direction:column;gap:20px">

    {{-- الصورة الشخصية --}}
    <div class="card">
      <div class="card-header"><h3 class="card-title">الصورة الشخصية</h3></div>
      <div class="card-body">
        <div style="display:flex;align-items:center;gap:20px;flex-direction:row-reverse">
          <div style="width:72px;height:72px;border-radius:50%;border:3px solid var(--border);overflow:hidden;flex-shrink:0">
            <img src="{{ $employee->avatar_url }}" style="width:100%;height:100%;object-fit:cover" id="avatarImg">
          </div>
          <div style="text-align:right">
            <label for="avatarInput" class="btn btn-secondary" style="cursor:pointer;margin-bottom:6px">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M9.25 13.25a.75.75 0 0 0 1.5 0V4.636l2.955 3.129a.75.75 0 0 0 1.09-1.03l-4.25-4.5a.75.75 0 0 0-1.09 0l-4.25 4.5a.75.75 0 1 0 1.09 1.03L9.25 4.636v8.614Z"/></svg>
              تغيير الصورة
            </label>
            <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none"
              onchange="const f=this.files[0];if(f){const r=new FileReader();r.onload=e=>{document.getElementById('avatarImg').src=e.target.result;};r.readAsDataURL(f);}">
            <p class="text-xs text-muted">JPG أو PNG بحجم أقصى 2MB</p>
            @error('avatar')<p class="form-error">{{ $message }}</p>@enderror
          </div>
        </div>
      </div>
    </div>

    {{-- معلومات الحساب --}}
    <div class="card">
      <div class="card-header"><h3 class="card-title">معلومات الحساب</h3></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:18px">

        <div class="form-group">
          <label class="form-label">الاسم الكامل <span class="required">*</span></label>
          <input type="text" name="name" class="form-control"
            value="{{ old('name', $employee->name) }}" required>
          @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">البريد الإلكتروني <span class="required">*</span></label>
          <input type="email" name="email" class="form-control"
            value="{{ old('email', $employee->email) }}" required>
          @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">كلمة مرور جديدة <span style="color:var(--text-muted)">(اتركها فارغة للإبقاء على الحالية)</span></label>
            <input type="password" name="password" class="form-control" placeholder="كلمة مرور جديدة…">
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="أعد إدخال كلمة المرور…">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" style="display:flex;align-items:center;gap:10px;cursor:pointer;flex-direction:row-reverse;justify-content:flex-end">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1"
              {{ $employee->is_active ? 'checked' : '' }}
              style="width:16px;height:16px;accent-color:var(--indigo)">
            <span>الحساب نشط</span>
            <span class="badge {{ $employee->is_active ? 'green' : 'gray' }}">
              {{ $employee->is_active ? 'نشط' : 'غير نشط' }}
            </span>
          </label>
        </div>

      </div>
    </div>

    {{-- بيانات العمل --}}
    <div class="card">
      <div class="card-header"><h3 class="card-title">بيانات العمل</h3></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:18px">

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">القسم</label>
            <input type="text" name="department" class="form-control"
              value="{{ old('department', $employee->department) }}" placeholder="مثال: الهندسة">
            @error('department')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">المسمى الوظيفي</label>
            <input type="text" name="position" class="form-control"
              value="{{ old('position', $employee->position) }}" placeholder="مثال: مطور أول">
            @error('position')<p class="form-error">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">رقم الهاتف</label>
          <input type="text" name="phone" class="form-control"
            value="{{ old('phone', $employee->phone) }}" placeholder="+966 5X XXX XXXX">
          @error('phone')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">نبذة / ملاحظات</label>
          <textarea name="bio" class="form-control" rows="3" data-max="1000">{{ old('bio', $employee->bio) }}</textarea>
          @error('bio')<p class="form-error">{{ $message }}</p>@enderror
        </div>

      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary btn-lg">حفظ التغييرات</button>
      <a href="{{ route('manager.employees.show', $employee) }}" class="btn btn-secondary btn-lg">إلغاء</a>
    </div>

  </div>
</form>
</div>
@endsection
