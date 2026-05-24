@extends('layouts.app')
@section('title',$customer->name)
@section('page-title','تفاصيل العميل')
@section('content')
<div class="breadcrumb"><a href="{{ route('manager.customers.index') }}">العملاء</a><span class="breadcrumb-sep">›</span><span class="breadcrumb-current">{{ $customer->name }}</span></div>
@php $statusAr=['active'=>'نشط','inactive'=>'غير نشط','prospect'=>'محتمل','churned'=>'مغادر']; $statusColors=['active'=>'green','inactive'=>'gray','prospect'=>'blue','churned'=>'red']; @endphp
<div class="page-header">
  <div style="display:flex;align-items:center;gap:16px;flex-direction:row-reverse">
    <img src="{{ $customer->avatar_url }}" class="user-avatar" style="width:56px;height:56px;border:3px solid var(--border)">
    <div style="text-align:right">
      <h1 class="page-heading">{{ $customer->name }}</h1>
      <div style="display:flex;gap:8px;margin-top:4px;flex-wrap:wrap">
        @if($customer->company)<span style="font-size:13px;color:var(--text-muted)">{{ $customer->company }}</span>@endif
        <span class="badge {{ $statusColors[$customer->status]??'gray' }}">{{ $statusAr[$customer->status]??$customer->status }}</span>
      </div>
    </div>
  </div>
  <div class="page-header-right">
    <a href="{{ route('manager.customers.edit',$customer) }}" class="btn btn-secondary">تعديل</a>
    <form method="POST" action="{{ route('manager.customers.destroy',$customer) }}" style="display:inline">@csrf @method('DELETE')<button type="submit" class="btn btn-danger" data-confirm="حذف العميل {{ $customer->name }}؟">حذف</button></form>
  </div>
</div>

<div class="detail-grid">
<div style="display:flex;flex-direction:column;gap:20px">
  <div class="card">
    <div class="card-header"><h3 class="card-title">المهام المرتبطة ({{ $customer->tasks->count() }})</h3><a href="{{ route('manager.tasks.create') }}?customer_id={{ $customer->id }}" class="btn btn-ghost btn-sm">+ مهمة جديدة</a></div>
    @if($customer->tasks->count())
    <div class="table-wrap"><table class="data-table"><thead><tr><th>العنوان</th><th>الحالة</th><th>الأولوية</th><th>الاستحقاق</th></tr></thead><tbody>
      @foreach($customer->tasks as $task)
      <tr>
        <td><a href="{{ route('manager.tasks.show',$task) }}" style="color:var(--indigo-light)">{{ $task->title }}</a></td>
        <td><span class="badge {{ $task->status_color }}">{{ $task->status_label }}</span></td>
        <td><span class="badge {{ $task->priority_color }}">{{ $task->priority_label }}</span></td>
        <td style="font-size:13px;color:{{ $task->is_overdue?'var(--red)':'var(--text-secondary)' }}">{{ $task->due_date?->format('d/m/Y')??'—' }}</td>
      </tr>
      @endforeach
    </tbody></table></div>
    @else<div class="empty-state" style="padding:28px"><p style="font-size:13px">لا توجد مهام مرتبطة بهذا العميل.</p></div>@endif
  </div>

  <div class="card">
    <div class="card-header"><h3 class="card-title">الملاحظات الخاصة ({{ $customer->notes->count() }})</h3></div>
    <div class="card-body" style="display:flex;flex-direction:column;gap:12px">
      @foreach($customer->notes as $note)
      <div style="background:var(--bg-elevated);border:1px solid var(--border-light);border-radius:var(--radius-md);padding:14px 16px">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px">
          <form method="POST" action="{{ route('manager.customers.notes.destroy',[$customer,$note]) }}">@csrf @method('DELETE')<button type="submit" class="btn btn-ghost btn-sm" style="padding:2px 6px;color:var(--text-muted)" data-confirm="حذف الملاحظة؟">✕</button></form>
          <div style="text-align:right">
            @if($note->title)<div style="font-size:13.5px;font-weight:600;color:var(--text-primary)">{{ $note->title }}</div>@endif
            <div style="font-size:11px;color:var(--text-muted)">{{ $note->user->name }} · {{ $note->created_at->diffForHumans() }}</div>
          </div>
        </div>
        <p style="font-size:13.5px;color:var(--text-secondary);line-height:1.6;text-align:right">{{ $note->body }}</p>
      </div>
      @endforeach
      <form method="POST" action="{{ route('manager.customers.notes.store',$customer) }}">
        @csrf
        <div class="form-group" style="margin-bottom:10px">
          <input type="text" name="title" class="form-control" placeholder="عنوان الملاحظة (اختياري)" style="margin-bottom:8px">
          <textarea name="body" class="form-control" rows="3" placeholder="اكتب ملاحظة خاصة عن هذا العميل…" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">إضافة ملاحظة</button>
      </form>
    </div>
  </div>
</div>

<div style="display:flex;flex-direction:column;gap:18px">
  <div class="card">
    <div class="card-header"><h3 class="card-title">معلومات التواصل</h3></div>
    <div class="card-body">
      <div class="detail-meta-list">
        @if($customer->email)<div class="detail-meta-item"><span class="detail-meta-label">البريد</span><a href="mailto:{{ $customer->email }}" style="color:var(--indigo-light);font-size:13.5px">{{ $customer->email }}</a></div>@endif
        @if($customer->phone)<div class="detail-meta-item"><span class="detail-meta-label">الهاتف</span><span class="detail-meta-value">{{ $customer->phone }}</span></div>@endif
        @if($customer->industry)<div class="detail-meta-item"><span class="detail-meta-label">القطاع</span><span class="detail-meta-value">{{ $customer->industry }}</span></div>@endif
        @if($customer->city||$customer->country)<div class="detail-meta-item"><span class="detail-meta-label">الموقع</span><span class="detail-meta-value">{{ implode(', ',array_filter([$customer->city,$customer->country])) }}</span></div>@endif
        @if($customer->source)<div class="detail-meta-item"><span class="detail-meta-label">المصدر</span><span class="detail-meta-value">{{ $customer->source }}</span></div>@endif
        <div class="detail-meta-item"><span class="detail-meta-label">القيمة</span><span class="detail-meta-value" style="color:var(--green);font-weight:700">${{ number_format($customer->value,0) }}</span></div>
        @if($customer->assignedTo)<div class="detail-meta-item"><span class="detail-meta-label">معين لـ</span><div style="display:flex;align-items:center;gap:8px;flex-direction:row-reverse"><img src="{{ $customer->assignedTo->avatar_url }}" class="user-avatar" style="width:22px;height:22px"><span class="detail-meta-value">{{ $customer->assignedTo->name }}</span></div></div>@endif
        <div class="detail-meta-item"><span class="detail-meta-label">تاريخ الإضافة</span><span class="detail-meta-value">{{ $customer->created_at->format('d/m/Y') }}</span></div>
      </div>
    </div>
  </div>
</div>
</div>
@endsection
