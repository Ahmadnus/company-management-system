@extends('layouts.app')
@section('title', 'لوحة التحكم')
@section('page-title', 'لوحة التحكم')
@section('content')
<div class="stagger">
<div class="stats-grid">
  <div class="stat-card indigo"><div class="stat-icon indigo">📋</div><div class="stat-value">{{ $stats['total_tasks'] }}</div><div class="stat-label">إجمالي المهام</div></div>
  <div class="stat-card blue"><div class="stat-icon blue">⏱</div><div class="stat-value">{{ $stats['tasks_in_progress'] }}</div><div class="stat-label">قيد التنفيذ</div></div>
  <div class="stat-card green"><div class="stat-icon green">✅</div><div class="stat-value">{{ $stats['tasks_completed'] }}</div><div class="stat-label">مكتملة</div></div>
  <div class="stat-card red"><div class="stat-icon red">⚠</div><div class="stat-value">{{ $stats['tasks_overdue'] }}</div><div class="stat-label">متأخرة</div></div>
  <div class="stat-card purple"><div class="stat-icon purple">👥</div><div class="stat-value">{{ $stats['total_employees'] }}</div><div class="stat-label">الموظفون</div></div>
  <div class="stat-card amber"><div class="stat-icon amber">🏢</div><div class="stat-value">{{ $stats['total_customers'] }}</div><div class="stat-label">العملاء</div></div>
  <div class="stat-card amber"><div class="stat-icon amber">⏳</div><div class="stat-value">{{ $stats['pending_review'] }}</div><div class="stat-label">بانتظار المراجعة</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:22px;align-items:start" class="dash-grid">
<div>
<div class="card mb-4">
  <div class="card-header">
    <h3 class="card-title">آخر المهام</h3>
    <a href="{{ route('manager.tasks.index') }}" class="btn btn-ghost btn-sm">عرض الكل ←</a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>المهمة</th><th>الأولوية</th><th>الحالة</th><th>المعينون</th><th>الاستحقاق</th><th>التقدم</th></tr></thead>
      <tbody>
        @forelse($recentTasks as $task)
        <tr>
          <td>
            <a href="{{ route('manager.tasks.show', $task) }}" class="td-primary">{{ Str::limit($task->title,36) }}</a>
            @if($task->customer)<div class="text-xs text-muted mt-1">{{ $task->customer->name }}</div>@endif
          </td>
          <td><span class="badge {{ $task->priority_color }}"><span class="priority-dot {{ $task->priority }}"></span>{{ $task->priority_label }}</span></td>
          <td><span class="badge {{ $task->status_color }}">{{ $task->status_label }}</span></td>
          <td>
            <div class="assignees-stack">
              @foreach($task->assignees->take(3) as $a)
              <img src="{{ $a->avatar_url }}" class="user-avatar" style="width:24px;height:24px;margin-left:-8px;border:2px solid var(--bg-card)" title="{{ $a->name }}">
              @endforeach
            </div>
          </td>
          <td><span style="font-size:13px;color:{{ $task->is_overdue?'var(--red)':'var(--text-secondary)' }}">{{ $task->due_date?->format('d/m/Y')??'—' }}</span></td>
          <td style="min-width:80px">
            <div style="display:flex;align-items:center;gap:8px">
              <div class="progress-bar-wrap" style="flex:1"><div class="progress-bar-fill" style="width:{{ $task->progress }}%"></div></div>
              <span class="text-xs text-muted">{{ $task->progress }}%</span>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6"><div class="empty-state" style="padding:28px"><p>لا توجد مهام. <a href="{{ route('manager.tasks.create') }}" style="color:var(--indigo-light)">أنشئ مهمة</a></p></div></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@if($overdueTask->count()>0)
<div class="card">
  <div class="card-header"><h3 class="card-title" style="color:var(--red)">⚠ مهام متأخرة</h3></div>
  <div class="card-body" style="padding:0">
    @foreach($overdueTask as $task)
    <div style="display:flex;align-items:center;gap:14px;padding:13px 20px;border-bottom:1px solid var(--border-light)">
      <span class="priority-dot {{ $task->priority }}" style="width:9px;height:9px"></span>
      <div style="flex:1;min-width:0">
        <a href="{{ route('manager.tasks.show',$task) }}" style="font-size:13.5px;font-weight:500;color:var(--text-primary)">{{ $task->title }}</a>
        <div style="font-size:12px;color:var(--text-muted);margin-top:2px">تأخر {{ abs($task->days_remaining) }} يوم</div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endif
</div>

