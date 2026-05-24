@extends('layouts.app')
@section('title', $employee->name)
@section('page-title', 'ملف الموظف')

@section('content')
<div class="breadcrumb">
  <a href="{{ route('manager.employees.index') }}">الموظفون</a>
  <span class="breadcrumb-sep">›</span>
  <span class="breadcrumb-current">{{ $employee->name }}</span>
</div>

{{-- رأس الصفحة --}}
<div class="page-header">
  <div style="display:flex;align-items:center;gap:18px;flex-direction:row-reverse">
    <div style="position:relative">
      <img src="{{ $employee->avatar_url }}" class="user-avatar"
        style="width:68px;height:68px;border:3px solid var(--border)">
      <span style="position:absolute;bottom:0;left:0;width:15px;height:15px;border-radius:50%;
        background:{{ $employee->is_active?'var(--green)':'var(--gray)' }};
        border:2.5px solid var(--bg-base)"></span>
    </div>
    <div style="text-align:right">
      <h1 class="page-heading">{{ $employee->name }}</h1>
      <div style="display:flex;gap:8px;margin-top:5px;flex-wrap:wrap;align-items:center">
        <span style="font-size:13px;color:var(--text-muted)">{{ $employee->position ?? 'موظف' }}</span>
        @if($employee->department)
          <span class="breadcrumb-sep">·</span>
          <span class="badge indigo">{{ $employee->department }}</span>
        @endif
        <span class="badge {{ $employee->is_active?'green':'gray' }}">
          {{ $employee->is_active ? 'نشط' : 'غير نشط' }}
        </span>
      </div>
    </div>
  </div>
  <div class="page-header-right">
    <a href="{{ route('messages.show', $employee) }}" class="btn btn-secondary">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M3.505 2.365A41.369 41.369 0 0 1 9 2c1.863 0 3.697.124 5.495.365 1.247.167 2.18 1.108 2.435 2.268a4.45 4.45 0 0 0-.577-.069 43.141 43.141 0 0 0-4.706 0C9.229 4.696 7.5 6.727 7.5 8.998v2.24c0 1.413.67 2.735 1.76 3.562l-2.98 2.98A.75.75 0 0 1 5 17.25v-3.443c-.501-.048-1-.106-1.495-.172C2.033 13.438 1 12.162 1 10.72V5.28c0-1.441 1.033-2.717 2.505-2.914Z"/></svg>
      مراسلة
    </a>
    <a href="{{ route('manager.employees.edit', $employee) }}" class="btn btn-secondary">تعديل</a>
    <form method="POST" action="{{ route('manager.employees.destroy', $employee) }}" style="display:inline">
      @csrf @method('DELETE')
      <button type="submit" class="btn btn-danger"
        data-confirm="إزالة {{ $employee->name }} من النظام؟ لا يمكن التراجع عن هذا الإجراء.">
        إزالة
      </button>
    </form>
  </div>
</div>

{{-- بطاقات الإحصاء --}}
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:24px">
  <div class="stat-card indigo">
    <div class="stat-icon indigo">📋</div>
    <div class="stat-value">{{ $stats['total'] }}</div>
    <div class="stat-label">إجمالي المهام</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green">✅</div>
    <div class="stat-value">{{ $stats['completed'] }}</div>
    <div class="stat-label">مكتملة</div>
  </div>
  <div class="stat-card amber">
    <div class="stat-icon amber">⏱</div>
    <div class="stat-value">{{ $stats['in_progress'] }}</div>
    <div class="stat-label">قيد التنفيذ</div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon red">⚠</div>
    <div class="stat-value">{{ $stats['overdue'] }}</div>
    <div class="stat-label">متأخرة</div>
  </div>
</div>

