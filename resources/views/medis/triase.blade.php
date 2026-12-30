@extends('medis.layout')
@section('judul', 'Triase perawat')
@section('isi')
<p class="redup">Pasien yang sudah check-in hari ini. Lengkapi pemeriksaan awal untuk meneruskan pasien ke antrean poli.</p>
@forelse ($kunjungans as $kunjungan)
  <section class="kartu">
    <div class="baris" style="justify-content:space-between;align-items:start">
      <div><h2 class="section-title">{{ $kunjungan->pasien->nama_lengkap }} <span class="tag">· Antrean {{ $kunjungan->nomor_antrean }}</span></h2>
        <div class="tag">{{ $kunjungan->kode_tiket }} · {{ $kunjungan->poli->nama_poli }} · {{ $kunjungan->jenis_bayar }}</div>
        <p><strong>Keluhan awal:</strong> {{ $kunjungan->keluhan_awal }}</p>
      </div><span class="status">Menunggu triase</span>
    </div>
    <form method="post" action="{{ route('medis.triase.update', $kunjungan) }}">
      @csrf @method('put')
      <div class="grid">
        <label>Tekanan darah (mmHg)<input name="tekanan_darah" placeholder="120/80" value="{{ old('tekanan_darah') }}" required></label>
        <label>Suhu tubuh (°C)<input type="number" step="0.1" min="30" max="45" name="suhu_tubuh" placeholder="36.5" value="{{ old('suhu_tubuh') }}" required></label>
        <label>Berat badan (kg)<input type="number" min="1" max="500" name="berat_badan" placeholder="60" value="{{ old('berat_badan') }}" required></label>
        <label>Tinggi badan (cm)<input type="number" min="30" max="250" name="tinggi_badan" placeholder="165" value="{{ old('tinggi_badan') }}" required></label>
        <label class="lebar">Catatan triase<textarea name="catatan" placeholder="Catatan kondisi atau keluhan tambahan">{{ old('catatan') }}</textarea></label>
      </div>
      <div class="aksi"><button class="tombol">Simpan triase · Teruskan ke poli</button></div>
    </form>
  </section>
@empty
  <div class="kartu">Belum ada pasien yang menunggu triase hari ini.</div>
@endforelse
@endsection
