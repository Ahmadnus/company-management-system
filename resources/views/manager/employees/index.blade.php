@extends('layouts.app')
@section('title', 'الموظفون')
@section('page-title', 'الموظفون')

@section('content')
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading">الموظفون</h1>
    <p class="page-subheading">إدارة حسابات وأداء أعضاء الفريق</p>
  </div>
  <a href="{{ route('manager.employees.create') }}" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
    إضافة موظف
  </a>
</div>

{{-- شريط الفلتر --}}
<form method="GET" action="{{ route('manager.employees.index') }}">
<div class="filters-bar">
  <input type="text" name="search" class="form-control"
    placeholder="ابحث بالاسم أو القسم…"
    value="{{ request('search') }}" style="min-width:200px">
  <div class="filter-sep"></div>
  <select name="status" class="form-select">
    <option value="">كل الحالات</option>
    <option value="active"   {{ request('status')=='active'  ?'selected':'' }}>نشط</option>
    <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>غير نشط</option>
  </select>
  <select name="department" class="form-select">
    <option value="">كل الأقسام</option>
    @foreach($departments as $dept)
    <option value="{{ $dept }}" {{ request('department')===$dept?'selected':'' }}>{{ $dept }}</option>
    @endforeach
  </select>
  <select name="sort" class="form-select">
    <option value="">ترتيب: الأحدث</option>
    <option value="name"       {{ request('sort')=='name'      ?'selected':'' }}>ترتيب: الاسم</option>
    <option value="tasks"      {{ request('sort')=='tasks'     ?'selected':'' }}>ترتيب: المهام</option>
    <option value="last_seen"  {{ request('sort')=='last_seen' ?'selected':'' }}>ترتيب: آخر ظهور</option>
  </select>
  <button type="submit" class="btn btn-secondary">تصفية</button>
  @if(request()->hasAny(['search','status','department','sort']))
    <a href="{{ route('manager.employees.index') }}" class="btn btn-ghost">مسح</a>
  @endif
</div>
</form>

{{-- بطاقات الموظفين --}}
@if($employees->isEmpty())
<div class="card">
  <div class="empty-state" style="padding:80px 24px">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
    </svg>
    <h3>لا يوجد موظفون</h3>
    <p>لم يتم إضافة أي موظف بعد.</p>
    <a href="{{ route('manager.employees.create') }}" class="btn btn-primary" style="margin-top:8px">إضافة أول موظف</a>
  </div>
