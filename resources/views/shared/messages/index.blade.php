@extends('layouts.app')
@section('title', 'الرسائل')
@section('page-title', 'الرسائل')

@section('content')
<div style="display:grid;grid-template-columns:290px 1fr;gap:0;
  height:calc(100vh - 120px);min-height:520px;
  background:var(--bg-card);border:1px solid var(--border);
  border-radius:var(--radius-lg);overflow:hidden" class="msg-shell">

  {{-- قائمة جهات الاتصال --}}
  <div style="border-left:1px solid var(--border);display:flex;flex-direction:column;overflow:hidden">

    <div style="padding:16px 18px;border-bottom:1px solid var(--border);flex-shrink:0">
      <h3 style="font-family:var(--font-heading);font-size:15px;font-weight:800;margin-bottom:10px;text-align:right">
        {{ auth()->user()->isManager() ? 'الفريق' : 'المدير' }}
      </h3>
      <div style="display:flex;align-items:center;gap:8px;background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--radius-full);padding:6px 12px;flex-direction:row-reverse">
        <input type="text" placeholder="ابحث…" id="contactSearch"
          style="background:none;border:none;outline:none;color:var(--text-primary);font-size:13px;width:100%;text-align:right"
          oninput="filterContacts(this.value)">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width:14px;height:14px;color:var(--text-muted);flex-shrink:0"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd"/></svg>
      </div>
    </div>

    <div style="flex:1;overflow-y:auto" id="contactList">
      @forelse($contacts as $contact)
      @php
        $unread = \App\Models\Message::where('sender_id', $contact->id)
                    ->where('receiver_id', auth()->id())
                    ->where('is_read', false)->count();
      @endphp
      <a href="{{ route('messages.show', $contact) }}"
        class="contact-item"
        data-name="{{ strtolower($contact->name) }}"
        style="display:flex;align-items:center;gap:12px;padding:13px 18px;
          border-bottom:1px solid var(--border-light);text-decoration:none;
          background:{{ $unread>0?'var(--indigo-dim)':'transparent' }};
          flex-direction:row-reverse">
        <div style="position:relative;flex-shrink:0">
          <img src="{{ $contact->avatar_url }}" class="user-avatar" style="width:40px;height:40px">
          <span style="position:absolute;bottom:-1px;left:-1px;width:11px;height:11px;border-radius:50%;
            background:{{ $contact->is_active?'var(--green)':'var(--gray)' }};
            border:2px solid var(--bg-card)"></span>
        </div>
        <div style="flex:1;min-width:0;text-align:right">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;flex-direction:row-reverse">
            <span style="font-size:13.5px;font-weight:{{ $unread>0?'700':'500' }};
              color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
              {{ $contact->name }}
            </span>
            @if($unread>0)
            <span style="background:var(--indigo);color:white;font-size:10px;font-weight:700;
              min-width:18px;height:18px;border-radius:50%;display:flex;align-items:center;
              justify-content:center;padding:0 4px;flex-shrink:0">{{ $unread }}</span>
            @endif
          </div>
          <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px">
            {{ $contact->position ?? ($contact->role==='manager' ? 'مدير' : 'موظف') }}
          </div>
        </div>
      </a>
      @empty
      <div class="empty-state" style="padding:40px 20px">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 0 0-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 0 1 5.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 0 1 9.288 0"/></svg>
        <h3 style="font-size:13px">لا يوجد جهات اتصال</h3>
      </div>
      @endforelse
    </div>
  </div>

  {{-- منطقة الترحيب --}}
  <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;color:var(--text-muted)">
    <div style="width:80px;height:80px;border-radius:50%;background:var(--indigo-dim);display:flex;align-items:center;justify-content:center">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width:40px;height:40px;color:var(--indigo-light)"><path d="M4.913 2.658c2.075-.27 4.19-.408 6.337-.408 2.147 0 4.262.139 6.337.408 1.922.25 3.291 1.861 3.405 3.727a4.403 4.403 0 0 0-1.032-.211 50.89 50.89 0 0 0-8.42 0c-2.358.196-4.04 2.19-4.04 4.434v4.286a4.47 4.47 0 0 0 2.433 3.984L7.28 21.53A.75.75 0 0 1 6 21v-4.03a48.527 48.527 0 0 1-1.087-.128C2.905 16.58 1.5 14.833 1.5 12.862V6.638c0-1.97 1.405-3.718 3.413-3.979Z"/><path d="M15.75 7.5c-1.376 0-2.739.057-4.086.169C10.124 7.797 9 9.103 9 10.609v4.285c0 1.507 1.128 2.814 2.67 2.94 1.243.102 2.5.157 3.768.165l2.782 2.781a.75.75 0 0 0 1.28-.53v-2.39l.33-.026c1.542-.125 2.67-1.433 2.67-2.94v-4.286c0-1.505-1.125-2.811-2.664-2.94A49.392 49.392 0 0 0 15.75 7.5Z"/></svg>
    </div>
    <div style="text-align:center">
      <h3 style="font-size:16px;font-weight:700;color:var(--text-secondary);margin-bottom:6px">اختر محادثة</h3>
      <p style="font-size:13px">اختر شخصاً من القائمة لبدء المراسلة</p>
    </div>
  </div>

</div>

@push('scripts')
<script>
function filterContacts(q) {
  document.querySelectorAll('#contactList .contact-item').forEach(el => {
    el.style.display = el.dataset.name.includes(q.toLowerCase()) ? '' : 'none';
  });
}
</script>
@endpush

<style>
@media(max-width:640px){
  .msg-shell { grid-template-columns:1fr!important; }
  .msg-shell > div:last-child { display:none!important; }
}
</style>
@endsection
