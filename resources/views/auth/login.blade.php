<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل الدخول — تاسك فلو</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-shell">

  {{-- اللوحة اليسرى --}}
  <div class="auth-side">
    <div style="position:relative;z-index:1;text-align:center;max-width:400px">
      <div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:48px">
        <div class="brand-icon" style="width:48px;height:48px;font-size:24px">⚡</div>
        <span class="brand-name" style="font-size:28px">تاسك فلو</span>
      </div>
      <h1 style="font-family:var(--font-heading);font-size:36px;font-weight:900;line-height:1.3;margin-bottom:18px;color:var(--text-primary)">
        إدارة الفريق،<br>
        <span style="background:linear-gradient(135deg,var(--indigo),#a78bfa);-webkit-background-clip:text;-webkit-text-fill-color:transparent">بذكاء واحتراف.</span>
      </h1>
      <p style="color:var(--text-muted);font-size:15px;line-height:1.8;margin-bottom:48px">
        أدِر المهام، تابع التقدم، تواصل مع فريقك، وأرضِ عملاءك — كل ذلك في مكان واحد.
      </p>
      <div style="display:flex;flex-direction:column;gap:14px">
        @foreach([
          ['⚡','تعيين المهام الفوري','وزّع المهام على فريقك وتابعها في الحال'],
          ['📊','تقارير متكاملة','تحليلات عميقة للمديرين وقادة الفرق'],
          ['💬','رسائل داخلية','تواصل في سياق المهام مباشرة']
        ] as $f)
        <div style="display:flex;align-items:center;gap:14px;background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.15);border-radius:12px;padding:14px 18px;text-align:right">
          <div style="flex:1">
            <div style="font-weight:700;font-size:14px;color:var(--text-primary)">{{ $f[1] }}</div>
            <div style="font-size:12px;color:var(--text-muted);margin-top:2px">{{ $f[2] }}</div>
          </div>
          <span style="font-size:22px">{{ $f[0] }}</span>
        </div>
        @endforeach
      </div>
    </div>
  </div>

  {{-- نموذج الدخول --}}
  <div class="auth-panel">
    <div class="auth-form-wrap">
      <h2 style="font-family:var(--font-heading);font-size:26px;font-weight:900;margin-bottom:6px">أهلاً بك</h2>
      <p style="color:var(--text-muted);font-size:14px;margin-bottom:32px">سجّل دخولك إلى تاسك فلو</p>

      @if($errors->any())
      <div class="alert error" style="margin-bottom:20px">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd"/></svg>
        {{ $errors->first() }}
      </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div style="display:flex;flex-direction:column;gap:18px">
          <div class="form-group">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}"
              placeholder="you@company.com" autocomplete="email" autofocus required>
          </div>
          <div class="form-group">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="password" class="form-control"
              placeholder="••••••••" autocomplete="current-password" required>
          </div>
          <div style="display:flex;align-items:center;gap:8px">
            <input type="checkbox" name="remember" id="remember" style="accent-color:var(--indigo);width:15px;height:15px">
            <label for="remember" style="font-size:13.5px;color:var(--text-secondary);cursor:pointer">تذكرني</label>
          </div>
          <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" style="width:17px;height:17px"><path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 0 1 5.25 2h5.5A2.25 2.25 0 0 1 13 4.25v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 0 0 .75-.75v-2a.75.75 0 0 1 1.5 0v2A2.25 2.25 0 0 1 10.75 18h-5.5A2.25 2.25 0 0 1 3 15.75V4.25Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M19 10a.75.75 0 0 0-.75-.75H8.704l1.048-.943a.75.75 0 1 0-1.004-1.114l-2.5 2.25a.75.75 0 0 0 0 1.114l2.5 2.25a.75.75 0 1 0 1.004-1.114l-1.048-.943h9.546A.75.75 0 0 0 19 10Z" clip-rule="evenodd"/></svg>
            تسجيل الدخول
          </button>
        </div>
      </form>

      <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--border)">
        <p style="font-size:12.5px;color:var(--text-muted);margin-bottom:12px;font-weight:700">حسابات تجريبية</p>
        <div style="display:flex;flex-direction:column;gap:8px">
          <div style="background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:12.5px;color:var(--text-secondary)">
            <strong style="color:var(--indigo-light)">مدير:</strong> manager@taskflow.com / password
          </div>
          <div style="background:var(--bg-elevated);border:1px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:12.5px;color:var(--text-secondary)">
            <strong style="color:var(--green)">موظف:</strong> alice@taskflow.com / password
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
