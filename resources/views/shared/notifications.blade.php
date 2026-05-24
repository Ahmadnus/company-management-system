@extends('layouts.app')
@section('title', 'الإشعارات')
@section('page-title', 'الإشعارات')

@section('content')
<div class="page-header">
  <div class="page-header-left">
    <h1 class="page-heading">الإشعارات</h1>
    <p class="page-subheading">ابقَ على اطلاع بكل تحديثات المهام والرسائل</p>
  </div>
  @if(auth()->user()->unreadNotifications()->count() > 0)
  <form method="POST" action="{{ route('notifications.read-all') }}">
    @csrf
    <button type="submit" class="btn btn-secondary">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/></svg>
      تعليم الكل كمقروء
    </button>
  </form>
  @endif
</div>

{{-- تبويبات الفلتر --}}
@php
  $filter    = request('filter', 'all');
  $unreadCnt = auth()->user()->unreadNotifications()->count();
  $allCnt    = auth()->user()->notifications()->count();
@endphp
<div class="tabs" style="margin-bottom:20px">
  @foreach([
    ['all',              'الكل',         $allCnt],
    ['unread',           'غير مقروء',    $unreadCnt],
    ['task_assigned',    'مهام معينة',   null],
    ['task_updated',     'تحديثات',      null],
    ['message_received', 'رسائل',        null],
  ] as [$val, $lbl, $cnt])
  <a href="{{ route('notifications.index') }}?filter={{ $val }}"
    class="tab {{ $filter===$val?'active':'' }}"
    style="text-decoration:none;display:flex;align-items:center;gap:6px">
    {{ $lbl }}
    @if($cnt !== null && $cnt > 0)
    <span style="background:{{ $filter===$val?'var(--indigo)':'var(--bg-elevated)' }};
      color:{{ $filter===$val?'white':'var(--text-muted)' }};
      font-size:10px;font-weight:700;padding:1px 6px;border-radius:9999px">{{ $cnt }}</span>
    @endif
  </a>
  @endforeach
</div>

@php
$typeConfig = [
  'task_assigned'    => ['icon'=>'📋','col'=>'indigo','bg'=>'var(--indigo-dim)'],
  'task_updated'     => ['icon'=>'🔄','col'=>'amber', 'bg'=>'var(--amber-dim)'],
  'task_approved'    => ['icon'=>'✅','col'=>'green', 'bg'=>'var(--green-dim)'],
  'task_rejected'    => ['icon'=>'❌','col'=>'red',   'bg'=>'var(--red-dim)'],
  'message_received' => ['icon'=>'💬','col'=>'blue',  'bg'=>'var(--blue-dim)'],
  'default'          => ['icon'=>'🔔','col'=>'gray',  'bg'=>'var(--gray-dim)'],
];
@endphp

<div class="card">

  @if($notifications->isEmpty())
  <div class="empty-state" style="padding:80px 24px">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
    </svg>
    <h3>لا توجد إشعارات</h3>
    <p>أنت على اطلاع بكل شيء! سنخبرك فور حدوث أي تحديث.</p>
  </div>
  @else

  @foreach($notifications as $notif)
  @php $cfg = $typeConfig[$notif->type] ?? $typeConfig['default']; @endphp
  <div style="display:flex;align-items:flex-start;gap:14px;padding:16px 20px;
    border-bottom:1px solid var(--border-light);
    background:{{ !$notif->is_read?'var(--indigo-dim)':'transparent' }};
    transition:background .15s;cursor:pointer;flex-direction:row-reverse"
    onclick="window.location='{{ route('notifications.read', $notif) }}';"
    onmouseover="this.style.background='var(--bg-hover)'"
    onmouseout="this.style.background='{{ !$notif->is_read?'var(--indigo-dim)':'transparent' }}'">

    {{-- أيقونة النوع --}}
    <div style="width:42px;height:42px;border-radius:var(--radius-md);
      background:{{ $cfg['bg'] }};
      display:flex;align-items:center;justify-content:center;
      font-size:18px;flex-shrink:0;margin-top:1px">
      {{ $cfg['icon'] }}
    </div>

    {{-- المحتوى --}}
    <div style="flex:1;min-width:0;text-align:right">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-direction:row-reverse">
        <div style="font-size:14px;font-weight:{{ !$notif->is_read?'700':'500' }};
          color:var(--text-primary);line-height:1.4">
          {{ $notif->title }}
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-shrink:0">
          @if(!$notif->is_read)
          <span style="width:8px;height:8px;border-radius:50%;background:var(--indigo);flex-shrink:0"></span>
          @endif
          <span style="font-size:11.5px;color:var(--text-muted);white-space:nowrap">
            {{ $notif->created_at->diffForHumans() }}
          </span>
        </div>
      </div>

      @if($notif->body)
      <p style="font-size:13px;color:var(--text-secondary);margin-top:3px;line-height:1.5">
        {{ $notif->body }}
      </p>
      @endif

      <div style="display:flex;align-items:center;gap:14px;margin-top:7px;flex-direction:row-reverse">
        @if($notif->link)
        <a href="{{ route('notifications.read', $notif) }}"
          style="font-size:12.5px;color:var(--indigo-light);font-weight:600"
          onclick="event.stopPropagation()">
          عرض ←
        </a>
        @endif
        @if(!$notif->is_read)
        <form method="POST" action="{{ route('notifications.read', $notif) }}" style="display:inline" onclick="event.stopPropagation()">
          @csrf
          <button type="submit" style="font-size:12.5px;color:var(--text-muted);background:none;border:none;cursor:pointer;padding:0">
            تعليم كمقروء
          </button>
        </form>
        @else
        <span style="font-size:12px;color:var(--text-muted)">
          قُرئ {{ $notif->read_at ? $notif->read_at->format('d/m/Y g:i A') : '' }}
        </span>
        @endif
      </div>
    </div>

  </div>
  @endforeach

  @endif

  {{-- ترقيم الصفحات --}}
  @if($notifications->hasPages())
  <div style="padding:14px 20px;display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--border)">
    <span class="text-sm text-muted">{{ $notifications->total() }} إشعار</span>
    <div class="pagination">
      @if($notifications->onFirstPage())
        <span class="page-link disabled">›</span>
      @else
        <a class="page-link" href="{{ $notifications->previousPageUrl() }}">›</a>
      @endif
      @foreach($notifications->getUrlRange(max(1,$notifications->currentPage()-2), min($notifications->lastPage(),$notifications->currentPage()+2)) as $page => $url)
        <a class="page-link {{ $page==$notifications->currentPage()?'active':'' }}" href="{{ $url }}">{{ $page }}</a>
      @endforeach
      @if($notifications->hasMorePages())
        <a class="page-link" href="{{ $notifications->nextPageUrl() }}">‹</a>
      @else
        <span class="page-link disabled">‹</span>
      @endif
    </div>
  </div>
  @endif

</div>
@endsection
