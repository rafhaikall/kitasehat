@extends('medis.layout')
@section('judul', 'Pemeriksaan pasien')
@section('isi')
<div class="kartu">
  <div class="baris" style="justify-content:space-between;align-items:start">
    <div><h2 class="section-title">{{ $kunjungan->pasien->nama_lengkap }}</h2><div class="tag">{{ $kunjungan->kode_tiket }} · Antrean {{ $kunjungan->nomor_antrean }} · {{ $kunjungan->poli->nama_poli }}</div></div>
    <span class="status">{{ str_replace('_', ' ', $kunjungan->status) }}</span>
  </div>
  <div class="grid" style="margin-top:18px">
    <div><strong>Keluhan awal</strong><p>{{ $kunjungan->keluhan_awal }}</p></div>
    <div><strong>Pemeriksaan triase</strong><p>Tensi {{ $kunjungan->tekanan_darah ?: '—' }} · Suhu {{ $kunjungan->suhu_tubuh ? $kunjungan->suhu_tubuh.' °C' : '—' }}<br>Berat {{ $kunjungan->berat_badan ? $kunjungan->berat_badan.' kg' : '—' }} · Tinggi {{ $kunjungan->tinggi_badan ? $kunjungan->tinggi_badan.' cm' : '—' }}</p></div>
    @if ($kunjungan->catatan)<div class="lebar"><strong>Catatan triase</strong><p>{{ $kunjungan->catatan }}</p></div>@endif
  </div>
  @if ($kunjungan->reseps->isNotEmpty())
    <h3 class="section-title">E-Resep tersimpan</h3><ul>@foreach ($kunjungan->reseps as $resep)<li>{{ $resep->obat->nama_obat }} — {{ $resep->jumlah }} {{ $resep->obat->satuan }}, {{ $resep->aturan_pakai }}</li>@endforeach</ul>
  @endif
</div>

@if ($kunjungan->status === 'menunggu_poli')
<form class="kartu" method="post" action="{{ route('medis.poli.simpan', $kunjungan) }}">
  @csrf @method('put')
  <div class="grid">
    <label class="lebar">Diagnosa<textarea name="diagnosa" required>{{ old('diagnosa', $kunjungan->diagnosa) }}</textarea></label>
    <label class="lebar">Tindakan dan edukasi pasien<textarea name="tindakan" required>{{ old('tindakan', $kunjungan->tindakan) }}</textarea></label>
    <label class="lebar">Akhir pemeriksaan
      <select name="tujuan" id="tujuan" required>
        <option value="selesai" @selected(old('tujuan') === 'selesai')>Selesai tanpa resep</option>
        <option value="cek_lab" @selected(old('tujuan') === 'cek_lab')>Rujuk ke laboratorium</option>
        <option value="racik_obat" @selected(old('tujuan') === 'racik_obat')>Kirim E-Resep ke apotek</option>
      </select>
    </label>
  </div>
  <section id="resep-fields" style="display:none;margin-top:20px">
    <h3 class="section-title">E-Resep</h3><p class="tag">Pilih obat dan tulis aturan pakai. Stok diperiksa serta dikurangi saat apotek memproses resep.</p>
    @for ($i = 0; $i < 3; $i++)
      <div class="grid" style="margin:10px 0">
        <label>Obat<select name="obat[{{ $i }}][id]"><option value="">— Tidak ada —</option>@foreach ($obats as $obat)<option value="{{ $obat->id }}" @selected(old("obat.$i.id") == $obat->id)>{{ $obat->nama_obat }} · stok {{ $obat->stok }}</option>@endforeach</select></label>
        <label>Jumlah<input type="number" name="obat[{{ $i }}][jumlah]" min="1" max="100" value="{{ old("obat.$i.jumlah") }}"></label>
        <label>Aturan pakai<input name="obat[{{ $i }}][aturan_pakai]" placeholder="3x1 sesudah makan" value="{{ old("obat.$i.aturan_pakai") }}"></label>
      </div>
    @endfor
  </section>
  <div class="aksi"><button class="tombol">Simpan pemeriksaan</button><a class="tombol btn-batas" href="{{ route('medis.poli.rujukan', $kunjungan) }}" target="_blank">Cetak draf rujukan RS</a><a class="tombol btn-sekunder" href="{{ route('medis.poli') }}">Kembali ke antrean</a></div>
</form>
<script>
  const tujuan = document.getElementById('tujuan');
  const resepFields = document.getElementById('resep-fields');
  function toggleResep() { resepFields.style.display = tujuan.value === 'racik_obat' ? 'block' : 'none'; }
  tujuan.addEventListener('change', toggleResep); toggleResep();
</script>
@else
<div class="kartu"><strong>Catatan pemeriksaan</strong><p>{{ $kunjungan->diagnosa ?: 'Belum ada diagnosa.' }}</p><p>{{ $kunjungan->tindakan ?: 'Belum ada tindakan.' }}</p><a class="tombol btn-sekunder" href="{{ route('medis.poli') }}">Kembali ke antrean</a></div>
@endif
@endsection
