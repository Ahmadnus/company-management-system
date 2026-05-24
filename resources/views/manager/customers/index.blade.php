@extends('layouts.app')
@section('title','العملاء')
@section('page-title','العملاء')
@section('content')
<div class="page-header">
  <div class="page-header-left"><h1 class="page-heading">العملاء</h1><p class="page-subheading">إدارة سجلات وبيانات العملاء</p></div>
  <a href="{{ route('manager.customers.create') }}" class="btn btn-primary">+ إضافة عميل</a>
</div>
<form method="GET">
<div class="filters-bar">
  <input type="text" name="search" class="form-control" placeholder="ابحث بالاسم أو البريد أو الشركة…" value="{{ request('search') }}" style="min-width:220px">
  <div class="filter-sep"></div>
  <select name="status" class="form-select">
    <option value="">كل الحالات</option>
    <option value="active" {{ request('status')=='active'?'selected':'' }}>نشط</option>
    <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>غير نشط</option>
    <option value="prospect" {{ request('status')=='prospect'?'selected':'' }}>محتمل</option>
    <option value="churned" {{ request('status')=='churned'?'selected':'' }}>مغادر</option>
  </select>
  <select name="sort" class="form-select">
    <option value="">ترتيب: الأحدث</option>
    <option value="name" {{ request('sort')=='name'?'selected':'' }}>ترتيب: الاسم</option>
    <option value="value" {{ request('sort')=='value'?'selected':'' }}>ترتيب: القيمة</option>
  </select>
  <button type="submit" class="btn btn-secondary">تصفية</button>
  @if(request()->hasAny(['search','status','sort']))<a href="{{ route('manager.customers.index') }}" class="btn btn-ghost">مسح</a>@endif
</div>
</form>
<div class="card">
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>العميل</th><th>الشركة</th><th>التواصل</th><th>الحالة</th><th>القيمة</th><th>المهام</th><th>معين لـ</th><th>الإجراءات</th></tr></thead>
      <tbody>
        @forelse($customers as $c)
        @php $statusAr=['active'=>'نشط','inactive'=>'غير نشط','prospect'=>'محتمل','churned'=>'مغادر']; $statusColors=['active'=>'green','inactive'=>'gray','prospect'=>'blue','churned'=>'red']; @endphp
        <tr>
          <td><div style="display:flex;align-items:center;gap:10px;flex-direction:row-reverse"><img src="{{ $c->avatar_url }}" class="user-avatar" style="width:34px;height:34px"><div style="text-align:right"><div class="td-primary">{{ $c->name }}</div>@if($c->industry)<div class="text-xs text-muted">{{ $c->industry }}</div>@endif</div></div></td>
          <td><span style="font-size:13px;color:var(--text-secondary)">{{ $c->company??'—' }}</span></td>
          <td>@if($c->email)<div style="font-size:12.5px;color:var(--text-secondary)">{{ $c->email }}</div>@endif @if($c->phone)<div style="font-size:12px;color:var(--text-muted)">{{ $c->phone }}</div>@endif</td>
          <td><span class="badge {{ $statusColors[$c->status]??'gray' }}">{{ $statusAr[$c->status]??$c->status }}</span></td>
          <td><span style="font-size:13px;color:var(--green);font-weight:700">${{ number_format($c->value,0) }}</span></td>
          <td><span class="badge blue">{{ $c->tasks_count }}</span></td>
          <td>@if($c->assignedTo)<div style="display:flex;align-items:center;gap:8px;flex-direction:row-reverse"><img src="{{ $c->assignedTo->avatar_url }}" class="user-avatar" style="width:24px;height:24px"><span style="font-size:12.5px;color:var(--text-secondary)">{{ $c->assignedTo->name }}</span></div>@else<span class="text-muted">—</span>@endif</td>
          <td><div style="display:flex;gap:6px"><a href="{{ route('manager.customers.show',$c) }}" class="btn btn-ghost btn-sm">عرض</a><a href="{{ route('manager.customers.edit',$c) }}" class="btn btn-ghost btn-sm">تعديل</a><form method="POST" action="{{ route('manager.customers.destroy',$c) }}" style="display:inline">@csrf @method('DELETE')<button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red)" data-confirm="حذف عميل {{ $c->name }}؟">حذف</button></form></div></td>
        </tr>
        @empty
        <tr><td colspan="8"><div class="empty-state"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5m-4 0h4"/></svg><h3>لا يوجد عملاء</h3><p><a href="{{ route('manager.customers.create') }}" style="color:var(--indigo-light)">أضف أول عميل</a></p></div></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($customers->hasPages())
  <div style="padding:14px 20px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
    <span class="text-sm text-muted">{{ $customers->total() }} عميل</span>
    <div class="pagination">
      @if($customers->onFirstPage())<span class="page-link disabled">›</span>@else<a class="page-link" href="{{ $customers->previousPageUrl() }}">›</a>@endif
      @foreach($customers->getUrlRange(max(1,$customers->currentPage()-2),min($customers->lastPage(),$customers->currentPage()+2)) as $page=>$url)<a class="page-link {{ $page==$customers->currentPage()?'active':'' }}" href="{{ $url }}">{{ $page }}</a>@endforeach
      @if($customers->hasMorePages())<a class="page-link" href="{{ $customers->nextPageUrl() }}">‹</a>@else<span class="page-link disabled">‹</span>@endif
    </div>
  </div>
  @endif
</div>
@endsection
