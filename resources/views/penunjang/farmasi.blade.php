@extends('penunjang.layout')
@section('judul', 'Antrean farmasi')
@section('isi')
<h2>Menunggu diracik</h2>
<div class="tabel"><table>
<tr><th>No</th><th>Tiket</th><th>Pasien</th><th>Poli</th><th>Resep</th><th>Aksi</th></tr>
@forelse ($antreanRacik as $k)
@php $cukup = $k->reseps->every(fn ($r) => $r->obat && $r->obat->stok >= $r->jumlah); @endphp
<tr>
  <td>{{ $k->nomor_antrean }}</td>
  <td>{{ $k->kode_tiket }}</td>
  <td>{{ $k->pasien->nama_lengkap ?? '-' }}</td>
  <td>{{ $k->poli->nama_poli ?? '-' }}</td>
  <td>
    @if ($k->reseps->isEmpty())
      Kosong
    @else
      <ul>
        @foreach ($k->reseps as $r)
          <li>{{ $r->obat->nama_obat ?? '-' }} ({{ $r->jumlah }}) - {{ $r->aturan_pakai }}</li>
        @endforeach
      </ul>
    @endif
  </td>
  <td>
    <form method="post" action="{{ route('penunjang.farmasi.siapkan', $k) }}" onsubmit="return confirm('Kurangi stok dan tandai siap?')">
      @csrf
      <button {{ $cukup ? '' : 'disabled' }}>Siap</button>
    </form>
  </td>
</tr>
@empty
<tr><td colspan="6">Belum ada resep masuk.</td></tr>
@endforelse
</table></div>

<h2>Siap diambil</h2>
<div class="tabel"><table>
<tr><th>No</th><th>Tiket</th><th>Pasien</th><th>Dipanggil</th><th>Aksi</th></tr>
@forelse ($antreanSiap as $k)
<tr>
  <td>{{ $k->nomor_antrean }}</td>
  <td>{{ $k->kode_tiket }}</td>
  <td>{{ $k->pasien->nama_lengkap ?? '-' }}</td>
  <td>{{ $k->dipanggil_at ? \Carbon\Carbon::parse($k->dipanggil_at)->format('H:i') : '-' }}</td>
  <td>
    <form method="post" action="{{ route('penunjang.farmasi.panggil', $k) }}" style="display:inline">@csrf<button>Panggil</button></form>
    <form method="post" action="{{ route('penunjang.farmasi.selesai', $k) }}" style="display:inline" onsubmit="return confirm('Obat sudah diserahkan?')">@csrf<button>Selesai</button></form>
  </td>
</tr>
@empty
<tr><td colspan="5">Belum ada obat siap diambil.</td></tr>
@endforelse
</table></div>

<h2>Selesai hari ini</h2>
<div class="tabel"><table>
<tr><th>Tiket</th><th>Pasien</th><th>Poli</th><th>Jam</th></tr>
@forelse ($selesaiHariIni as $k)
<tr>
  <td>{{ $k->kode_tiket }}</td>
  <td>{{ $k->pasien->nama_lengkap ?? '-' }}</td>
  <td>{{ $k->poli->nama_poli ?? '-' }}</td>
  <td>{{ $k->updated_at?->format('H:i') }}</td>
</tr>
@empty
<tr><td colspan="4">Belum ada data.</td></tr>
@endforelse
</table></div>
@endsection
