<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Poli - KitaSehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('pasien.beranda') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-lg">K</div>
                    <span class="font-bold text-xl text-emerald-700">KitaSehat</span>
                </a>
                <div class="flex items-center gap-4 text-sm font-medium">
                    <a href="{{ route('pasien.beranda') }}" class="text-slate-600 hover:text-emerald-600">Beranda</a>
                    <a href="{{ route('pasien.keluarga') }}" class="text-slate-600 hover:text-emerald-600">Data Keluarga</a>
                    <a href="{{ route('pasien.booking') }}" class="text-emerald-700 font-semibold">Booking Poli</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 text-white bg-rose-500 rounded-lg hover:bg-rose-600">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-slate-900">Booking Antrean Poli & Skrining Awal</h1>
            <p class="text-slate-500 text-sm mt-1">Pilih anggota keluarga, poli tujuan, dan isi keluhan awal untuk mendapatkan tiket QR Code.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Booking -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Formulir Pendaftaran</h2>
                    <form action="{{ route('pasien.booking.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Pasien *</label>
                            <select name="pasien_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                                <option value="">-- Pilih Pasien --</option>
                                @foreach ($pasiens as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama_lengkap }} ({{ $p->no_bpjs ? 'BPJS' : 'Umum' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Poli Tujuan *</label>
                            <select name="poli_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                                <option value="">-- Pilih Poli --</option>
                                @foreach ($polis as $poli)
                                    <option value="{{ $poli->id }}">{{ $poli->nama_poli }} (Kuota: {{ $poli->kuota_harian }}/hari)</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal *</label>
                                <input type="date" name="tanggal_kunjungan" value="{{ date('Y-m-d') }}" required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Bayar *</label>
                                <select name="jenis_bayar" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                                    <option value="BPJS">BPJS</option>
                                    <option value="UMUM">UMUM</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Keluhan Awal / Skrining Gejala *</label>
                            <textarea name="keluhan_awal" rows="3" placeholder="Contoh: Demam 2 hari, batuk pilek, riwayat alergi obat amoxicillin" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none"></textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-emerald-600 text-white font-semibold rounded-lg text-sm hover:bg-emerald-700 transition">
                            Pesan Tiket Antrean
                        </button>
                    </form>
                </div>
            </div>

            <!-- Riwayat Booking -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Riwayat & Tiket Kunjungan</h2>
                    <div class="space-y-4">
                        @forelse ($riwayat as $item)
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 text-xs font-bold bg-emerald-100 text-emerald-700 rounded">
                                            {{ $item->kode_tiket }}
                                        </span>
                                        <span class="px-2 py-0.5 text-xs font-semibold bg-amber-100 text-amber-800 rounded uppercase">
                                            {{ str_replace('_', ' ', $item->status) }}
                                        </span>
                                    </div>
                                    <h3 class="font-bold text-slate-900 mt-1">{{ $item->nama_lengkap }} — {{ $item->nama_poli }}</h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Tanggal: {{ $item->tanggal_kunjungan }} • Antrean No. <span class="font-bold text-slate-700">{{ $item->nomor_antrean }}</span> • {{ $item->jenis_bayar }}
                                    </p>
                                </div>
                                <a href="{{ route('pasien.tiket', $item->id) }}"
                                    class="px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700 text-center shrink-0">
                                    Lihat Tiket QR
                                </a>
                            </div>
                        @empty
                            <div class="text-center py-10 text-slate-500 text-sm border border-dashed border-slate-300 rounded-xl">
                                Belum ada riwayat pendaftaran poli.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>