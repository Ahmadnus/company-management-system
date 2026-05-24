@extends('layouts.app')
@section('title',$task->title)
@section('page-title','تفاصيل المهمة')
@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.tasks.index') }}">المهام</a><span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">{{ Str::limit($task->title,40) }}</span>
</div>
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading" style="font-size:20px">{{ $task->title }}</h1>
    <div style="display:flex;gap:8px;margin-top:6px;flex-wrap:wrap">
      <span class="badge {{ $task->status_color }}">{{ $task->status_label }}</span>
      <span class="badge {{ $task->priority_color }}"><span class="priority-dot {{ $task->priority }}"></span>{{ $task->priority_label }}</span>
      @if($task->is_overdue)<span class="badge red">⚠ متأخرة</span>@endif
      @if($task->manager_approved===true)<span class="badge green">✓ معتمدة</span>@endif
      @if($task->manager_approved===false)<span class="badge red">✗ مرفوضة</span>@endif
    </div>
  </div>
  <div class="page-header-right">
    <a href="{{ route('manager.tasks.edit',$task) }}" class="btn btn-secondary">تعديل</a>
    <form method="POST" action="{{ route('manager.tasks.destroy',$task) }}" style="display:inline">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-danger" data-confirm="حذف هذه المهمة نهائياً؟">حذف</button>
    </form>
  </div>
</div>

<div class="detail-grid">
<div style="display:flex;flex-direction:column;gap:20px">

  @if($task->description)
  <div class="card">
    <div class="card-header"><h3 class="card-title">الوصف</h3></div>
    <div class="card-body"><p style="color:var(--text-secondary);line-height:1.8;white-space:pre-wrap">{{ $task->description }}</p></div>
  </div>
  @endif

  <div class="card">
    <div class="card-header"><h3 class="card-title">نسبة التقدم</h3><span style="font-size:20px;font-weight:900;color:var(--indigo-light)">{{ $task->progress }}%</span></div>
    <div class="card-body">
      <div class="progress-bar-wrap" style="height:10px">
        <div class="progress-bar-fill {{ $task->progress>=100?'green':($task->progress>=60?'':'amber') }}" style="width:{{ $task->progress }}%"></div>
      </div>
    </div>
  </div>

  @if($task->status==='under_review' && $task->manager_approved===null)
  <div class="card" style="border-color:rgba(168,85,247,.3)">
    <div class="card-header" style="background:var(--purple-dim)"><h3 class="card-title" style="color:var(--purple)">⏳ في انتظار مراجعتك</h3></div>
    <div class="card-body">
      <p style="color:var(--text-secondary);margin-bottom:16px">تم تقديم هذه المهمة للمراجعة. يرجى اعتمادها أو إعادتها للمراجعة.</p>
      <form method="POST" action="{{ route('manager.tasks.approve',$task) }}">
        @csrf
        <div class="form-group" style="margin-bottom:14px">
          <label class="form-label">ملاحظاتك (اختياري)</label>
          <textarea name="feedback" class="form-control" rows="3" placeholder="أضف ملاحظات للموظف…"></textarea>
        </div>
        <div style="display:flex;gap:10px">
          <button type="submit" name="approved" value="1" class="btn btn-success">✓ اعتماد المهمة</button>
          <button type="submit" name="approved" value="0" class="btn btn-danger">✗ إعادة للمراجعة</button>
        </div>
      </form>
    </div>
  </div>
  @endif

  @if($task->manager_feedback)
  <div class="card">
    <div class="card-header"><h3 class="card-title">ملاحظات المدير</h3></div>
    <div class="card-body"><p style="color:var(--text-secondary);font-style:italic">"{{ $task->manager_feedback }}"</p></div>
  </div>
  @endif

  @if($task->attachments->count())
  <div class="card">
    <div class="card-header"><h3 class="card-title">المرفقات ({{ $task->attachments->count() }})</h3></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:8px">
      @foreach($task->attachments as $att)
      <div style="display:flex;align-items:center;gap:12px;padding:10px 14px;background:var(--bg-elevated);border-radius:var(--radius-md)">
        <span style="flex:1;font-size:13px;color:var(--text-secondary)">📎 {{ $att->original_name }}</span>
        <span style="font-size:12px;color:var(--text-muted)">{{ $att->size_formatted }}</span>
        <span style="font-size:11px;color:var(--text-muted)">{{ $att->uploadedBy->name }}</span>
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
        <div class="comment-item">
          <img src="{{ $comment->user->avatar_url }}" class="user-avatar" style="width:32px;height:32px;flex-shrink:0">
          <div class="comment-bubble {{ $comment->is_internal?'internal':'' }}" style="flex:1">
            <div class="comment-meta">
              <span class="comment-author">{{ $comment->user->name }}</span>
              @if($comment->is_internal)<span class="badge purple" style="font-size:9px">ملاحظة داخلية</span>@endif
              <span class="comment-time">{{ $comment->created_at->diffForHumans() }}</span>
              @if(auth()->id()===$comment->user_id || auth()->user()->isManager())
              <form method="POST" action="{{ route('comments.destroy',[$task,$comment]) }}" style="margin-right:auto">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-ghost btn-sm" style="padding:2px 6px;color:var(--text-muted)" data-confirm="حذف التعليق؟">✕</button>
              </form>
              @endif
            </div>
            <div class="comment-body">{{ $comment->body }}</div>
          </div>
        </div>
        @endforeach
      </div>
      @endif
      <form method="POST" action="{{ route('comments.store',$task) }}">
        @csrf
        <div class="form-group" style="margin-bottom:10px">
          <textarea name="body" class="form-control" rows="3" placeholder="اكتب تعليقاً…" required data-max="2000"></textarea>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between">
          <label class="checkbox-group">
            <span style="font-size:12.5px;color:var(--text-muted)">ملاحظة داخلية (للمديرين فقط)</span>
            <input type="checkbox" name="is_internal" value="1">
          </label>
          <button type="submit" class="btn btn-primary btn-sm">إضافة تعليق</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">سجل تغيير الحالة</h3></div>
    <div class="card-body">
      <div class="timeline">
        @php $arStatuses=['new'=>'جديدة','in_progress'=>'قيد التنفيذ','under_review'=>'قيد المراجعة','completed'=>'مكتملة','late'=>'متأخرة','cancelled'=>'ملغاة']; $colors=['new'=>'blue','in_progress'=>'amber','under_review'=>'purple','completed'=>'green','late'=>'red','cancelled'=>'gray']; @endphp
        @forelse($task->statusHistory as $entry)
        @php $c=$colors[$entry->new_status]??'gray'; @endphp
        <div class="timeline-item">
          <div class="timeline-dot">{{ $entry->new_status==='completed'?'✓':($entry->new_status==='late'?'⚠':'●') }}</div>
          <div class="timeline-line"></div>
          <div class="timeline-content">
            <div class="timeline-title">
              @if($entry->old_status)<span class="badge {{ $colors[$entry->old_status]??'gray' }}" style="font-size:10px">{{ $arStatuses[$entry->old_status]??$entry->old_status }}</span> ← @endif
              <span class="badge {{ $c }}" style="font-size:10px">{{ $arStatuses[$entry->new_status]??$entry->new_status }}</span>
            </div>
            <div class="timeline-sub">{{ $entry->changedBy->name }} · {{ $entry->created_at->format('d/m/Y g:i A') }}</div>
            @if($entry->note)<div style="font-size:12px;color:var(--text-muted);margin-top:4px">{{ $entry->note }}</div>@endif
          </div>
        </div>
        @empty
        <p class="text-muted text-sm">لا توجد تغييرات مسجلة.</p>
        @endforelse
      </div>
    </div>
  </div>
