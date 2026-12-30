@extends('admin.layout')
@section('judul', 'Check-in loket')
@section('isi')
<form class="baris" method="post" action="{{ route('admin.checkin') }}">@csrf
  <input name="kode_tiket" placeholder="Ketik atau pindai kode tiket" required autofocus>
  <button>Check-in</button>
</form>
<div class="tabel"><table>
<tr><th>No</th><th>Tiket</th><th>Pasien</th><th>Poli</th><th>Bayar</th><th>Status</th><th>Surat</th></tr>
@forelse ($hari as $k)
<tr>
  <td>{{ $k->nomor_antrean }}</td><td>{{ $k->kode_tiket }}</td><td>{{ $k->pasien->nama_lengkap }}</td>
  <td>{{ $k->poli->nama_poli }}</td><td>{{ $k->jenis_bayar }}</td><td>{{ str_replace('_', ' ', $k->status) }}</td>
  <td>@if ($k->status !== 'menunggu_checkin')
    <form action="{{ route('admin.surat', $k) }}" target="_blank">
      <select name="jenis"><option value="sehat">Sehat</option><option value="sakit">Sakit</option></select>
      <input type="number" name="hari" value="1" min="1" max="14" title="Lama istirahat (hari), untuk surat sakit" style="width:60px">
      <button>Cetak</button>
    </form>
  @endif</td>
</tr>
@empty
<tr><td colspan="7">Belum ada kunjungan hari ini.</td></tr>
@endforelse
</table></div>
@endsection
