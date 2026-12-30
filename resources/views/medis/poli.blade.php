@extends('medis.layout')
@section('judul', $dokter->poli->nama_poli)
@section('isi')
<p class="redup">Antrean untuk poli Anda · {{ $dokter->spesialis }} · {{ $kunjungans->where('status', 'menunggu_poli')->count() }} pasien menunggu pemeriksaan.</p>
<div class="tabel"><table>
  <thead><tr><th>No. antrean</th><th>Pasien</th><th>Keluhan awal</th><th>Triase</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
  @forelse ($kunjungans as $kunjungan)
    <tr>
      <td><strong>{{ $kunjungan->nomor_antrean }}</strong><br><span class="tag">{{ $kunjungan->kode_tiket }}</span></td>
      <td><strong>{{ $kunjungan->pasien->nama_lengkap }}</strong><br><span class="tag">{{ $kunjungan->jenis_bayar }}</span></td>
      <td>{{ $kunjungan->keluhan_awal }}</td>
      <td>{{ $kunjungan->tekanan_darah ?? '—' }}<br>{{ $kunjungan->suhu_tubuh ? $kunjungan->suhu_tubuh.' °C' : '—' }} · {{ $kunjungan->berat_badan ? $kunjungan->berat_badan.' kg' : '—' }}<br><span class="tag">{{ $kunjungan->catatan ?: 'Tanpa catatan' }}</span></td>
      <td><span class="status">{{ $kunjungan->status === 'cek_lab' ? 'Menunggu hasil lab' : 'Menunggu poli' }}</span>@if ($kunjungan->dipanggil_at)<br><span class="tag">Dipanggil {{ \Illuminate\Support\Carbon::parse($kunjungan->dipanggil_at)->format('H:i') }}</span>@endif</td>
      <td>
        @if ($kunjungan->status === 'menunggu_poli')
          <div class="aksi">
            <form method="post" action="{{ route('medis.poli.panggil', $kunjungan) }}">@csrf<button class="tombol btn-sekunder">Panggil</button></form>
            <form method="post" action="{{ route('medis.poli.lewati', $kunjungan) }}">@csrf<button class="tombol btn-batas">Lewati sementara</button></form>
            <a class="tombol" href="{{ route('medis.poli.periksa', $kunjungan) }}">Mulai periksa</a>
          </div>
        @else
          <a class="tombol btn-sekunder" href="{{ route('medis.poli.periksa', $kunjungan) }}">Lihat rekam medis</a>
        @endif
      </td>
    </tr>
  @empty
    <tr><td colspan="6">Belum ada pasien di antrean poli hari ini.</td></tr>
  @endforelse
  </tbody>
</table></div>
@endsection
