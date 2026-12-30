@extends('admin.layout')
@section('judul', 'Data dokter')
@section('isi')
<form class="baris" method="post" action="{{ $edit ? route('admin.dokter.update', $edit) : route('admin.dokter.store') }}">
  @csrf @if ($edit) @method('put') @endif
  <input name="nama" placeholder="Nama dokter" value="{{ old('nama', $edit?->user->name) }}" required>
  @unless ($edit)
    <input type="email" name="email" placeholder="Email login" value="{{ old('email') }}" required>
    <input type="password" name="password" placeholder="Password (min. 8)" required>
  @endunless
  <select name="poli_id">@foreach ($polis as $p)<option value="{{ $p->id }}" @selected(old('poli_id', $edit?->poli_id) == $p->id)>{{ $p->nama_poli }}</option>@endforeach</select>
  <input name="nip" placeholder="NIP" value="{{ old('nip', $edit?->nip) }}">
  <input name="spesialis" placeholder="Spesialis" value="{{ old('spesialis', $edit?->spesialis) }}" required>
  <input name="jadwal_praktik" placeholder="Senin - Jumat, 08.00 - 13.00" value="{{ old('jadwal_praktik', $edit?->jadwal_praktik) }}" required>
  <select name="status_aktif"><option value="1">Aktif</option><option value="0" @selected($edit && ! $edit->status_aktif)>Nonaktif</option></select>
  <button>{{ $edit ? 'Simpan' : 'Tambah' }}</button>
</form>
<div class="tabel"><table>
<tr><th>Nama</th><th>Poli</th><th>Jadwal</th><th>Status</th><th>Aksi</th></tr>
@foreach ($dokters as $d)
<tr><td>{{ $d->user->name }}</td><td>{{ $d->poli->nama_poli }}</td><td>{{ $d->jadwal_praktik }}</td><td>{{ $d->status_aktif ? 'Aktif' : 'Nonaktif' }}</td><td>
  <a href="?edit={{ $d->id }}">Ubah</a>
  <form method="post" action="{{ route('admin.dokter.destroy', $d) }}" onsubmit="return confirm('Hapus dokter ini?')" style="display:inline">@csrf @method('delete')<button>Hapus</button></form>
</td></tr>
@endforeach
</table></div>
@endsection