</div>
@else
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px" class="stagger">
  @foreach($employees as $emp)
  <div class="card" style="transition:transform .15s,box-shadow .15s" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
    <div class="card-body" style="display:flex;flex-direction:column;gap:14px">

      {{-- رأس البطاقة --}}
      <div style="display:flex;align-items:flex-start;gap:12px;flex-direction:row-reverse">
        <div style="position:relative;flex-shrink:0">
          <img src="{{ $emp->avatar_url }}" class="user-avatar" style="width:50px;height:50px;border:2px solid var(--border)">
          <span style="position:absolute;bottom:0;left:0;width:12px;height:12px;border-radius:50%;
            background:{{ $emp->is_active?'var(--green)':'var(--gray)' }};
            border:2px solid var(--bg-card)"></span>
        </div>
        <div style="flex:1;min-width:0;text-align:right">
          <div style="font-size:14.5px;font-weight:700;color:var(--text-primary)">{{ $emp->name }}</div>
          <div style="font-size:12px;color:var(--text-muted);margin-top:2px">{{ $emp->position ?? 'موظف' }}</div>
          @if($emp->department)
            <span class="badge indigo" style="margin-top:4px;font-size:10px">{{ $emp->department }}</span>
          @endif
        </div>
        <span class="badge {{ $emp->is_active?'green':'gray' }}" style="font-size:10px;flex-shrink:0">
          {{ $emp->is_active?'نشط':'غير نشط' }}
        </span>
      </div>

      {{-- إحصاءات المهام --}}
      @php
        $total    = $emp->assigned_tasks_count  ?? 0;
        $done     = $emp->completed_count       ?? 0;
        $rate     = $total > 0 ? round($done/$total*100) : 0;
      @endphp
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;text-align:center">
        @foreach([[$total,'إجمالي','var(--indigo-light)'],[$done,'مكتمل','var(--green)'],[$emp->overdue_count??0,'متأخر','var(--red)']] as [$v,$l,$c])
        <div style="background:var(--bg-elevated);border-radius:var(--radius-md);padding:8px 4px">
          <div style="font-size:18px;font-weight:800;color:{{ $c }}">{{ $v }}</div>
          <div style="font-size:10px;color:var(--text-muted)">{{ $l }}</div>
        </div>
        @endforeach
      </div>

      {{-- شريط الإنجاز --}}
      <div>
        <div style="display:flex;justify-content:space-between;margin-bottom:4px">
          <span style="font-size:12px;font-weight:700;color:{{ $rate>=80?'var(--green)':($rate>=50?'var(--amber)':'var(--red)') }}">{{ $rate }}%</span>
          <span style="font-size:11px;color:var(--text-muted)">نسبة الإنجاز</span>
        </div>
        <div class="progress-bar-wrap">
          <div class="progress-bar-fill {{ $rate>=80?'green':($rate>=50?'':'amber') }}" style="width:{{ $rate }}%"></div>
        </div>
      </div>

      {{-- البريد وآخر ظهور --}}
      <div style="font-size:12px;color:var(--text-muted);display:flex;flex-direction:column;gap:3px;text-align:right">
        <div>✉ {{ $emp->email }}</div>
        <div>آخر ظهور: {{ $emp->last_seen_at ? $emp->last_seen_at->diffForHumans() : 'لم يسجل دخولاً بعد' }}</div>
      </div>

      {{-- أزرار الإجراءات --}}
      <div style="display:flex;gap:8px;border-top:1px solid var(--border-light);padding-top:12px">
        <a href="{{ route('manager.employees.show', $emp) }}" class="btn btn-ghost btn-sm" style="flex:1;justify-content:center">عرض</a>
        <a href="{{ route('manager.employees.edit', $emp) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center">تعديل</a>
        <a href="{{ route('messages.show', $emp) }}" class="btn btn-ghost btn-sm" title="مراسلة">💬</a>
        <form method="POST" action="{{ route('manager.employees.destroy', $emp) }}" style="display:inline">
          @csrf @method('DELETE')
          <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red)" title="حذف"
            data-confirm="إزالة {{ $emp->name }} من النظام؟ هذا الإجراء لا يمكن التراجع عنه.">🗑</button>
        </form>
      </div>

    </div>
  </div>
  @endforeach
</div>

{{-- ترقيم الصفحات --}}
@if($employees->hasPages())
<div style="display:flex;justify-content:space-between;align-items:center;margin-top:24px">
  <span class="text-sm text-muted">عرض {{ $employees->firstItem() }}–{{ $employees->lastItem() }} من {{ $employees->total() }} موظف</span>
  <div class="pagination">
    @if($employees->onFirstPage())
      <span class="page-link disabled">›</span>
    @else
      <a class="page-link" href="{{ $employees->previousPageUrl() }}">›</a>
    @endif
    @foreach($employees->getUrlRange(max(1,$employees->currentPage()-2), min($employees->lastPage(),$employees->currentPage()+2)) as $page => $url)
      <a class="page-link {{ $page==$employees->currentPage()?'active':'' }}" href="{{ $url }}">{{ $page }}</a>
    @endforeach
    @if($employees->hasMorePages())
      <a class="page-link" href="{{ $employees->nextPageUrl() }}">‹</a>
    @else
      <span class="page-link disabled">‹</span>
    @endif
  </div>
</div>
@endif
@endif

@endsection
