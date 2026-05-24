@extends('layouts.app')
@section('title', 'محادثة مع ' . $contact->name)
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
      @foreach($contacts as $c)
      @php
        $unread   = \App\Models\Message::where('sender_id',$c->id)->where('receiver_id',auth()->id())->where('is_read',false)->count();
        $isActive = $c->id === $contact->id;
      @endphp
      <a href="{{ route('messages.show', $c) }}"
        class="contact-item"
        data-name="{{ strtolower($c->name) }}"
        style="display:flex;align-items:center;gap:12px;padding:13px 18px;
          border-bottom:1px solid var(--border-light);text-decoration:none;
          background:{{ $isActive?'var(--indigo-dim)':($unread>0?'rgba(99,102,241,.06)':'transparent') }};
          border-left:{{ $isActive?'3px solid var(--indigo)':'3px solid transparent' }};
          flex-direction:row-reverse">
        <div style="position:relative;flex-shrink:0">
          <img src="{{ $c->avatar_url }}" class="user-avatar" style="width:40px;height:40px">
          <span style="position:absolute;bottom:-1px;left:-1px;width:11px;height:11px;border-radius:50%;
            background:{{ $c->is_active?'var(--green)':'var(--gray)' }};border:2px solid var(--bg-card)"></span>
        </div>
        <div style="flex:1;min-width:0;text-align:right">
          <div style="display:flex;align-items:center;justify-content:space-between;flex-direction:row-reverse">
            <span style="font-size:13.5px;font-weight:{{ ($unread>0||$isActive)?'700':'500' }};
              color:{{ $isActive?'var(--indigo-light)':'var(--text-primary)' }};
              white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $c->name }}</span>
            @if($unread>0 && !$isActive)
            <span style="background:var(--indigo);color:white;font-size:10px;font-weight:700;
              min-width:18px;height:18px;border-radius:50%;display:flex;align-items:center;
              justify-content:center;padding:0 4px;flex-shrink:0">{{ $unread }}</span>
            @endif
          </div>
          <div style="font-size:11.5px;color:var(--text-muted);margin-top:2px">
            {{ $c->position ?? ($c->role==='manager'?'مدير':'موظف') }}
          </div>
        </div>
      </a>
      @endforeach
    </div>
  </div>

  {{-- منطقة المحادثة --}}
  <div style="display:flex;flex-direction:column;overflow:hidden">

    {{-- رأس المحادثة --}}
    <div style="padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:14px;flex-shrink:0;background:var(--bg-surface);flex-direction:row-reverse">
      <div style="position:relative">
        <img src="{{ $contact->avatar_url }}" class="user-avatar" style="width:42px;height:42px">
        <span style="position:absolute;bottom:0;left:0;width:12px;height:12px;border-radius:50%;
          background:{{ $contact->is_active?'var(--green)':'var(--gray)' }};
          border:2px solid var(--bg-surface)"></span>
      </div>
      <div style="flex:1;text-align:right">
        <div style="font-size:14px;font-weight:700;color:var(--text-primary)">{{ $contact->name }}</div>
        <div style="font-size:12px;color:var(--text-muted)">
          {{ $contact->position ?? ($contact->isManager()?'مدير':'موظف') }}
          @if($contact->department) · {{ $contact->department }} @endif
        </div>
      </div>
      @if(!$contact->isManager())
      <a href="{{ route('manager.employees.show', $contact) }}" class="btn btn-ghost btn-sm">ملف الموظف ←</a>
      @endif
    </div>

    {{-- الرسائل --}}
    <div id="messagesContainer" style="flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:16px">

      @if($messages->isEmpty())
      <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;gap:12px;color:var(--text-muted)">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:48px;height:48px;opacity:.3"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.625 9.75a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 0 1 .778-.332 48.294 48.294 0 0 0 5.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"/></svg>
        <p style="font-size:13.5px">لم تبدأ المحادثة بعد. ابعث رسالتك الأولى!</p>
      </div>
      @else
      @php $lastDate = null; @endphp
      @foreach($messages as $msg)
        @php
          $msgDate = $msg->created_at->format('Y-m-d');
          $isMine  = $msg->sender_id === auth()->id();
        @endphp

        {{-- فاصل التاريخ --}}
        @if($msgDate !== $lastDate)
        <div style="display:flex;align-items:center;gap:12px;margin:4px 0">
          <div style="flex:1;height:1px;background:var(--border-light)"></div>
          <span style="font-size:11px;color:var(--text-muted);white-space:nowrap;padding:0 4px">
            {{ $msg->created_at->isToday() ? 'اليوم' : ($msg->created_at->isYesterday() ? 'أمس' : $msg->created_at->format('d/m/Y')) }}
          </span>
          <div style="flex:1;height:1px;background:var(--border-light)"></div>
        </div>
        @php $lastDate = $msgDate; @endphp
        @endif

        <div class="message-row {{ $isMine ? 'mine' : 'theirs' }}">
          @if(!$isMine)
          <img src="{{ $msg->sender->avatar_url }}" class="user-avatar" style="width:30px;height:30px;flex-shrink:0">
          @endif
          <div>
            @if($msg->task)
            <div style="font-size:11px;color:var(--indigo-light);margin-bottom:4px;{{ $isMine?'text-align:left':'text-align:right' }}">
              بخصوص: <a href="#" style="color:var(--indigo-light);text-decoration:underline">{{ $msg->task->title }}</a>
            </div>
            @endif
            <div class="message-bubble">{{ $msg->body }}</div>
            <div class="message-time">{{ $msg->created_at->format('g:i A') }}</div>
          </div>
          @if($isMine)
          <img src="{{ auth()->user()->avatar_url }}" class="user-avatar" style="width:30px;height:30px;flex-shrink:0">
          @endif
        </div>
      @endforeach
      @endif
    </div>

    {{-- صندوق الكتابة --}}
    <div style="padding:14px 18px;border-top:1px solid var(--border);background:var(--bg-surface);flex-shrink:0">
      <form method="POST" action="{{ route('messages.store', $contact) }}" id="msgForm">
        @csrf
        <div style="display:flex;gap:10px;align-items:flex-end">
          <textarea name="body" id="msgBody" class="form-control"
            rows="1" placeholder="اكتب رسالة…" required
            style="resize:none;min-height:42px;max-height:120px;line-height:1.6;overflow-y:auto"
            onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();document.getElementById('msgForm').submit();}"
            oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,120)+'px'"></textarea>
          <button type="submit" class="btn btn-primary" style="height:42px;padding:0 16px;flex-shrink:0">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width:17px;height:17px"><path d="M3.105 2.288a.75.75 0 0 0-.826.95l1.414 4.926A1.5 1.5 0 0 0 5.135 9.25h6.115a.75.75 0 0 1 0 1.5H5.135a1.5 1.5 0 0 0-1.442 1.086l-1.414 4.926a.75.75 0 0 0 .826.95 28.897 28.897 0 0 0 15.293-7.154.75.75 0 0 0 0-1.115A28.897 28.897 0 0 0 3.105 2.288Z"/></svg>
          </button>
        </div>
        <p style="font-size:11px;color:var(--text-muted);margin-top:6px">اضغط Enter للإرسال · Shift+Enter لسطر جديد</p>
      </form>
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
const mc = document.getElementById('messagesContainer');
if (mc) mc.scrollTop = mc.scrollHeight;
</script>
@endpush

<style>
@media(max-width:640px){
  .msg-shell { grid-template-columns:1fr!important; }
  .msg-shell > div:first-child { display:none!important; }
}
</style>
@endsection
