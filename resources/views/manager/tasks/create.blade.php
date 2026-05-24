@extends('layouts.app')
@section('title','إنشاء مهمة')
@section('page-title','إنشاء مهمة جديدة')
@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.tasks.index') }}">المهام</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">مهمة جديدة</span>
</div>
<div style="max-width:860px">
<form method="POST" action="{{ route('manager.tasks.store') }}" enctype="multipart/form-data">
  @csrf
  <div style="display:flex;flex-direction:column;gap:20px">
    <div class="card">
      <div class="card-header"><h3 class="card-title">تفاصيل المهمة</h3></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:18px">
        <div class="form-group">
          <label class="form-label">عنوان المهمة <span class="required">*</span></label>
          <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="أدخل عنوان المهمة…" required>
          @error('title')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-control" rows="4" placeholder="وصف تفصيلي للمهمة…" data-max="2000">{{ old('description') }}</textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الأولوية <span class="required">*</span></label>
            <select name="priority" class="form-select" required>
              @foreach(\App\Models\Task::PRIORITIES_AR as $k=>$v)
              <option value="{{ $k }}" {{ old('priority','medium')==$k?'selected':'' }}>{{ $v }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">الحالة <span class="required">*</span></label>
            <select name="status" class="form-select" required>
              @foreach(\App\Models\Task::STATUSES_AR as $k=>$v)
              <option value="{{ $k }}" {{ old('status','new')==$k?'selected':'' }}>{{ $v }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">تاريخ البدء</label>
            <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ الاستحقاق</label>
            <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">ربط بعميل</label>
          <select name="customer_id" class="form-select">
            <option value="">— بدون عميل —</option>
            @foreach($customers as $c)
            <option value="{{ $c->id }}" {{ old('customer_id')==$c->id?'selected':'' }}>{{ $c->name }}@if($c->company) ({{ $c->company }})@endif</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">تعيين موظفين <span class="required">*</span></h3></div>
      <div class="card-body">
        @if($employees->count())
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:10px">
          @foreach($employees as $emp)
          <label style="display:flex;align-items:center;gap:10px;padding:10px 14px;border:1px solid var(--border);border-radius:var(--radius-md);cursor:pointer;flex-direction:row-reverse">
            <input type="checkbox" name="assignees[]" value="{{ $emp->id }}" {{ in_array($emp->id,old('assignees',[]))?'checked':'' }} style="accent-color:var(--indigo);width:16px;height:16px">
            <img src="{{ $emp->avatar_url }}" class="user-avatar" style="width:30px;height:30px">
            <div style="flex:1;text-align:right">
              <div style="font-size:13px;font-weight:600;color:var(--text-primary)">{{ $emp->name }}</div>
              <div style="font-size:11px;color:var(--text-muted)">{{ $emp->department }}</div>
            </div>
          </label>
          @endforeach
        </div>
        @error('assignees')<p class="form-error mt-2">{{ $message }}</p>@enderror
        @else
        <p class="text-muted text-sm">لا يوجد موظفون. <a href="{{ route('manager.employees.create') }}" style="color:var(--indigo-light)">أضف موظفاً أولاً.</a></p>
        @endif
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">المرفقات</h3></div>
      <div class="card-body">
        <div style="border:2px dashed var(--border);border-radius:var(--radius-md);padding:24px;text-align:center;cursor:pointer">
          <input type="file" name="attachments[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.zip" style="display:none" id="fileInput" onchange="document.querySelector('.file-label').textContent=this.files.length>1?this.files.length+' ملفات محددة':this.files[0]?.name||'اختر ملفات'">
          <label for="fileInput" style="cursor:pointer">
            <div style="font-size:28px;margin-bottom:8px">📎</div>
            <div class="file-label" style="font-size:13.5px;color:var(--text-secondary)">انقر لاختيار الملفات أو اسحبها هنا</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:4px">PDF, DOC, XLS, PNG, JPG (حتى 20MB لكل ملف)</div>
          </label>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary btn-lg">إنشاء المهمة</button>
      <a href="{{ route('manager.tasks.index') }}" class="btn btn-secondary btn-lg">إلغاء</a>
    </div>
  </div>
</form>
</div>
@endsection