<div style="display:flex;flex-direction:column;gap:18px">
  <div class="card">
    <div class="card-header"><h3 class="card-title">حالة المهام</h3></div>
    <div class="card-body">
      @php $ar=['new'=>'جديدة','in_progress'=>'قيد التنفيذ','under_review'=>'قيد المراجعة','completed'=>'مكتملة','late'=>'متأخرة','cancelled'=>'ملغاة']; @endphp
      @foreach($ar as $key=>$label)
      @php $count=$tasksByStatus[$key]??0;$total=max($stats['total_tasks'],1);$pct=round($count/$total*100);$colors=['new'=>'blue','in_progress'=>'amber','under_review'=>'purple','completed'=>'green','late'=>'red','cancelled'=>'gray'];$c=$colors[$key];@endphp
      <div style="margin-bottom:10px">
        <div style="display:flex;justify-content:space-between;margin-bottom:4px">
          <span style="font-size:12.5px;color:var(--text-secondary)">{{ $label }}</span>
          <span style="font-size:12px;color:var(--text-muted)">{{ $count }}</span>
        </div>
        <div class="progress-bar-wrap"><div class="progress-bar-fill {{ $c }}" style="width:{{ $pct }}%;background:var(--{{ $c }})"></div></div>
      </div>
      @endforeach
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">أفضل الموظفين</h3><a href="{{ route('manager.employees.index') }}" class="btn btn-ghost btn-sm">الكل →</a></div>
    <div class="card-body" style="padding:0">
      @forelse($topEmployees as $i=>$emp)
      <div style="display:flex;align-items:center;gap:12px;padding:11px 18px;border-bottom:1px solid var(--border-light);flex-direction:row-reverse">
        <span style="font-size:11px;font-weight:700;color:var(--text-muted);width:16px;text-align:center">{{ $i+1 }}</span>
        <img src="{{ $emp->avatar_url }}" class="user-avatar" style="width:32px;height:32px">
        <div style="flex:1;min-width:0;text-align:right">
          <div style="font-size:13px;font-weight:600;color:var(--text-primary)">{{ $emp->name }}</div>
          <div style="font-size:11px;color:var(--text-muted)">{{ $emp->department }}</div>
        </div>
        <div style="text-align:left">
          <div style="font-size:13px;font-weight:700;color:var(--green)">{{ $emp->completed_tasks }}</div>
          <div style="font-size:10px;color:var(--text-muted)">مكتمل</div>
        </div>
      </div>
      @empty
      <div style="padding:20px;text-align:center;color:var(--text-muted);font-size:13px">لا يوجد موظفون</div>
      @endforelse
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h3 class="card-title">سجل النشاط</h3></div>
    <div style="max-height:280px;overflow-y:auto">
      @foreach($recentLogs as $log)
      <div style="display:flex;gap:10px;padding:10px 16px;border-bottom:1px solid var(--border-light);flex-direction:row-reverse">
        <img src="{{ $log->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=S&background=6366f1&color=fff' }}" class="user-avatar" style="width:26px;height:26px">
        <div style="text-align:right">
          <div style="font-size:12.5px;color:var(--text-secondary)">{{ Str::limit($log->description,55) }}</div>
          <div style="font-size:11px;color:var(--text-muted);margin-top:2px">{{ $log->created_at->diffForHumans() }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
</div>
</div>

{{-- اشتراكات تنتهي قريباً --}}
@if(isset($expiringSoonSubs) && $expiringSoonSubs->count())
<div class="card" style="margin-top:22px;border-color:rgba(245,158,11,.3)">
  <div class="card-header" style="background:rgba(245,158,11,.05)">
    <h3 class="card-title" style="color:var(--amber)">⚠ اشتراكات تنتهي خلال 30 يوم</h3>
    <a href="{{ route('manager.subscriptions.index') }}?expiring_soon=1" class="btn btn-ghost btn-sm">عرض الكل →</a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>الخدمة</th><th>العميل</th><th>الانتهاء</th><th>الأيام المتبقية</th><th>السعر</th><th></th></tr></thead>
      <tbody>
        @foreach($expiringSoonSubs as $sub)
        @php $d = $sub->days_remaining; @endphp
        <tr>
          <td style="font-weight:600;color:var(--text-primary)">{{ $sub->service_name }}</td>
          <td><a href="{{ route('manager.customers.show', $sub->customer) }}" style="color:var(--indigo-light)">{{ $sub->customer->name }}</a></td>
          <td style="font-size:13px;color:var(--amber)">{{ $sub->end_date->format('d/m/Y') }}</td>
          <td><span class="badge {{ $d<=7?'red':'amber' }}">{{ $d }} يوم</span></td>
          <td style="color:var(--green);font-weight:600">${{ number_format($sub->price,2) }}</td>
          <td><a href="{{ route('manager.subscriptions.show', $sub) }}" class="btn btn-ghost btn-sm">عرض</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endif

<style>@media(max-width:1100px){.dash-grid{grid-template-columns:1fr!important}}</style>
@endsection
