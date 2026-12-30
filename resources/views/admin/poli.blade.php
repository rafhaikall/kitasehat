@extends('admin.layout')
@section('judul', 'Data poli')
@section('isi')
<form class="baris" method="post" action="{{ $edit ? route('admin.poli.update', $edit) : route('admin.poli.store') }}">
  @csrf @if ($edit) @method('put') @endif
  <input name="kode_poli" placeholder="Kode" value="{{ old('kode_poli', $edit?->kode_poli) }}" required>
  <input name="nama_poli" placeholder="Nama poli" value="{{ old('nama_poli', $edit?->nama_poli) }}" required>
  <input type="number" name="kuota_harian" placeholder="Kuota harian" min="1" value="{{ old('kuota_harian', $edit?->kuota_harian) }}" required>
  <input name="deskripsi" placeholder="Deskripsi" value="{{ old('deskripsi', $edit?->deskripsi) }}">
  <button>{{ $edit ? 'Simpan' : 'Tambah' }}</button>
</form>
<div class="tabel"><table>
<tr><th>Kode</th><th>Nama</th><th>Kuota</th><th>Aksi</th></tr>
@foreach ($polis as $p)
<tr><td>{{ $p->kode_poli }}</td><td>{{ $p->nama_poli }}</td><td>{{ $p->kuota_harian }}</td><td>
  <a href="?edit={{ $p->id }}">Ubah</a>
  <form method="post" action="{{ route('admin.poli.destroy', $p) }}" onsubmit="return confirm('Hapus poli ini?')" style="display:inline">@csrf @method('delete')<button>Hapus</button></form>
</td></tr>
@endforeach
</table></div>
@endsection
