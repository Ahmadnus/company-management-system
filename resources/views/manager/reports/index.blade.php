@extends('layouts.app')
@section('title', 'التقارير والتحليلات')
@section('page-title', 'التقارير')

@section('content')
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading">التقارير والتحليلات</h1>
    <p class="page-subheading">نظرة شاملة على أداء المهام والفريق والعملاء</p>
  </div>
  <span style="font-size:12.5px;color:var(--text-muted);background:var(--bg-elevated);
    border:1px solid var(--border);padding:6px 12px;border-radius:var(--radius-md)">
    📅 آخر تحديث: {{ now()->format('d/m/Y · g:i A') }}
  </span>
</div>

{{-- ── مؤشرات الأداء الرئيسية ── --}}
<div class="stats-grid stagger">
  <div class="stat-card indigo">
    <div class="stat-icon indigo">📋</div>
    <div class="stat-value">{{ $tasksByStatus->sum() }}</div>
    <div class="stat-label">إجمالي المهام</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green">✅</div>
    <div class="stat-value">{{ $tasksByStatus['completed'] ?? 0 }}</div>
    <div class="stat-label">مكتملة</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon blue">⏱</div>
    <div class="stat-value">{{ $tasksByStatus['in_progress'] ?? 0 }}</div>
    <div class="stat-label">قيد التنفيذ</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon red">⚠</div>
    <div class="stat-value">{{ $overdueTasks->count() }}</div>
    <div class="stat-label">متأخرة</div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon purple">👥</div>
    <div class="stat-value">{{ $employeeStats->count() }}</div>
    <div class="stat-label">الموظفون</div>
  </div>
  <div class="stat-card amber">
    <div class="stat-icon amber">🏢</div>
    <div class="stat-value">{{ $customerStats['total'] }}</div>
    <div class="stat-label">العملاء</div>
  </div>
</div>

