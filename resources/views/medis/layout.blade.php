<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>KitaSehat - @yield('judul')</title>
  <style>
    :root{font-family:Inter,"Segoe UI",sans-serif;color:#17302c;background:#f3f7f6;font-synthesis:none}*{box-sizing:border-box}body{margin:0}header{background:#0b5d52;color:white;padding:15px max(22px,calc((100% - 1100px)/2));display:flex;align-items:center;gap:20px;flex-wrap:wrap}header a{color:white;text-decoration:none;font-weight:600}header form{margin-left:auto}header button,.tombol{background:#0b5d52;color:white;border:0;border-radius:8px;padding:10px 14px;text-decoration:none;font:inherit;font-weight:650;cursor:pointer}main{max-width:1100px;margin:0 auto;padding:30px 22px 54px}.intro{margin-bottom:22px}.intro h1{font-size:clamp(1.7rem,4vw,2.3rem);margin:0 0 7px}.redup{color:#58716c}.kartu{background:white;border:1px solid #deebe7;border-radius:14px;padding:19px;margin:15px 0;box-shadow:0 4px 18px #14352b08}.baris{display:flex;gap:12px;align-items:end;flex-wrap:wrap}.baris>label{flex:1 1 145px}label{display:block;font-size:.9rem;font-weight:650}input,select,textarea{display:block;width:100%;margin-top:6px;border:1px solid #bfd2cd;border-radius:8px;padding:10px;font:inherit;color:inherit;background:white}textarea{min-height:88px;resize:vertical}.btn-sekunder{background:#e3f1ed;color:#164f46}.btn-batas{background:#fff;color:#0b5d52;border:1px solid #9cbbb3}.tabel{overflow:auto;background:white;border:1px solid #deebe7;border-radius:12px}table{width:100%;border-collapse:collapse;min-width:690px}th,td{text-align:left;padding:13px;border-bottom:1px solid #e5efec;vertical-align:top}th{font-size:.8rem;text-transform:uppercase;letter-spacing:.04em;color:#58716c;background:#f8fbfa}.status{display:inline-block;background:#e6f4ef;color:#176451;padding:5px 9px;border-radius:999px;font-size:.83rem}.alert{background:white;border-left:4px solid #188369;border-radius:8px;padding:12px 15px;margin:12px 0}.alert.err{border-color:#ba3d35}.aksi{display:flex;gap:7px;flex-wrap:wrap;margin-top:8px}.aksi form{display:inline}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}.grid .lebar{grid-column:1/-1}.section-title{margin:4px 0 12px;font-size:1.05rem}.inline{display:inline}.tag{font-size:.82rem;color:#57716c}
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
