@php $route = request()->route()?->getName(); @endphp

{{-- ✅ مرئي: الرئيسية --}}
<div class="nav-section-label">الرئيسية</div>
<a href="{{ route('manager.dashboard') }}"
   class="nav-item {{ str_starts_with($route,'manager.dashboard')?'active':'' }}">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M3 10a.75.75 0 0 1 .75-.75h12.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 10ZM3 6a.75.75 0 0 1 .75-.75h12.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 6Zm0 8a.75.75 0 0 1 .75-.75h12.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 14Z"/></svg>
  لوحة التحكم
</a>

{{-- ✅ مرئي: العمل (المهام + الموظفون + العملاء) --}}
<div class="nav-section-label">العمل</div>

<a href="{{ route('manager.tasks.index') }}"
   class="nav-item {{ str_starts_with($route,'manager.tasks')?'active':'' }}">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M6 4.75A.75.75 0 0 1 6.75 4h10.5a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 4.75ZM6 10a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 10Zm0 5.25a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H6.75a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd"/></svg>
  المهام
  @php $pending = \App\Models\Task::where('status','under_review')->count(); @endphp
  @if($pending > 0)<span class="nav-badge">{{ $pending }}</span>@endif
</a>

<a href="{{ route('manager.employees.index') }}"
   class="nav-item {{ str_starts_with($route,'manager.employees')?'active':'' }}">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M7 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM14.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM14.5 16h-.106c.07-.297.088-.611.048-.933a7.47 7.47 0 0 0-1.588-3.755 4.502 4.502 0 0 1 5.874 2.636.818.818 0 0 1-.36.98A7.465 7.465 0 0 1 14.5 16Z"/></svg>
  الموظفون
</a>

<a href="{{ route('manager.subscriptions.index') }}"
   class="nav-item {{ str_starts_with($route,'manager.subscriptions')?'active':'' }}">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.5 2A2.5 2.5 0 0 0 2 4.5v3.879a2.5 2.5 0 0 0 .732 1.767l7.5 7.5a2.5 2.5 0 0 0 3.536 0l3.878-3.878a2.5 2.5 0 0 0 0-3.536l-7.5-7.5A2.5 2.5 0 0 0 8.38 2H4.5ZM5 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
  الاشتراكات
  @php $expiring = \App\Models\CustomerSubscription::expiringSoon(30)->count(); @endphp
  @if($expiring > 0)<span class="nav-badge">{{ $expiring }}</span>@endif
</a>

<a href="{{ route('manager.services.index') }}"
   class="nav-item {{ str_starts_with($route,'manager.services')?'active':'' }}">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M6.28 5.22a.75.75 0 0 1 0 1.06L2.56 10l3.72 3.72a.75.75 0 0 1-1.06 1.06L.97 10.53a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.06 0Zm7.44 0a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L17.44 10l-3.72-3.72a.75.75 0 0 1 0-1.06ZM11.377 2.011a.75.75 0 0 1 .612.867l-2.5 14.5a.75.75 0 0 1-1.478-.255l2.5-14.5a.75.75 0 0 1 .866-.612Z" clip-rule="evenodd"/></svg>
  الخدمات
</a>

<a href="{{ route('manager.customers.index') }}"
   class="nav-item {{ str_starts_with($route,'manager.customers')?'active':'' }}">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4 16.5v-13h-.25a.75.75 0 0 1 0-1.5h12.5a.75.75 0 0 1 0 1.5H16v13h.25a.75.75 0 0 1 0 1.5h-3.5a.75.75 0 0 1-.75-.75v-2.5a.75.75 0 0 0-.75-.75h-2.5a.75.75 0 0 0-.75.75v2.5a.75.75 0 0 1-.75.75h-3.5a.75.75 0 0 1 0-1.5H4Z" clip-rule="evenodd"/></svg>
  العملاء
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

{{-- 🔒 مخفي مؤقتاً: قسم التحليلات (التقارير) --}}
<div class="nav-section-analytics">
  <div class="nav-section-label">التحليلات</div>

  <a href="{{ route('manager.reports') }}"
     class="nav-item {{ str_starts_with($route,'manager.reports')?'active':'' }}">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M15.5 2A1.5 1.5 0 0 0 14 3.5v13a1.5 1.5 0 0 0 3 0v-13A1.5 1.5 0 0 0 15.5 2ZM9.5 6A1.5 1.5 0 0 0 8 7.5v9a1.5 1.5 0 0 0 3 0v-9A1.5 1.5 0 0 0 9.5 6ZM3.5 10A1.5 1.5 0 0 0 2 11.5v5a1.5 1.5 0 0 0 3 0v-5A1.5 1.5 0 0 0 3.5 10Z"/></svg>
    التقارير
  </a>
</div>