{{-- ── توزيع المهام ── --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-bottom:22px" class="rep-grid-top">

  {{-- المهام حسب الحالة --}}
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">المهام حسب الحالة</h3>
      <a href="{{ route('manager.tasks.index') }}" class="btn btn-ghost btn-sm">كل المهام ←</a>
    </div>
    <div class="card-body">
      @php
        $total = max($tasksByStatus->sum(), 1);
        $arStatuses = ['new'=>'جديدة','in_progress'=>'قيد التنفيذ','under_review'=>'قيد المراجعة','completed'=>'مكتملة','late'=>'متأخرة','cancelled'=>'ملغاة'];
        $colors = ['new'=>'blue','in_progress'=>'amber','under_review'=>'purple','completed'=>'green','late'=>'red','cancelled'=>'gray'];
      @endphp
      @foreach($arStatuses as $key => $label)
      @php $count=$tasksByStatus[$key]??0; $pct=round($count/$total*100); $c=$colors[$key]??'gray'; @endphp
      <div style="margin-bottom:14px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px">
          <div style="display:flex;align-items:center;gap:8px">
            <span style="font-size:12px;color:var(--text-muted);min-width:30px;text-align:left">{{ $pct }}%</span>
            <span style="font-size:12px;color:var(--text-muted)">{{ $count }}</span>
          </div>
          <span class="badge {{ $c }}">{{ $label }}</span>
        </div>
        <div class="progress-bar-wrap">
          <div class="progress-bar-fill {{ $c }}" style="width:{{ $pct }}%;background:var(--{{ $c }})"></div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  {{-- المهام حسب الأولوية --}}
  <div class="card">
    <div class="card-header"><h3 class="card-title">المهام حسب الأولوية</h3></div>
    <div class="card-body">
      @php
        $totalP = max($tasksByPriority->sum(), 1);
        $arPri  = ['low'=>'منخفضة','medium'=>'متوسطة','high'=>'عالية','urgent'=>'عاجلة'];
        $priColors = ['low'=>'gray','medium'=>'blue','high'=>'orange','urgent'=>'red'];
      @endphp
      @foreach($arPri as $key => $label)
      @php $count=$tasksByPriority[$key]??0; $pct=round($count/$totalP*100); $pc=$priColors[$key]??'gray'; @endphp
      <div style="margin-bottom:16px">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px">
          <div style="display:flex;align-items:center;gap:8px">
            <span style="font-size:14px;font-weight:700;color:var(--text-primary)">{{ $count }}</span>
            <span style="font-size:11px;color:var(--text-muted)">{{ $pct }}%</span>
          </div>
          <div style="display:flex;align-items:center;gap:6px">
            <span style="font-size:13.5px;font-weight:500;color:var(--text-secondary)">{{ $label }}</span>
            <span class="priority-dot {{ $key }}" style="width:9px;height:9px"></span>
          </div>
        </div>
        <div class="progress-bar-wrap" style="height:8px">
          <div style="height:100%;width:{{ $pct }}%;background:var(--{{ $pc }});border-radius:9999px;transition:width .6s"></div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

</div>

{{-- ── حجم المهام الشهري ── --}}
@if($tasksByMonth->count())
<div class="card" style="margin-bottom:22px">
  <div class="card-header"><h3 class="card-title">حجم المهام — آخر 6 أشهر</h3></div>
  <div class="card-body">
    @php $maxVal = max($tasksByMonth->max(), 1); @endphp
    <div style="display:flex;align-items:flex-end;gap:12px;height:130px;padding-bottom:8px">
      @foreach($tasksByMonth as $month => $cnt)
      @php $barH = round(($cnt/$maxVal)*100); @endphp
      <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:6px">
        <span style="font-size:11px;color:var(--text-muted)">{{ $cnt }}</span>
        <div style="width:100%;background:var(--indigo);border-radius:var(--radius-sm) var(--radius-sm) 0 0;
          height:{{ $barH }}%;min-height:4px;opacity:.85;transition:height .4s"></div>
        <span style="font-size:10px;color:var(--text-muted);white-space:nowrap">
          {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->locale('ar')->translatedFormat('M') }}
        </span>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endif

{{-- ── أداء الموظفين + إحصاء العملاء ── --}}
<div style="display:grid;grid-template-columns:1fr 340px;gap:22px;margin-bottom:22px" class="rep-grid-mid">

  {{-- جدول أداء الموظفين --}}
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">أداء الموظفين</h3>
      <a href="{{ route('manager.employees.index') }}" class="btn btn-ghost btn-sm">كل الموظفين ←</a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr><th>الموظف</th><th>الإجمالي</th><th>مكتمل</th><th>قيد التنفيذ</th><th>متأخر</th><th>نسبة الإنجاز</th></tr>
        </thead>
        <tbody>
          @forelse($employeeStats as $emp)
          @php $rate = $emp->assigned_tasks_count>0 ? round($emp->completed_count/$emp->assigned_tasks_count*100) : 0; @endphp
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;flex-direction:row-reverse">
                <img src="{{ $emp->avatar_url }}" class="user-avatar" style="width:30px;height:30px">
                <div style="text-align:right">
                  <a href="{{ route('manager.employees.show', $emp) }}" class="td-primary">{{ $emp->name }}</a>
                  @if($emp->department)<div class="text-xs text-muted">{{ $emp->department }}</div>@endif
                </div>
              </div>
            </td>
            <td style="font-weight:700;color:var(--text-primary)">{{ $emp->assigned_tasks_count }}</td>
            <td style="color:var(--green);font-weight:700">{{ $emp->completed_count }}</td>
            <td style="color:var(--amber);font-weight:700">{{ $emp->in_progress_count }}</td>
            <td style="color:{{ ($emp->overdue_count??0)>0?'var(--red)':'var(--text-muted)' }};font-weight:700">{{ $emp->overdue_count??0 }}</td>
            <td style="min-width:100px">
              <div style="display:flex;align-items:center;gap:7px">
                <div class="progress-bar-wrap" style="flex:1">
                  <div class="progress-bar-fill {{ $rate>=80?'green':($rate>=50?'':'amber') }}" style="width:{{ $rate }}%"></div>
                </div>
                <span style="font-size:12px;font-weight:700;color:{{ $rate>=80?'var(--green)':($rate>=50?'var(--indigo-light)':'var(--amber)') }}">{{ $rate }}%</span>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6"><div class="empty-state" style="padding:28px"><p style="font-size:13px">لا يوجد بيانات موظفين بعد.</p></div></td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- إحصاء العملاء وبطاقة الإنجاز --}}
  <div style="display:flex;flex-direction:column;gap:18px">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">نظرة على العملاء</h3>
        <a href="{{ route('manager.customers.index') }}" class="btn btn-ghost btn-sm">الكل ←</a>
      </div>
      <div class="card-body">
        @php $cTotal = max($customerStats['total'], 1); @endphp
        @foreach([
          ['نشطون',    $customerStats['active'],   'green'],
          ['محتملون',  $customerStats['prospect'],  'blue'],
          ['مغادرون',  $customerStats['churned'],   'red'],
          ['الإجمالي', $customerStats['total'],     'indigo'],
        ] as [$lbl, $cnt, $col])
        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;
          border-bottom:1px solid var(--border-light)">
          <div style="display:flex;align-items:center;gap:10px">
            <span style="font-size:14px;font-weight:700;color:var(--{{ $col }})">{{ $cnt }}</span>
            @if($lbl!=='الإجمالي')
            <span style="font-size:11px;color:var(--text-muted)">{{ round($cnt/$cTotal*100) }}%</span>
            @endif
          </div>
          <div style="display:flex;align-items:center;gap:8px">
            <span style="font-size:13.5px;color:var(--text-secondary)">{{ $lbl }}</span>
            <div style="width:10px;height:10px;border-radius:50%;background:var(--{{ $col }})"></div>
          </div>
        </div>
        @endforeach
      </div>
    </div>

    <div class="card">
      <div class="card-header"><h3 class="card-title">معدل الإنجاز الكلي</h3></div>
      <div class="card-body" style="display:flex;flex-direction:column;align-items:center;gap:14px">
        @php
          $totalT   = max($tasksByStatus->sum(), 1);
          $doneT    = $tasksByStatus['completed'] ?? 0;
          $compRate = round($doneT/$totalT*100);
        @endphp
        <div data-donut="{{ $compRate }}" style="transform:scale(2.4);margin:20px 0"></div>
        <p style="font-size:13px;color:var(--text-muted);text-align:center">
          {{ $doneT }} من {{ $tasksByStatus->sum() }} مهمة مكتملة
        </p>
        <div style="width:100%;display:grid;grid-template-columns:1fr 1fr;gap:8px">
          @foreach([['مكتملة','green',$doneT],['متأخرة','red',$overdueTasks->count()]] as [$l,$c,$v])
          <div style="background:var(--{{ $c }}-dim);border-radius:var(--radius-md);padding:10px;text-align:center">
            <div style="font-size:22px;font-weight:900;color:var(--{{ $c }})">{{ $v }}</div>
            <div style="font-size:11px;color:var(--text-muted)">{{ $l }}</div>
          </div>
          @endforeach
        </div>
      </div>
    </div>

  </div>
</div>

{{-- ── المهام المتأخرة ── --}}
@if($overdueTasks->count())
<div class="card" style="margin-bottom:22px">
  <div class="card-header">
    <h3 class="card-title" style="color:var(--red)">⚠ مهام تستدعي الانتباه</h3>
    <span class="badge red">{{ $overdueTasks->count() }} متأخرة</span>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>المهمة</th><th>الأولوية</th><th>المعينون</th><th>تاريخ الاستحقاق</th><th>مدة التأخير</th><th></th></tr>
      </thead>
      <tbody>
        @foreach($overdueTasks as $task)
        <tr>
          <td>
            <div class="td-primary">{{ $task->title }}</div>
            @if($task->customer)<div class="text-xs text-muted mt-1">{{ $task->customer->name }}</div>@endif
          </td>
          <td><span class="badge {{ $task->priority_color }}"><span class="priority-dot {{ $task->priority }}"></span>{{ $task->priority_label }}</span></td>
          <td>
            <div class="assignees-stack">
              @foreach($task->assignees->take(2) as $a)
              <img src="{{ $a->avatar_url }}" class="user-avatar"
                style="width:26px;height:26px;margin-left:-8px;border:2px solid var(--bg-card)" title="{{ $a->name }}">
              @endforeach
              @if($task->assignees->count()>2)<span style="font-size:11px;color:var(--text-muted);margin-right:14px">+{{ $task->assignees->count()-2 }}</span>@endif
            </div>
          </td>
          <td style="color:var(--red);font-size:13px">{{ $task->due_date?->format('d/m/Y') }}</td>
          <td><span class="badge red">تأخر {{ abs($task->days_remaining) }} يوم</span></td>
          <td><a href="{{ route('manager.tasks.show', $task) }}" class="btn btn-ghost btn-sm">عرض</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endif

{{-- ── سجل النشاط الأخير ── --}}
<div class="card">
  <div class="card-header">
    <h3 class="card-title">سجل النشاط الأخير</h3>
    <span class="text-sm text-muted">آخر 20 إجراء</span>
  </div>
  <div style="max-height:440px;overflow-y:auto">
    @forelse($recentActivity as $log)
    <div style="display:flex;align-items:flex-start;gap:12px;padding:13px 20px;border-bottom:1px solid var(--border-light);flex-direction:row-reverse">
      <img src="{{ $log->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=S&background=6366f1&color=fff&size=64' }}"
        class="user-avatar" style="width:32px;height:32px;flex-shrink:0;margin-top:1px">
      <div style="flex:1;min-width:0;text-align:right">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;flex-direction:row-reverse">
          <div style="font-size:13.5px;color:var(--text-secondary);line-height:1.4">
            <span style="font-weight:700;color:var(--text-primary)">{{ $log->user?->name ?? 'النظام' }}</span>
            {{ $log->description }}
          </div>
          <span style="font-size:11px;color:var(--text-muted);white-space:nowrap;flex-shrink:0">
            {{ $log->created_at->diffForHumans() }}
          </span>
        </div>
        <div style="margin-top:5px">
          <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;
            padding:2px 8px;border-radius:var(--radius-full);
            background:var(--bg-elevated);color:var(--text-muted)">
            {{ $log->action }}
          </span>
        </div>
      </div>
    </div>
    @empty
    <div class="empty-state" style="padding:40px">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
      <h3>لا يوجد سجل نشاط بعد</h3>
    </div>
    @endforelse
  </div>
</div>

<style>
@media(max-width:1100px){
  .rep-grid-top { grid-template-columns:1fr!important; }
  .rep-grid-mid { grid-template-columns:1fr!important; }
}
</style>
@endsection
