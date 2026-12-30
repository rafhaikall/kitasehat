@extends('penunjang.layout')
@section('judul', 'Laboratorium')
@section('isi')
<h2>Menunggu pemeriksaan</h2>
<div class="tabel"><table>
<tr><th>No</th><th>Tiket</th><th>Pasien</th><th>Poli</th><th>Hasil lab</th></tr>
@forelse ($antreanLab as $k)
<tr>
  <td>{{ $k->nomor_antrean }}</td>
  <td>{{ $k->kode_tiket }}</td>
  <td>{{ $k->pasien->nama_lengkap ?? '-' }}</td>
  <td>{{ $k->poli->nama_poli ?? '-' }}</td>
  <td>
    <form class="baris" method="post" action="{{ route('penunjang.lab.simpan', $k) }}" style="margin-bottom:0">
      @csrf
      <input name="darah_rutin" placeholder="Darah rutin">
      <input name="gula_darah" placeholder="Gula darah">
      <input name="kolesterol" placeholder="Kolesterol">
      <input name="catatan_lab" placeholder="Catatan">
      <button>Simpan</button>
    </form>
  </td>
</tr>
@empty
<tr><td colspan="5">Belum ada pasien rujukan lab.</td></tr>
@endforelse
</table></div>

<h2>Riwayat lab</h2>
<div class="tabel"><table>
<tr><th>Tiket</th><th>Pasien</th><th>Poli</th><th>Hasil</th><th>Status</th></tr>
@forelse ($riwayatLab as $k)
<tr>
  <td>{{ $k->kode_tiket }}</td>
  <td>{{ $k->pasien->nama_lengkap ?? '-' }}</td>
  <td>{{ $k->poli->nama_poli ?? '-' }}</td>
  <td style="white-space:pre-line">{{ $k->hasil_lab }}</td>
  <td>{{ str_replace('_', ' ', $k->status) }}</td>
</tr>
@empty
<tr><td colspan="5">Belum ada riwayat.</td></tr>
@endforelse
</table></div>
@endsection
