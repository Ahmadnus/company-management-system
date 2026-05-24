@extends('layouts.app')
@section('title','تعديل المهمة')
@section('page-title','تعديل المهمة')
@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.tasks.index') }}">المهام</a><span class="breadcrumb-sep">›</span>
  <a href="{{ route('manager.tasks.show',$task) }}">{{ Str::limit($task->title,30) }}</a><span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">تعديل</span>
</div>
<div style="max-width:860px">
<form method="POST" action="{{ route('manager.tasks.update',$task) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  <div style="display:flex;flex-direction:column;gap:20px">
    <div class="card">
      <div class="card-header"><h3 class="card-title">تفاصيل المهمة</h3></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:18px">
        <div class="form-group">
          <label class="form-label">عنوان المهمة <span class="required">*</span></label>
          <input type="text" name="title" class="form-control" value="{{ old('title',$task->title) }}" required>
          @error('title')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">الوصف</label>
          <textarea name="description" class="form-control" rows="4" data-max="2000">{{ old('description',$task->description) }}</textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">الأولوية <span class="required">*</span></label>
            <select name="priority" class="form-select" required>
              @foreach(\App\Models\Task::PRIORITIES_AR as $k=>$v)
              <option value="{{ $k }}" {{ old('priority',$task->priority)==$k?'selected':'' }}>{{ $v }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">الحالة <span class="required">*</span></label>
            <select name="status" class="form-select" required>
              @foreach(\App\Models\Task::STATUSES_AR as $k=>$v)
              <option value="{{ $k }}" {{ old('status',$task->status)==$k?'selected':'' }}>{{ $v }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">تاريخ البدء</label>
            <input type="date" name="start_date" class="form-control" value="{{ old('start_date',$task->start_date?->format('Y-m-d')) }}">
          </div>
          <div class="form-group">
            <label class="form-label">تاريخ الاستحقاق</label>
            <input type="date" name="due_date" class="form-control" value="{{ old('due_date',$task->due_date?->format('Y-m-d')) }}">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">نسبة التقدم (%)</label>
            <div style="display:flex;align-items:center;gap:12px">
              <input type="range" name="progress" min="0" max="100" value="{{ old('progress',$task->progress) }}"
                class="progress-range" data-display="progressDisplay" data-bar="progressBar"
                style="flex:1;accent-color:var(--indigo)">
              <span id="progressDisplay" style="font-size:13px;font-weight:700;color:var(--indigo-light);min-width:40px">{{ $task->progress }}%</span>
            </div>
            <div class="progress-bar-wrap" style="margin-top:8px"><div class="progress-bar-fill" id="progressBar" style="width:{{ $task->progress }}%"></div></div>
          </div>
          <div class="form-group">
            <label class="form-label">ربط بعميل</label>
            <select name="customer_id" class="form-select">
              <option value="">— بدون عميل —</option>
              @foreach($customers as $c)
              <option value="{{ $c->id }}" {{ old('customer_id',$task->customer_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">الموظفون المعينون</h3></div>
      <div class="card-body">
        @php $currentAssignees=old('assignees',$task->assignees->pluck('id')->toArray()); @endphp
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:10px">
          @foreach($employees as $emp)
          @php $checked=in_array($emp->id,$currentAssignees); @endphp
          <label style="display:flex;align-items:center;gap:10px;padding:10px 14px;border:1px solid {{ $checked?'var(--indigo)':'var(--border)' }};border-radius:var(--radius-md);cursor:pointer;flex-direction:row-reverse">
            <input type="checkbox" name="assignees[]" value="{{ $emp->id }}" {{ $checked?'checked':'' }} style="accent-color:var(--indigo);width:16px;height:16px">
            <img src="{{ $emp->avatar_url }}" class="user-avatar" style="width:30px;height:30px">
            <div style="flex:1;text-align:right">
              <div style="font-size:13px;font-weight:600;color:var(--text-primary)">{{ $emp->name }}</div>
              <div style="font-size:11px;color:var(--text-muted)">{{ $emp->department }}</div>
            </div>
          </label>
          @endforeach
        </div>
      </div>
    </div>

    @if($task->attachments->count())
    <div class="card">
      <div class="card-header"><h3 class="card-title">المرفقات الحالية</h3></div>
      <div class="card-body" style="display:flex;flex-direction:column;gap:8px">
        @foreach($task->attachments as $att)
        <div style="display:flex;align-items:center;gap:12px;padding:10px 14px;background:var(--bg-elevated);border-radius:var(--radius-md)">
          <span style="flex:1;font-size:13px;color:var(--text-secondary)">📎 {{ $att->original_name }}</span>
          <span style="font-size:12px;color:var(--text-muted)">{{ $att->size_formatted }}</span>
          <a href="{{ $att->url }}" download class="btn btn-ghost btn-sm">تحميل</a>
        </div>
        @endforeach
      </div>
    </div>
    @endif

    <div class="form-actions">
      <button type="submit" class="btn btn-primary btn-lg">حفظ التغييرات</button>
      <a href="{{ route('manager.tasks.show',$task) }}" class="btn btn-secondary btn-lg">إلغاء</a>
    </div>
  </div>
</form>
</div>
@endsection
