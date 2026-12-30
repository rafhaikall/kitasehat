<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>KitaSehat - @yield('judul')</title>
<style>
body{margin:0;font-family:"Segoe UI",sans-serif;background:#f3f7f6;color:#17302c}
header{background:#0b5d52;color:#fff;padding:14px 24px;display:flex;gap:20px;flex-wrap:wrap;align-items:center}
header a,header button{color:#fff;background:none;border:0;padding:0;text-decoration:none;font:inherit;cursor:pointer}
header a[aria-current="page"]{text-decoration:underline;text-underline-offset:4px}
header form{margin-left:auto}
main{max-width:1000px;margin:auto;padding:24px}
input,select,button{font:inherit;padding:8px 10px;border:1px solid #a9c3be;border-radius:4px;background:#fff;color:#17302c}
button{background:#0b5d52;color:#fff;border-color:#0b5d52;cursor:pointer}
button:disabled{opacity:.5;cursor:not-allowed}
button:focus-visible,a:focus-visible,input:focus-visible,select:focus-visible{outline:2px solid #0b5d52;outline-offset:2px}
header a:focus-visible,header button:focus-visible{outline-color:#fff}
.baris{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.tabel{overflow-x:auto;background:#fff;margin-bottom:20px}
table{border-collapse:collapse;width:100%}
th,td{text-align:left;padding:10px;border-bottom:1px solid #dbe7e4;vertical-align:top}
.ok,.err{padding:10px;border-left:4px solid #0b5d52;background:#fff}
.err{border-color:#b3261e}
ul{margin:0;padding-left:18px}
</style>
</head>
<body>
<header>
  <strong>KitaSehat</strong>
  <a href="{{ route('penunjang.farmasi') }}" @if(request()->routeIs('penunjang.farmasi*')) aria-current="page" @endif>Farmasi</a>
  <a href="{{ route('penunjang.obat.index') }}" @if(request()->routeIs('penunjang.obat.*')) aria-current="page" @endif>Stok Obat</a>
  <a href="{{ route('penunjang.lab') }}" @if(request()->routeIs('penunjang.lab*')) aria-current="page" @endif>Lab</a>
  <a href="{{ route('penunjang.tv') }}" target="_blank" rel="noopener">Layar TV</a>
  <form method="post" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
</header>
<main>
  <h1>@yield('judul')</h1>
  @if (session('ok'))<p class="ok" role="status">{{ session('ok') }}</p>@endif
  @foreach ($errors->all() as $e)<p class="err" role="alert">{{ $e }}</p>@endforeach
  @yield('isi')
</main>
</body>
</html>