</div>

<div style="display:flex;flex-direction:column;gap:18px">
  <div class="card">
    <div class="card-header"><h3 class="card-title">معلومات المهمة</h3></div>
    <div class="card-body">
      <div class="detail-meta-list">
        <div class="detail-meta-item"><span class="detail-meta-label">أنشأها</span><div style="display:flex;align-items:center;gap:8px"><img src="{{ $task->creator->avatar_url }}" class="user-avatar" style="width:22px;height:22px"><span class="detail-meta-value">{{ $task->creator->name }}</span></div></div>
        <div class="detail-meta-item"><span class="detail-meta-label">تاريخ البدء</span><span class="detail-meta-value">{{ $task->start_date?->format('d/m/Y')??'—' }}</span></div>
        <div class="detail-meta-item"><span class="detail-meta-label">تاريخ الاستحقاق</span><span class="detail-meta-value" style="color:{{ $task->is_overdue?'var(--red)':'' }}">{{ $task->due_date?->format('d/m/Y')??'—' }}</span></div>
        @if($task->customer)<div class="detail-meta-item"><span class="detail-meta-label">العميل</span><a href="{{ route('manager.customers.show',$task->customer) }}" style="color:var(--indigo-light);font-size:13.5px">{{ $task->customer->name }}</a></div>@endif
        <div class="detail-meta-item"><span class="detail-meta-label">تاريخ الإنشاء</span><span class="detail-meta-value">{{ $task->created_at->format('d/m/Y') }}</span></div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">المعينون ({{ $task->assignees->count() }})</h3></div>
    <div class="card-body" style="padding:0">
      @foreach($task->assignees as $emp)
      <a href="{{ route('manager.employees.show',$emp) }}" style="display:flex;align-items:center;gap:12px;padding:11px 18px;border-bottom:1px solid var(--border-light);text-decoration:none;flex-direction:row-reverse" onmouseover="this.style.background='var(--bg-hover)'" onmouseout="this.style.background=''">
        <img src="{{ $emp->avatar_url }}" class="user-avatar" style="width:34px;height:34px">
        <div style="text-align:right">
          <div style="font-size:13px;font-weight:600;color:var(--text-primary)">{{ $emp->name }}</div>
          <div style="font-size:11px;color:var(--text-muted)">{{ $emp->position??$emp->department }}</div>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</div>
</div>
@endsection
