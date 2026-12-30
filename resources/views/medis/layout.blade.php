<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>KitaSehat - @yield('judul')</title>
  <style>
    :root{font-family:Inter,"Segoe UI",sans-serif;color:#1e293b;background:#f8fafc;font-synthesis:none}*{box-sizing:border-box}body{margin:0}header{background:#fff;color:#047857;padding:13px max(22px,calc((100% - 1100px)/2));display:flex;align-items:center;gap:22px;flex-wrap:wrap;border-bottom:1px solid #e2e8f0;box-shadow:0 1px 3px #0f172a08}header strong{font-size:1.12rem;color:#047857}header a{color:#475569;text-decoration:none;font-weight:600;font-size:.92rem}header a:hover{color:#059669}header form{margin-left:auto}header button,.tombol{background:#059669;color:white;border:0;border-radius:9px;padding:10px 14px;text-decoration:none;font:inherit;font-weight:650;cursor:pointer;transition:background .15s,transform .15s}header button{background:#f43f5e;padding:9px 14px}header button:hover{background:#e11d48}.tombol:hover{background:#047857;transform:translateY(-1px)}main{max-width:1100px;margin:0 auto;padding:30px 22px 54px}.intro{margin-bottom:22px;padding:30px 28px;border-radius:20px;background:linear-gradient(135deg,#059669,#0f766e);color:#fff;box-shadow:0 10px 28px #04785720}.intro h1{font-size:clamp(1.7rem,4vw,2.3rem);margin:0 0 7px;color:#fff}.intro .redup{color:#d1fae5}.redup{color:#64748b}.kartu{background:white;border:1px solid #e2e8f0;border-radius:16px;padding:20px;margin:16px 0;box-shadow:0 1px 3px #0f172a0a}.baris{display:flex;gap:12px;align-items:end;flex-wrap:wrap}.baris>label{flex:1 1 145px}label{display:block;font-size:.9rem;font-weight:650;color:#334155}input,select,textarea{display:block;width:100%;margin-top:6px;border:1px solid #cbd5e1;border-radius:9px;padding:10px;font:inherit;color:#1e293b;background:white}input:focus,select:focus,textarea:focus{outline:2px solid #a7f3d0;border-color:#10b981}textarea{min-height:88px;resize:vertical}.btn-sekunder{background:#d1fae5;color:#047857}.btn-sekunder:hover{background:#a7f3d0}.btn-batas{background:#fff;color:#047857;border:1px solid #a7f3d0}.tabel{overflow:auto;background:white;border:1px solid #e2e8f0;border-radius:14px}table{width:100%;border-collapse:collapse;min-width:690px}th,td{text-align:left;padding:13px;border-bottom:1px solid #f1f5f9;vertical-align:top}th{font-size:.78rem;text-transform:uppercase;letter-spacing:.045em;color:#64748b;background:#f8fafc}tbody tr:hover{background:#f8fafc}.status{display:inline-block;background:#d1fae5;color:#047857;padding:5px 9px;border-radius:7px;font-size:.83rem;font-weight:650}.alert{background:white;border:1px solid #a7f3d0;border-left:4px solid #10b981;border-radius:10px;padding:12px 15px;margin:12px 0;color:#065f46}.alert.err{border-color:#fecdd3;border-left-color:#f43f5e;color:#9f1239}.aksi{display:flex;gap:7px;flex-wrap:wrap;margin-top:8px}.aksi form{display:inline}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}.grid .lebar{grid-column:1/-1}.section-title{margin:4px 0 12px;font-size:1.05rem;color:#0f172a}.inline{display:inline}.tag{font-size:.82rem;color:#64748b}
  </style>
</head>
<body>
<header>
  <strong>KitaSehat · Medis</strong>
  @if (auth()->user()->role === 'perawat')<a href="{{ route('medis.triase') }}">Triase</a>@endif
  @if (auth()->user()->role === 'dokter')<a href="{{ route('medis.poli') }}">Antrean poli</a>@endif
  <form method="post" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
</header>
<main>
  <div class="intro"><h1>@yield('judul')</h1><div class="redup">{{ auth()->user()->name }} · {{ now()->translatedFormat('l, j F Y') }}</div></div>
  @if (session('ok'))<div class="alert">{{ session('ok') }}</div>@endif
  @foreach ($errors->all() as $error)<div class="alert err">{{ $error }}</div>@endforeach
  @yield('isi')
</main>
</body>
</html>
