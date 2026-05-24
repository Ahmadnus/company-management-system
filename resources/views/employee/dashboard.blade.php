@extends('layouts.app')
@section('title','لوحة التحكم')
@section('page-title','لوحة التحكم')
@section('content')
<div class="stagger">
<div class="stats-grid">
  <div class="stat-card indigo"><div class="stat-icon indigo">📋</div><div class="stat-value">{{ $stats['total'] }}</div><div class="stat-label">إجمالي المهام</div></div>
  <div class="stat-card blue"><div class="stat-icon blue">⏱</div><div class="stat-value">{{ $stats['in_progress'] }}</div><div class="stat-label">قيد التنفيذ</div></div>
  <div class="stat-card green"><div class="stat-icon green">✅</div><div class="stat-value">{{ $stats['completed'] }}</div><div class="stat-label">مكتملة</div></div>
  <div class="stat-card red"><div class="stat-icon red">⚠</div><div class="stat-value">{{ $stats['overdue'] }}</div><div class="stat-label">متأخرة</div></div>
</div>
<div style="display:grid;grid-template-columns:1fr 320px;gap:22px" class="emp-grid">
<div>
  @if($urgentTasks->count())
  <div class="card mb-4">
    <div class="card-header"><h3 class="card-title" style="color:var(--red)">🔥 عاجل وعالي الأولوية</h3><a href="{{ route('employee.tasks.index') }}" class="btn btn-ghost btn-sm">عرض الكل ←</a></div>
    <div class="card-body" style="padding:0">
      @foreach($urgentTasks as $task)
      <a href="{{ route('employee.tasks.show',$task) }}" style="display:flex;align-items:center;gap:14px;padding:13px 20px;border-bottom:1px solid var(--border-light);text-decoration:none;flex-direction:row-reverse" onmouseover="this.style.background='var(--bg-hover)'" onmouseout="this.style.background=''">
        <span class="priority-dot {{ $task->priority }}" style="width:9px;height:9px;flex-shrink:0"></span>
        <div style="flex:1;min-width:0;text-align:right">
          <div style="font-size:13.5px;font-weight:500;color:var(--text-primary)">{{ $task->title }}</div>
          <div style="font-size:12px;color:var(--text-muted);margin-top:2px">@if($task->due_date) الاستحقاق: {{ $task->due_date->format('d/m/Y') }} @endif</div>
        </div>
        <span class="badge {{ $task->status_color }}">{{ $task->status_label }}</span>
      </a>
      @endforeach
    </div>
  </div>
  @endif
  <div class="card">
    <div class="card-header"><h3 class="card-title">آخر المهام</h3><a href="{{ route('employee.tasks.index') }}" class="btn btn-ghost btn-sm">كل المهام ←</a></div>
    <div class="task-cards-grid" style="padding:16px">
      @forelse($recentTasks as $task)
      <a href="{{ route('employee.tasks.show',$task) }}" class="task-card {{ $task->priority }}" style="text-decoration:none">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px">
          <div class="task-card-title">{{ $task->title }}</div>
          <span class="badge {{ $task->priority_color }}" style="flex-shrink:0"><span class="priority-dot {{ $task->priority }}"></span>{{ $task->priority_label }}</span>
        </div>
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
        @if($task->due_date)<div style="font-size:12px;color:{{ $task->is_overdue?'var(--red)':'var(--text-muted)' }}">{{ $task->is_overdue?'⚠ متأخرة · ':'' }}{{ $task->due_date->format('d/m/Y') }}</div>@endif
      </a>
      @empty
      <div class="empty-state" style="grid-column:1/-1"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/></svg><h3>لا توجد مهام بعد</h3><p>سيقوم المدير بتعيين مهام لك قريباً.</p></div>
      @endforelse
    </div>
  </div>
</div>
<div style="display:flex;flex-direction:column;gap:18px">
  @if($overdueTasks->count())
  <div class="card">
    <div class="card-header"><h3 class="card-title" style="color:var(--red)">⚠ متأخرة</h3></div>
    <div class="card-body" style="padding:0">
      @foreach($overdueTasks as $task)
      <a href="{{ route('employee.tasks.show',$task) }}" style="display:block;padding:11px 16px;border-bottom:1px solid var(--border-light);text-decoration:none;text-align:right" onmouseover="this.style.background='var(--bg-hover)'" onmouseout="this.style.background=''">
        <div style="font-size:13px;font-weight:500;color:var(--text-primary)">{{ Str::limit($task->title,38) }}</div>
        <div style="font-size:12px;color:var(--red);margin-top:2px">تأخر {{ abs($task->days_remaining) }} يوم</div>
      </a>
      @endforeach
    </div>
  </div>
  @endif
  <div class="card">
    <div class="card-header"><h3 class="card-title">نظرة عامة</h3></div>
    <div class="card-body">
      @php $total=max($stats['total'],1); @endphp
      @foreach(['completed'=>['green',$stats['completed'],'مكتملة'],'in_progress'=>['amber',$stats['in_progress'],'قيد التنفيذ'],'new'=>['blue',$stats['new'],'جديدة']] as $s=>[$col,$cnt,$lbl])
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;margin-bottom:4px">
          <span style="font-size:12.5px;color:var(--text-secondary)">{{ $lbl }}</span>
          <span style="font-size:12px;color:var(--text-muted)">{{ $cnt }}</span>
        </div>
        <div class="progress-bar-wrap"><div class="progress-bar-fill {{ $col }}" style="width:{{ round($cnt/$total*100) }}%;background:var(--{{ $col }})"></div></div>
      </div>
      @endforeach
    </div>
  </div>
</div>
</div>
</div>
<style>@media(max-width:900px){.emp-grid{grid-template-columns:1fr!important}}</style>
@endsection
