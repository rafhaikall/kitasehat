<body style="font-family:sans-serif;line-height:1.6">
<h2 style="text-align:center;margin-bottom:0">PUSKESMAS KITASEHAT</h2><hr>
<h3 style="text-align:center">SURAT KETERANGAN {{ strtoupper($jenis) }}</h3>
<p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>
<p>Nama: {{ $k->pasien->nama_lengkap }}<br>NIK: {{ $k->pasien->nik }}<br>Alamat: {{ $k->pasien->alamat }}</p>
@if ($jenis === 'sakit')
<p>telah diperiksa di {{ $k->poli->nama_poli }} dan memerlukan istirahat selama {{ $hari }} hari, mulai {{ $k->tanggal_kunjungan }}.</p>
@else
<p>telah diperiksa di {{ $k->poli->nama_poli }} pada {{ $k->tanggal_kunjungan }} dan dinyatakan sehat.</p>
@endif
<p style="margin-top:50px;text-align:right">Dokter pemeriksa,<br><br><br><br>{{ $k->dokter?->user->name ?? '(........................)' }}</p>
</body>
