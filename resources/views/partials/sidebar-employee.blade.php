@php $route = request()->route()?->getName(); @endphp

{{-- ✅ مرئي: الرئيسية --}}
<div class="nav-section-label">الرئيسية</div>
<a href="{{ route('employee.dashboard') }}"
   class="nav-item {{ str_starts_with($route,'employee.dashboard')?'active':'' }}">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M3 10a.75.75 0 0 1 .75-.75h12.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 10ZM3 6a.75.75 0 0 1 .75-.75h12.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 6Zm0 8a.75.75 0 0 1 .75-.75h12.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 14Z"/></svg>
  لوحة التحكم
</a>

{{-- ✅ مرئي: المهام --}}
<div class="nav-section-label">مهامي</div>
<a href="{{ route('employee.tasks.index') }}"
   class="nav-item {{ str_starts_with($route,'employee.tasks')?'active':'' }}">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M6 4.75A.75.75 0 0 1 6.75 4h10.5a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 4.75ZM6 10a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 10Zm0 5.25a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H6.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd"/></svg>
  مهامي
  @php $overdue = auth()->user()->assignedTasks()->overdue()->count(); @endphp
  @if($overdue > 0)<span class="nav-badge">{{ $overdue }}</span>@endif
</a>

{{-- 🔒 مخفي مؤقتاً: قسم التواصل (الرسائل + الإشعارات) --}}
<div class="nav-section-comms">
  <div class="nav-section-label">التواصل</div>

  <a href="{{ route('messages.index') }}"
     class="nav-item {{ str_starts_with($route,'messages')?'active':'' }}">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M3.505 2.365A41.369 41.369 0 0 1 9 2c1.863 0 3.697.124 5.495.365 1.247.167 2.18 1.108 2.435 2.268a4.45 4.45 0 0 0-.577-.069 43.141 43.141 0 0 0-4.706 0C9.229 4.696 7.5 6.727 7.5 8.998v2.24c0 1.413.67 2.735 1.76 3.562l-2.98 2.98A.75.75 0 0 1 5 17.25v-3.443c-.501-.048-1-.106-1.495-.172C2.033 13.438 1 12.162 1 10.72V5.28c0-1.441 1.033-2.717 2.505-2.914Z"/></svg>
    الرسائل
    @php $unread = auth()->user()->unread_messages_count; @endphp
    @if($unread > 0)<span class="nav-badge">{{ $unread }}</span>@endif
  </a>

  <a href="{{ route('notifications.index') }}"
     class="nav-item {{ str_starts_with($route,'notifications')?'active':'' }}">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 8a6 6 0 1 1 12 0c0 1.887.454 3.665 1.257 5.234a.75.75 0 0 1-.515 1.076 32.91 32.91 0 0 1-3.256.508 3.5 3.5 0 0 1-6.972 0 32.903 32.903 0 0 1-3.256-.508.75.75 0 0 1-.515-1.076A11.448 11.448 0 0 0 4 8Zm6 7c-.655 0-1.305-.02-1.95-.057A2 2 0 0 0 12 15H10Z" clip-rule="evenodd"/></svg>
    الإشعارات
    @php $unreadN = auth()->user()->unreadNotifications()->count(); @endphp
    @if($unreadN > 0)<span class="nav-badge">{{ $unreadN }}</span>@endif
  </a>
</div>
