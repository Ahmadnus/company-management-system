@extends('layouts.app')
@section('title', 'إضافة موظف')
@section('page-title', 'إضافة موظف')

@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.employees.index') }}">الموظفون</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">موظف جديد</span>
</div>

<div style="max-width:760px">
<form method="POST" action="{{ route('manager.employees.store') }}" enctype="multipart/form-data">
  @csrf
  <div style="display:flex;flex-direction:column;gap:20px">

    {{-- الصورة الشخصية --}}
    <div class="card">
      <div class="card-header"><h3 class="card-title">الصورة الشخصية</h3></div>
      <div class="card-body">
        <div style="display:flex;align-items:center;gap:20px;flex-direction:row-reverse">
          <div id="avatarPreview" style="width:72px;height:72px;border-radius:50%;background:var(--indigo-dim);border:3px solid var(--border);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:36px;height:36px;color:var(--indigo-light)"><path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z" clip-rule="evenodd"/></svg>
          </div>
          <div style="text-align:right">
            <label for="avatarInput" class="btn btn-secondary" style="cursor:pointer;margin-bottom:6px">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M9.25 13.25a.75.75 0 0 0 1.5 0V4.636l2.955 3.129a.75.75 0 0 0 1.09-1.03l-4.25-4.5a.75.75 0 0 0-1.09 0l-4.25 4.5a.75.75 0 1 0 1.09 1.03L9.25 4.636v8.614Z"/></svg>
              رفع صورة
            </label>
            <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none"
              onchange="const f=this.files[0];if(f){const r=new FileReader();r.onload=e=>{const p=document.getElementById('avatarPreview');p.innerHTML='<img src='+e.target.result+' style=width:100%;height:100%;object-fit:cover>';};r.readAsDataURL(f);}">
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
          <input type="text" name="name" class="form-control" value="{{ old('name') }}"
            placeholder="مثال: أحمد محمد" required autofocus>
          @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">البريد الإلكتروني <span class="required">*</span></label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}"
            placeholder="ahmed@company.com" required>
          @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">كلمة المرور <span class="required">*</span></label>
            <input type="password" name="password" class="form-control" placeholder="8 أحرف على الأقل" required>
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">تأكيد كلمة المرور <span class="required">*</span></label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="أعد إدخال كلمة المرور" required>
          </div>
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
            <input type="text" name="department" class="form-control" value="{{ old('department') }}"
              placeholder="مثال: الهندسة">
            @error('department')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">المسمى الوظيفي</label>
            <input type="text" name="position" class="form-control" value="{{ old('position') }}"
              placeholder="مثال: مطور أول">
            @error('position')<p class="form-error">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">رقم الهاتف</label>
          <input type="text" name="phone" class="form-control" value="{{ old('phone') }}"
            placeholder="+966 5X XXX XXXX">
          @error('phone')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">نبذة / ملاحظات</label>
          <textarea name="bio" class="form-control" rows="3"
            placeholder="نبذة قصيرة عن الموظف…" data-max="1000">{{ old('bio') }}</textarea>
          @error('bio')<p class="form-error">{{ $message }}</p>@enderror
        </div>

      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary btn-lg">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
        إنشاء الحساب
      </button>
      <a href="{{ route('manager.employees.index') }}" class="btn btn-secondary btn-lg">إلغاء</a>
    </div>

  </div>
</form>
</div>
@endsection
