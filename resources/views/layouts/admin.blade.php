<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'لوحة التحكم') — Your Car</title>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#0d1017;--bg2:#131824;--card:#171d2b;--card2:#1e2536;--line:#26304a;
  --txt:#eef2ff;--mut:#9aa6c4;--acc:#ffc233;--acc2:#ffb000;--green:#22c98a;
  --red:#ff5d6c;--blue:#4d8dff;--rad:16px;
}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--txt);font-family:'Cairo',system-ui,Tahoma,sans-serif;font-size:15px;line-height:1.6}
a{color:var(--acc);text-decoration:none}
h1,h2,h3{margin:0 0 12px;font-weight:800;line-height:1.3}
h1{font-size:22px}h2{font-size:19px}h3{font-size:16px}
.mut{color:var(--mut)}.sm{font-size:13px}.xs{font-size:11.5px}.center{text-align:center}
.row{display:flex;gap:10px;align-items:center}.between{justify-content:space-between}.grow{flex:1}.wrap{flex-wrap:wrap}
.topbar{position:sticky;top:0;z-index:50;background:rgba(13,16,23,.94);border-bottom:1px solid var(--line);padding:12px 18px;display:flex;align-items:center;justify-content:space-between}
.brand{display:flex;align-items:center;gap:9px;font-weight:900;font-size:17px}
.brand .dot{width:30px;height:30px;border-radius:9px;background:linear-gradient(140deg,var(--acc),#ff8a00);display:grid;place-items:center;color:#161616}
.shell{max-width:1400px;margin:0 auto;padding:18px;display:grid;grid-template-columns:210px 1fr;gap:18px;align-items:start}
@media(max-width:900px){.shell{grid-template-columns:1fr}.sidebar{flex-direction:row;overflow-x:auto;position:static}}
.sidebar{display:flex;flex-direction:column;gap:6px;position:sticky;top:78px}
.sidebar a{padding:11px 14px;border-radius:12px;color:var(--mut);font-weight:700;background:transparent}
.sidebar a.on,.sidebar a:hover{background:var(--card2);color:var(--acc)}
.card{background:var(--card);border:1px solid var(--line);border-radius:var(--rad);padding:16px;margin-bottom:14px}
.grid{display:grid;gap:12px}
.g2{grid-template-columns:repeat(2,1fr)}.g3{grid-template-columns:repeat(3,1fr)}.g4{grid-template-columns:repeat(4,1fr)}
@media(max-width:760px){.g3,.g4{grid-template-columns:repeat(2,1fr)}}
.stat{background:var(--card);border:1px solid var(--line);border-radius:var(--rad);padding:14px}
.stat .n{font-size:24px;font-weight:900;color:var(--acc);line-height:1.2}
.stat .l{font-size:12.5px;color:var(--mut)}
button,.btn{font-family:inherit;font-size:14px;font-weight:700;border:0;border-radius:12px;padding:11px 16px;background:var(--card2);color:var(--txt);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:8px}
.btn-p{background:linear-gradient(140deg,var(--acc),var(--acc2));color:#181818}
.btn-g{background:var(--green);color:#04231a}
.btn-r{background:var(--red);color:#2b060b}
.btn-o{background:transparent;border:1px solid var(--line)}
.btn-sm{padding:7px 11px;font-size:12.5px;border-radius:10px}
label{display:block;font-size:13px;color:var(--mut);margin:0 0 6px;font-weight:600}
input,select,textarea{width:100%;font-family:inherit;font-size:14.5px;padding:11px 13px;border-radius:12px;background:var(--bg2);border:1px solid var(--line);color:var(--txt);outline:none}
input:focus,select:focus{border-color:var(--acc)}
.field{margin-bottom:12px}
.tbl-wrap{overflow-x:auto;border:1px solid var(--line);border-radius:14px}
table{width:100%;border-collapse:collapse;font-size:13.5px;min-width:560px}
th,td{padding:11px 12px;text-align:right;border-bottom:1px solid var(--line);white-space:nowrap}
th{background:var(--card2);color:var(--mut);font-size:12.5px}
tr:last-child td{border-bottom:0}
.badge{display:inline-flex;align-items:center;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:700}
.b-new{background:rgba(255,194,51,.15);color:var(--acc)}
.b-ok{background:rgba(34,201,138,.15);color:var(--green)}
.b-bad{background:rgba(255,93,108,.15);color:var(--red)}
.b-info{background:rgba(77,141,255,.15);color:var(--blue)}
.b-mut{background:rgba(154,166,196,.14);color:var(--mut)}
.flash{background:#0f3d2c;border:1px solid #1c6b4c;color:#c8ffe6;padding:11px 14px;border-radius:12px;margin-bottom:14px;font-weight:600}
.errors{background:#43141a;border:1px solid #7c2632;color:#ffd7db;padding:11px 14px;border-radius:12px;margin-bottom:14px}
.chart{display:flex;align-items:flex-end;gap:10px;height:150px;padding-top:10px}
.chart .bar{flex:1;display:flex;flex-direction:column;justify-content:flex-end;align-items:center;gap:6px}
.chart .bar .fill{width:100%;background:linear-gradient(180deg,var(--acc),#ff8a00);border-radius:8px 8px 4px 4px;min-height:4px}
.chart .bar .lbl{font-size:11px;color:var(--mut)}
.copy{font-family:ui-monospace,Menlo,monospace;direction:ltr;font-weight:800;color:var(--acc)}
.tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
.pill{padding:7px 13px;border-radius:10px;background:var(--bg2);border:1px solid var(--line);font-size:13px;color:var(--mut)}
.pill.on{border-color:var(--acc);color:var(--acc)}
.empty{text-align:center;color:var(--mut);padding:26px 10px}
.divider{height:1px;background:var(--line);margin:14px 0}
</style>
</head>
<body>
<div class="topbar">
  <div class="brand"><span class="dot">🚗</span> Your Car <span class="sm mut">— لوحة التحكم</span></div>
  <div class="row">
    <span class="sm mut">{{ auth()->user()->name ?? '' }}</span>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-o btn-sm">خروج</button></form>
  </div>
</div>

<div class="shell">
  <nav class="sidebar">
    @php($current = request()->route()->getName())
    <a href="{{ route('admin.dashboard') }}" class="{{ $current === 'admin.dashboard' ? 'on' : '' }}">📊 نظرة عامة</a>
    <a href="{{ route('admin.drivers') }}" class="{{ $current === 'admin.drivers' ? 'on' : '' }}">🚕 السواقين</a>
    <a href="{{ route('admin.riders') }}" class="{{ $current === 'admin.riders' ? 'on' : '' }}">👥 العملاء</a>
    <a href="{{ route('admin.rides') }}" class="{{ $current === 'admin.rides' ? 'on' : '' }}">🧾 الرحلات</a>
    <a href="{{ route('admin.settlements') }}" class="{{ $current === 'admin.settlements' ? 'on' : '' }}">💸 التحويلات</a>
    <a href="{{ route('admin.reports') }}" class="{{ $current === 'admin.reports' ? 'on' : '' }}">📈 التقارير</a>
    <a href="{{ route('admin.settings') }}" class="{{ $current === 'admin.settings' ? 'on' : '' }}">⚙️ الإعدادات</a>
  </nav>

  <main>
    @if(session('ok'))
      <div class="flash">{{ session('ok') }}</div>
    @endif
    @if($errors->any())
      <div class="errors">{{ $errors->first() }}</div>
    @endif
    @yield('content')
  </main>
</div>
</body>
</html>
