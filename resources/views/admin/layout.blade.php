<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>KitaSehat - @yield('judul')</title>
<style>
body{margin:0;font-family:"Segoe UI",sans-serif;background:#f3f7f6;color:#17302c}
header{background:#0b5d52;color:#fff;padding:14px 24px;display:flex;gap:20px;flex-wrap:wrap;align-items:center}
header a,header button{color:#fff;background:none;border:0;padding:0;text-decoration:none;font:inherit;cursor:pointer}
header form{margin-left:auto}
main{max-width:1000px;margin:auto;padding:24px}
input,select,button{font:inherit;padding:8px 10px;border:1px solid #a9c3be;border-radius:4px}
button{background:#0b5d52;color:#fff;cursor:pointer}
.baris{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.tabel{overflow-x:auto;background:#fff}
table{border-collapse:collapse;width:100%}
th,td{text-align:left;padding:10px;border-bottom:1px solid #dbe7e4}
.ok,.err{padding:10px;border-left:4px solid #0b5d52;background:#fff}.err{border-color:#b3261e}
</style>
</head>
<body>
<header>
  <strong>KitaSehat</strong>
  <a href="{{ route('admin.dashboard') }}">Loket</a>
  <a href="{{ route('admin.poli.index') }}">Poli</a>
  <a href="{{ route('admin.dokter.index') }}">Dokter</a>
  <form method="post" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
</header>
<main>
  <h1>@yield('judul')</h1>
  @if (session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
  @foreach ($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
  @yield('isi')
</main>
</body>
</html>
