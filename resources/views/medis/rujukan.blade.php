<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Draf rujukan - {{ $kunjungan->kode_tiket }}</title>
<style>body{font:16px/1.55 "Segoe UI",sans-serif;color:#18312d;margin:0;background:#f3f7f6}.lembar{max-width:780px;margin:30px auto;background:white;padding:48px;border:1px solid #dbe7e4}.atas{display:flex;justify-content:space-between;border-bottom:3px solid #0b5d52;padding-bottom:18px}.aksi{text-align:right;margin:0 auto 12px;max-width:780px}.aksi button{background:#0b5d52;color:white;border:0;padding:10px 16px;border-radius:7px;font:inherit;cursor:pointer}h1{text-align:center;font-size:21px;margin:32px 0}.info{display:grid;grid-template-columns:190px 1fr;gap:9px}.nilai{border-bottom:1px dotted #b5c9c3;padding-bottom:4px}.catatan{border:1px solid #dbe7e4;padding:14px;min-height:100px}@media print{body{background:white}.lembar{margin:0 auto;border:0}.aksi{display:none}}</style></head>
<body><div class="aksi"><button onclick="window.print()">Cetak draf</button></div><article class="lembar">
  <div class="atas"><div><strong>PUSKESMAS KITASEHAT</strong><br>Surat rujukan internal / rumah sakit</div><div style="text-align:right">{{ now()->format('d/m/Y') }}<br>No. {{ $kunjungan->kode_tiket }}</div></div>
  <h1>DRAF RUJUKAN PASIEN</h1>
  <p>Mohon pemeriksaan dan penanganan lebih lanjut terhadap pasien berikut:</p>
  <div class="info">
    <strong>Nama pasien</strong><div class="nilai">{{ $kunjungan->pasien->nama_lengkap }}</div>
    <strong>Tanggal lahir</strong><div class="nilai">{{ \Illuminate\Support\Carbon::parse($kunjungan->pasien->tanggal_lahir)->format('d/m/Y') }}</div>
    <strong>Poli pengirim</strong><div class="nilai">{{ $kunjungan->poli->nama_poli }}</div>
    <strong>Dokter pemeriksa</strong><div class="nilai">{{ $kunjungan->dokter?->user?->name ?? auth()->user()->name }}</div>
    <strong>Jenis pembayaran</strong><div class="nilai">{{ $kunjungan->jenis_bayar }}</div>
  </div>
  <h3>Keluhan dan pemeriksaan</h3><div class="catatan">Keluhan: {{ $kunjungan->keluhan_awal }}<br>Triase: tensi {{ $kunjungan->tekanan_darah ?: '—' }}, suhu {{ $kunjungan->suhu_tubuh ? $kunjungan->suhu_tubuh.' °C' : '—' }}.<br>Diagnosa: {{ $kunjungan->diagnosa ?: 'Diisi dokter pemeriksa.' }}<br>Tindakan: {{ $kunjungan->tindakan ?: '—' }}</div>
  <p style="margin-top:32px">Draf ini perlu ditinjau dan ditandatangani dokter sebelum digunakan sebagai surat rujukan resmi.</p>
  <div style="text-align:right;margin-top:50px">Dokter pemeriksa<br><br><br><strong>{{ $kunjungan->dokter?->user?->name ?? auth()->user()->name }}</strong></div>
</article></body></html>
