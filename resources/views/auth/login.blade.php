<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>دخول الإدارة — Your Car</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<style>
body{margin:0;background:#0d1017;color:#eef2ff;font-family:'Cairo',system-ui,Tahoma,sans-serif;display:grid;place-items:center;min-height:100vh;padding:20px}
.card{width:100%;max-width:380px;background:#171d2b;border:1px solid #26304a;border-radius:18px;padding:24px}
.brand{display:flex;align-items:center;gap:10px;font-weight:900;font-size:20px;margin-bottom:6px}
.dot{width:34px;height:34px;border-radius:10px;background:linear-gradient(140deg,#ffc233,#ff8a00);display:grid;place-items:center;color:#161616}
label{display:block;font-size:13px;color:#9aa6c4;margin:14px 0 6px;font-weight:600}
input{width:100%;box-sizing:border-box;padding:12px 14px;border-radius:12px;background:#131824;border:1px solid #26304a;color:#eef2ff;font-family:inherit;font-size:15px}
input:focus{outline:none;border-color:#ffc233}
button{width:100%;margin-top:18px;padding:13px;border:0;border-radius:12px;background:linear-gradient(140deg,#ffc233,#ffb000);color:#181818;font-weight:900;font-size:15px;font-family:inherit;cursor:pointer}
.err{background:#43141a;border:1px solid #7c2632;color:#ffd7db;padding:10px 12px;border-radius:10px;margin-top:14px;font-size:13.5px}
.mut{color:#9aa6c4;font-size:12.5px;margin-top:14px}
</style>
</head>
<body>
<div class="card">
  <div class="brand"><span class="dot">🚗</span> Your Car</div>
  <div class="mut" style="margin:0">دخول لوحة التحكم</div>
  <form method="POST" action="{{ route('login.attempt') }}">
    @csrf
    <label>رقم الموبايل</label>
    <input name="phone" value="{{ old('phone') }}" inputmode="tel" placeholder="01xxxxxxxxx" autofocus>
    <label>كلمة المرور</label>
    <input name="password" type="password" placeholder="••••••">
    <button type="submit">دخول</button>
    @error('phone')<div class="err">{{ $message }}</div>@enderror
  </form>
  <div class="mut">الحساب الافتراضي بيتعمل من متغيرات البيئة ADMIN_PHONE و ADMIN_PASS.</div>
</div>
</body>
</html>