<div class="detail-grid">

  {{-- المهام والأداء --}}
  <div style="display:flex;flex-direction:column;gap:20px">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">المهام المعينة</h3>
        <a href="{{ route('manager.tasks.index') }}?assignee={{ $employee->id }}" class="btn btn-ghost btn-sm">عرض الكل ←</a>
      </div>
      @if($employee->assignedTasks->count())
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr><th>المهمة</th><th>الأولوية</th><th>الحالة</th><th>الاستحقاق</th><th>التقدم</th></tr>
          </thead>
          <tbody>
            @foreach($employee->assignedTasks as $task)
            <tr>
              <td>
                <a href="{{ route('manager.tasks.show', $task) }}" class="td-primary">{{ Str::limit($task->title, 38) }}</a>
                @if($task->customer)<div class="text-xs text-muted mt-1">{{ $task->customer->name }}</div>@endif
              </td>
              <td><span class="badge {{ $task->priority_color }}"><span class="priority-dot {{ $task->priority }}"></span>{{ $task->priority_label }}</span></td>
              <td><span class="badge {{ $task->status_color }}">{{ $task->status_label }}</span></td>
              <td>
                @if($task->due_date)
                  <span style="font-size:13px;color:{{ $task->is_overdue?'var(--red)':'var(--text-secondary)' }}">
                    {{ $task->is_overdue ? '⚠ ' : '' }}{{ $task->due_date->format('d/m/Y') }}
                  </span>
                @else<span class="text-muted">—</span>@endif
              </td>
              <td style="min-width:90px">
                <div style="display:flex;align-items:center;gap:7px">
                  <div class="progress-bar-wrap" style="flex:1">
                    <div class="progress-bar-fill {{ $task->progress>=100?'green':($task->progress>=60?'':'amber') }}" style="width:{{ $task->progress }}%"></div>
                  </div>
                  <span class="text-xs text-muted">{{ $task->progress }}%</span>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @else
      <div class="empty-state" style="padding:36px">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2"/></svg>
        <h3>لا توجد مهام معينة</h3>
        <p><a href="{{ route('manager.tasks.create') }}" style="color:var(--indigo-light)">عيّن مهمة لـ {{ $employee->name }}</a></p>
      </div>
      @endif
    </div>

    @if($stats['total'] > 0)
    <div class="card">
      <div class="card-header"><h3 class="card-title">نظرة على الأداء</h3></div>
      <div class="card-body">
        @php $total = max($stats['total'], 1); @endphp
        @foreach([['مكتملة',$stats['completed'],'green'],['قيد التنفيذ',$stats['in_progress'],'amber'],['متأخرة',$stats['overdue'],'red']] as [$lbl,$cnt,$col])
        <div style="margin-bottom:14px">
          <div style="display:flex;justify-content:space-between;margin-bottom:5px">
            <span style="font-size:13px;color:var(--text-secondary)">{{ $cnt }} / {{ $stats['total'] }}</span>
            <span style="font-size:13px;color:var(--text-secondary)">{{ $lbl }}</span>
          </div>
          <div class="progress-bar-wrap">
            <div class="progress-bar-fill {{ $col }}" style="width:{{ round($cnt/$total*100) }}%;background:var(--{{ $col }})"></div>
          </div>
        </div>
        @endforeach
        <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border-light);display:flex;align-items:center;justify-content:space-between">
          <span style="font-size:20px;font-weight:900;color:var(--green)">{{ round($stats['completed']/$total*100) }}%</span>
          <span style="font-size:13px;color:var(--text-secondary)">نسبة الإنجاز</span>
        </div>
      </div>
    </div>
    @endif

  </div>

  {{-- معلومات جانبية --}}
  <div style="display:flex;flex-direction:column;gap:18px">

    <div class="card">
      <div class="card-header"><h3 class="card-title">معلومات التواصل</h3></div>
      <div class="card-body">
        <div class="detail-meta-list">
          <div class="detail-meta-item">
            <span class="detail-meta-label">البريد</span>
            <a href="mailto:{{ $employee->email }}" style="color:var(--indigo-light);font-size:13.5px">{{ $employee->email }}</a>
          </div>
          @if($employee->phone)
          <div class="detail-meta-item">
            <span class="detail-meta-label">الهاتف</span>
            <span class="detail-meta-value">{{ $employee->phone }}</span>
          </div>
          @endif
          <div class="detail-meta-item">
            <span class="detail-meta-label">القسم</span>
            <span class="detail-meta-value">{{ $employee->department ?? '—' }}</span>
          </div>
          <div class="detail-meta-item">
            <span class="detail-meta-label">المسمى الوظيفي</span>
            <span class="detail-meta-value">{{ $employee->position ?? '—' }}</span>
          </div>
          <div class="detail-meta-item">
            <span class="detail-meta-label">الحالة</span>
            <span class="badge {{ $employee->is_active?'green':'gray' }}">{{ $employee->is_active?'نشط':'غير نشط' }}</span>
          </div>
          <div class="detail-meta-item">
            <span class="detail-meta-label">آخر ظهور</span>
            <span class="detail-meta-value">{{ $employee->last_seen_at ? $employee->last_seen_at->diffForHumans() : 'لم يسجل دخولاً' }}</span>
          </div>
          <div class="detail-meta-item">
            <span class="detail-meta-label">تاريخ الانضمام</span>
            <span class="detail-meta-value">{{ $employee->created_at->format('d/m/Y') }}</span>
          </div>
        </div>
      </div>
    </div>

    @if($employee->bio)
    <div class="card">
      <div class="card-header"><h3 class="card-title">نبذة</h3></div>
      <div class="card-body">
        <p style="font-size:13.5px;color:var(--text-secondary);line-height:1.8">{{ $employee->bio }}</p>
      </div>
    </div>
    @endif

    <div style="display:flex;flex-direction:column;gap:10px">
      <a href="{{ route('manager.tasks.create') }}?assignee={{ $employee->id }}" class="btn btn-primary" style="justify-content:center">
        + تعيين مهمة جديدة
      </a>
      <a href="{{ route('messages.show', $employee) }}" class="btn btn-secondary" style="justify-content:center">
        💬 إرسال رسالة
      </a>
      <a href="{{ route('manager.employees.edit', $employee) }}" class="btn btn-ghost" style="justify-content:center">
        ✏️ تعديل الملف
      </a>
    </div>

  </div>
</div>
@endsection
