@extends('layouts.app')
@section('title',$task->title)
@section('page-title','تفاصيل المهمة')
@section('content')
<div class="breadcrumb">
  <a href="{{ route('employee.tasks.index') }}">مهامي</a><span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">{{ Str::limit($task->title,40) }}</span>
</div>
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading" style="font-size:20px">{{ $task->title }}</h1>
    <div style="display:flex;gap:8px;margin-top:6px;flex-wrap:wrap">
      <span class="badge {{ $task->status_color }}">{{ $task->status_label }}</span>
      <span class="badge {{ $task->priority_color }}"><span class="priority-dot {{ $task->priority }}"></span>{{ $task->priority_label }}</span>
      @if($task->is_overdue)<span class="badge red">⚠ متأخرة</span>@endif
      @if($task->manager_approved===true)<span class="badge green">✓ معتمدة من المدير</span>@endif
      @if($task->manager_approved===false)<span class="badge red">أُعيدت للمراجعة</span>@endif
    </div>
  </div>
</div>
<div class="detail-grid">
<div style="display:flex;flex-direction:column;gap:20px">
  @if($task->manager_feedback)
  <div class="alert {{ $task->manager_approved?'success':'warning' }}">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7-4a1 1 1 1 1-2 0 1 1 0 0 1 2 0ZM9 9a.75.75 0 0 0 0 1.5h.253a.25.25 0 0 1 .244.304l-.459 2.066A1.75 1.75 0 0 0 10.747 15H11a.75.75 0 0 0 0-1.5h-.253a.25.25 0 0 1-.244-.304l.459-2.066A1.75 1.75 0 0 0 9.253 9H9Z" clip-rule="evenodd"/></svg>
    <div><strong>ملاحظات المدير:</strong> {{ $task->manager_feedback }}</div>
  </div>
  @endif

  @if($task->description)
  <div class="card">
    <div class="card-header"><h3 class="card-title">الوصف</h3></div>
    <div class="card-body"><p style="color:var(--text-secondary);line-height:1.8;white-space:pre-wrap">{{ $task->description }}</p></div>
  </div>
  @endif

  <div class="card">
    <div class="card-header"><h3 class="card-title">تحديث الحالة</h3></div>
    <div class="card-body">
      <form method="POST" action="{{ route('employee.tasks.status',$task) }}">
        @csrf
        <div class="form-row" style="margin-bottom:14px">
          <div class="form-group">
            <label class="form-label">الحالة الجديدة</label>
            <select name="status" class="form-select" required>
              @foreach(\App\Models\Task::STATUSES_AR as $k=>$v)
              @if($k!=='cancelled')<option value="{{ $k }}" {{ $task->status===$k?'selected':'' }}>{{ $v }}</option>@endif
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:14px">
          <label class="form-label">ملاحظة (اختياري)</label>
          <textarea name="note" class="form-control" rows="2" placeholder="وصف قصير للتغيير…"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">تحديث الحالة</button>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">نسبة الإنجاز</h3><span style="font-size:20px;font-weight:900;color:var(--indigo-light)" id="progressVal">{{ $task->progress }}%</span></div>
    <div class="card-body">
      <div class="progress-bar-wrap" style="height:10px;margin-bottom:16px">
        <div class="progress-bar-fill" id="mainProgressBar" style="width:{{ $task->progress }}%"></div>
      </div>
      <form method="POST" action="{{ route('employee.tasks.progress',$task) }}" data-progress-form>
        @csrf
        <div style="display:flex;align-items:center;gap:12px">
          <input type="range" name="progress" min="0" max="100" value="{{ $task->progress }}"
            class="progress-range" data-display="progressVal" data-bar="mainProgressBar"
            style="flex:1;accent-color:var(--indigo)">
          <button type="submit" class="btn btn-secondary btn-sm">حفظ</button>
        </div>
      </form>
    </div>
  </div>

  @if($task->attachments->count())
  <div class="card">
    <div class="card-header"><h3 class="card-title">المرفقات</h3></div>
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

  <div class="card">
    <div class="card-header"><h3 class="card-title">التعليقات ({{ $task->comments->count() }})</h3></div>
    <div class="card-body">
      @if($task->comments->count())
      <div class="comment-list" style="margin-bottom:20px">
        @foreach($task->comments as $comment)
        @if(!$comment->is_internal)
        <div class="comment-item">
          <img src="{{ $comment->user->avatar_url }}" class="user-avatar" style="width:32px;height:32px;flex-shrink:0">
          <div class="comment-bubble" style="flex:1">
            <div class="comment-meta">
              <span class="comment-author">{{ $comment->user->name }}</span>
              <span class="comment-time">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <div class="comment-body">{{ $comment->body }}</div>
          </div>
        </div>
        @endif
        @endforeach
      </div>
      @endif
      <form method="POST" action="{{ route('comments.store',$task) }}">
        @csrf
        <div class="form-group" style="margin-bottom:10px">
          <textarea name="body" class="form-control" rows="3" placeholder="أضف تعليقاً…" required data-max="2000"></textarea>
        </div>
        <div style="display:flex;justify-content:flex-start">
          <button type="submit" class="btn btn-primary btn-sm">نشر التعليق</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div style="display:flex;flex-direction:column;gap:18px">
  <div class="card">
    <div class="card-header"><h3 class="card-title">معلومات المهمة</h3></div>
    <div class="card-body">
      <div class="detail-meta-list">
        <div class="detail-meta-item"><span class="detail-meta-label">عيّنها</span><span class="detail-meta-value">{{ $task->creator->name }}</span></div>
        <div class="detail-meta-item"><span class="detail-meta-label">تاريخ البدء</span><span class="detail-meta-value">{{ $task->start_date?->format('d/m/Y')??'—' }}</span></div>
        <div class="detail-meta-item"><span class="detail-meta-label">الاستحقاق</span><span class="detail-meta-value" style="color:{{ $task->is_overdue?'var(--red)':'' }}">{{ $task->due_date?->format('d/m/Y')??'—' }}</span></div>
        @if($task->customer)<div class="detail-meta-item"><span class="detail-meta-label">العميل</span><span class="detail-meta-value">{{ $task->customer->name }}</span></div>@endif
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">سجل الحالة</h3></div>
    <div style="max-height:280px;overflow-y:auto">
      @php $arStatuses=['new'=>'جديدة','in_progress'=>'قيد التنفيذ','under_review'=>'قيد المراجعة','completed'=>'مكتملة','late'=>'متأخرة','cancelled'=>'ملغاة']; $colors=['new'=>'blue','in_progress'=>'amber','under_review'=>'purple','completed'=>'green','late'=>'red','cancelled'=>'gray']; @endphp
      @foreach($task->statusHistory->take(8) as $entry)
      <div style="padding:10px 16px;border-bottom:1px solid var(--border-light)">
        <span class="badge {{ $colors[$entry->new_status]??'gray' }}" style="font-size:10px">{{ $arStatuses[$entry->new_status]??$entry->new_status }}</span>
        <div style="font-size:11px;color:var(--text-muted);margin-top:4px">{{ $entry->created_at->format('d/m/Y g:i A') }}</div>
        @if($entry->note)<div style="font-size:12px;color:var(--text-muted);font-style:italic">{{ $entry->note }}</div>@endif
      </div>
      @endforeach
    </div>
  </div>
  <a href="{{ route('messages.show',$task->creator) }}" class="btn btn-secondary" style="justify-content:center">💬 مراسلة {{ $task->creator->name }}</a>
</div>
</div>
@endsection
