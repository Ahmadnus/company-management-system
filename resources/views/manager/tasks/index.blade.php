@extends('layouts.app')
@section('title','المهام')
@section('page-title','إدارة المهام')
@section('content')
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading">المهام</h1>
    <p class="page-subheading">إنشاء وتوزيع ومتابعة مهام الفريق</p>
  </div>
  <a href="{{ route('manager.tasks.create') }}" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
    مهمة جديدة
  </a>
</div>

<form method="GET" action="{{ route('manager.tasks.index') }}">
<div class="filters-bar">
  <input type="text" name="search" class="form-control" placeholder="ابحث عن مهمة…" value="{{ request('search') }}" style="min-width:200px">
  <div class="filter-sep"></div>
  <select name="status" class="form-select">
    <option value="">كل الحالات</option>
    @foreach(\App\Models\Task::STATUSES_AR as $k=>$v)
    <option value="{{ $k }}" {{ request('status')==$k?'selected':'' }}>{{ $v }}</option>
    @endforeach
  </select>
  <select name="priority" class="form-select">
    <option value="">كل الأولويات</option>
    @foreach(\App\Models\Task::PRIORITIES_AR as $k=>$v)
    <option value="{{ $k }}" {{ request('priority')==$k?'selected':'' }}>{{ $v }}</option>
    @endforeach
  </select>
  <select name="assignee" class="form-select">
    <option value="">كل الموظفين</option>
    @foreach($employees as $emp)
    <option value="{{ $emp->id }}" {{ request('assignee')==$emp->id?'selected':'' }}>{{ $emp->name }}</option>
    @endforeach
  </select>
  <select name="sort" class="form-select">
    <option value="">ترتيب: الأحدث</option>
    <option value="priority" {{ request('sort')=='priority'?'selected':'' }}>ترتيب: الأولوية</option>
    <option value="due_date" {{ request('sort')=='due_date'?'selected':'' }}>ترتيب: الاستحقاق</option>
    <option value="title" {{ request('sort')=='title'?'selected':'' }}>ترتيب: الاسم</option>
  </select>
  <button type="submit" class="btn btn-secondary">تصفية</button>
  @if(request()->hasAny(['search','status','priority','assignee','sort']))
  <a href="{{ route('manager.tasks.index') }}" class="btn btn-ghost">مسح</a>
  @endif
</div>
</form>

<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>المهمة</th><th>الأولوية</th><th>الحالة</th><th>المعينون</th><th>العميل</th><th>تاريخ الاستحقاق</th><th>التقدم</th><th>الإجراءات</th></tr></thead>
      <tbody>
        @forelse($tasks as $task)
        <tr>
          <td>
            <div class="td-primary">{{ $task->title }}</div>
            @if($task->description)<div class="text-xs text-muted mt-1">{{ Str::limit($task->description,60) }}</div>@endif
          </td>
          <td><span class="badge {{ $task->priority_color }}"><span class="priority-dot {{ $task->priority }}"></span>{{ $task->priority_label }}</span></td>
          <td><span class="badge {{ $task->status_color }}">{{ $task->status_label }}</span></td>
          <td>
            <div class="assignees-stack">
              @foreach($task->assignees->take(3) as $a)
              <img src="{{ $a->avatar_url }}" class="user-avatar" style="width:26px;height:26px;margin-left:-8px;border:2px solid var(--bg-card)" title="{{ $a->name }}">
              @endforeach
              @if($task->assignees->count()>3)<span style="font-size:11px;color:var(--text-muted);margin-right:14px">+{{ $task->assignees->count()-3 }}</span>@endif
            </div>
          </td>
          <td>
            @if($task->customer)<a href="{{ route('manager.customers.show',$task->customer) }}" style="font-size:13px;color:var(--indigo-light)">{{ $task->customer->name }}</a>
            @else<span class="text-muted">—</span>@endif
          </td>
          <td>
            @if($task->due_date)<span style="font-size:13px;color:{{ $task->is_overdue?'var(--red)':'var(--text-secondary)' }}">{{ $task->is_overdue?'⚠ ':'' }}{{ $task->due_date->format('d/m/Y') }}</span>
            @else<span class="text-muted">—</span>@endif
          </td>
          <td style="min-width:100px">
            <div style="display:flex;align-items:center;gap:8px">
              <div class="progress-bar-wrap" style="flex:1"><div class="progress-bar-fill" style="width:{{ $task->progress }}%"></div></div>
              <span class="text-xs text-muted">{{ $task->progress }}%</span>
            </div>
          </td>
          <td>
            <div style="display:flex;align-items:center;gap:6px">
              <a href="{{ route('manager.tasks.show',$task) }}" class="btn btn-ghost btn-sm" title="عرض">👁</a>
              <a href="{{ route('manager.tasks.edit',$task) }}" class="btn btn-ghost btn-sm" title="تعديل">✏️</a>
              <form method="POST" action="{{ route('manager.tasks.destroy',$task) }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red)" data-confirm="حذف مهمة '{{ $task->title }}'؟ لا يمكن التراجع.">🗑</button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="8"><div class="empty-state">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/></svg>
          <h3>لا توجد مهام</h3>
          <p><a href="{{ route('manager.tasks.create') }}" style="color:var(--indigo-light)">أنشئ مهمة جديدة</a></p>
        </div></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($tasks->hasPages())
  <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
    <span class="text-sm text-muted">عرض {{ $tasks->firstItem() }}–{{ $tasks->lastItem() }} من {{ $tasks->total() }}</span>
    <div class="pagination">
      @if($tasks->onFirstPage())<span class="page-link disabled">›</span>@else<a class="page-link" href="{{ $tasks->previousPageUrl() }}">›</a>@endif
      @foreach($tasks->getUrlRange(max(1,$tasks->currentPage()-2),min($tasks->lastPage(),$tasks->currentPage()+2)) as $page=>$url)
      <a class="page-link {{ $page==$tasks->currentPage()?'active':'' }}" href="{{ $url }}">{{ $page }}</a>
      @endforeach
      @if($tasks->hasMorePages())<a class="page-link" href="{{ $tasks->nextPageUrl() }}">‹</a>@else<span class="page-link disabled">‹</span>@endif
    </div>
  </div>
  @endif
</div>
@endsection
