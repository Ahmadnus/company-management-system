@extends('layouts.app')
@section('title','مهامي')
@section('page-title','مهامي')
@section('content')
<div class="page-header">
  <div class="page-header-left"><h1 class="page-heading">مهامي</h1><p class="page-subheading">المهام المعينة لك</p></div>
</div>
<form method="GET">
<div class="filters-bar">
  <input type="text" name="search" class="form-control" placeholder="ابحث…" value="{{ request('search') }}" style="min-width:180px">
  <div class="filter-sep"></div>
  <select name="status" class="form-select">
    <option value="">كل الحالات</option>
    @foreach(\App\Models\Task::STATUSES_AR as $k=>$v)<option value="{{ $k }}" {{ request('status')==$k?'selected':'' }}>{{ $v }}</option>@endforeach
  </select>
  <select name="priority" class="form-select">
    <option value="">كل الأولويات</option>
    @foreach(\App\Models\Task::PRIORITIES_AR as $k=>$v)<option value="{{ $k }}" {{ request('priority')==$k?'selected':'' }}>{{ $v }}</option>@endforeach
  </select>
  <select name="sort" class="form-select">
    <option value="">ترتيب: الأحدث</option>
    <option value="priority" {{ request('sort')=='priority'?'selected':'' }}>ترتيب: الأولوية</option>
    <option value="due_date" {{ request('sort')=='due_date'?'selected':'' }}>ترتيب: الاستحقاق</option>
  </select>
  <button type="submit" class="btn btn-secondary">تصفية</button>
  @if(request()->hasAny(['search','status','priority','sort']))<a href="{{ route('employee.tasks.index') }}" class="btn btn-ghost">مسح</a>@endif
</div>
</form>
<div class="task-cards-grid stagger">
  @forelse($tasks as $task)
  <a href="{{ route('employee.tasks.show',$task) }}" class="task-card {{ $task->priority }}" style="text-decoration:none">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px">
      <div class="task-card-title">{{ $task->title }}</div>
      <span class="badge {{ $task->priority_color }}" style="flex-shrink:0"><span class="priority-dot {{ $task->priority }}"></span>{{ $task->priority_label }}</span>
    </div>
    @if($task->description)<p style="font-size:12.5px;color:var(--text-muted);line-height:1.5">{{ Str::limit($task->description,80) }}</p>@endif
    <div class="task-card-meta">
      <span class="badge {{ $task->status_color }}">{{ $task->status_label }}</span>
      @if($task->customer)<span style="font-size:12px;color:var(--text-muted)">{{ $task->customer->name }}</span>@endif
    </div>
    <div>
      <div style="display:flex;justify-content:space-between;margin-bottom:4px">
        <span style="font-size:11px;color:var(--text-muted)">التقدم</span>
        <span style="font-size:11px;color:var(--text-muted)">{{ $task->progress }}%</span>
      </div>
      <div class="progress-bar-wrap"><div class="progress-bar-fill {{ $task->progress>=100?'green':($task->progress>=60?'':'amber') }}" style="width:{{ $task->progress }}%"></div></div>
    </div>
    <div class="task-card-footer">
      @if($task->due_date)<span style="font-size:12px;color:{{ $task->is_overdue?'var(--red)':'var(--text-muted)' }}">{{ $task->is_overdue?'⚠ متأخرة · ':'' }}{{ $task->due_date->format('d/m/Y') }}</span>@else<span></span>@endif
      <div data-donut="{{ $task->progress }}"></div>
    </div>
  </a>
  @empty
  <div class="empty-state" style="grid-column:1/-1">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/></svg>
    <h3>لا توجد مهام</h3><p>لا توجد مهام تطابق الفلتر.</p>
  </div>
  @endforelse
</div>
@if($tasks->hasPages())
<div style="display:flex;justify-content:center;margin-top:28px">
  <div class="pagination">
    @if($tasks->onFirstPage())<span class="page-link disabled">›</span>@else<a class="page-link" href="{{ $tasks->previousPageUrl() }}">›</a>@endif
    @foreach($tasks->getUrlRange(max(1,$tasks->currentPage()-2),min($tasks->lastPage(),$tasks->currentPage()+2)) as $page=>$url)
    <a class="page-link {{ $page==$tasks->currentPage()?'active':'' }}" href="{{ $url }}">{{ $page }}</a>
    @endforeach
    @if($tasks->hasMorePages())<a class="page-link" href="{{ $tasks->nextPageUrl() }}">‹</a>@else<span class="page-link disabled">‹</span>@endif
  </div>
</div>
@endif
@endsection
