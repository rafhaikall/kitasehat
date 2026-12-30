@extends('penunjang.layout')
@section('judul', 'Stok obat')
@section('isi')
@php $edit = request('edit') ? $obats->firstWhere('id', (int) request('edit')) : null; @endphp

<form class="baris" method="post" action="{{ $edit ? route('penunjang.obat.update', $edit) : route('penunjang.obat.store') }}">
  @csrf @if ($edit) @method('put') @endif
  <input name="nama_obat" placeholder="Nama obat" value="{{ old('nama_obat', $edit?->nama_obat) }}" required>
  <input name="satuan" placeholder="Satuan" value="{{ old('satuan', $edit?->satuan) }}" required>
  <input type="number" name="stok" placeholder="Stok" min="0" value="{{ old('stok', $edit?->stok) }}" required>
  <input type="date" name="kedaluwarsa" value="{{ old('kedaluwarsa', $edit?->kedaluwarsa) }}">
  <button>{{ $edit ? 'Simpan' : 'Tambah' }}</button>
  @if ($edit)<a href="{{ route('penunjang.obat.index') }}">Batal</a>@endif
</form>

<form class="baris" method="get" action="{{ route('penunjang.obat.index') }}">
  <input name="q" placeholder="Cari obat" value="{{ $q }}">
  <button>Cari</button>
  @if ($q !== '')<a href="{{ route('penunjang.obat.index') }}">Reset</a>@endif
</form>

<div class="tabel"><table>
<tr><th>Nama obat</th><th>Satuan</th><th>Stok</th><th>Kedaluwarsa</th><th>Aksi</th></tr>
@forelse ($obats as $o)
<tr>
  <td>{{ $o->nama_obat }}</td>
  <td>{{ $o->satuan }}</td>
  <td>{{ $o->stok }}</td>
  <td>{{ $o->kedaluwarsa ? \Carbon\Carbon::parse($o->kedaluwarsa)->format('d/m/Y') : '-' }}</td>
  <td>
    <a href="?edit={{ $o->id }}">Ubah</a>
    <form method="post" action="{{ route('penunjang.obat.destroy', $o) }}" onsubmit="return confirm('Hapus obat ini?')" style="display:inline">@csrf @method('delete')<button>Hapus</button></form>
  </td>
</tr>
@empty
<tr><td colspan="5">Belum ada data obat.</td></tr>
@endforelse
</table></div>
@endsection
