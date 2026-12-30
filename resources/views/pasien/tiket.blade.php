<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Digital {{ $tiket->kode_tiket }} - KitaSehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased py-10 px-4">

    <div class="max-w-lg mx-auto">
        <div class="mb-4 flex items-center justify-between">
            <a href="{{ route('pasien.booking') }}" class="text-sm font-medium text-emerald-700 hover:underline">
                &larr; Kembali ke Booking & Riwayat
            </a>
            <button onclick="window.print()" class="text-sm font-medium px-3 py-1.5 bg-white border border-slate-300 rounded-lg hover:bg-slate-50">
                Cetak Tiket
            </button>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-md border border-slate-200 overflow-hidden">
            <!-- Header Tiket -->
            <div class="bg-emerald-600 text-white p-6 text-center">
                <p class="text-xs uppercase tracking-widest text-emerald-100">Tiket Antrean Digital KitaSehat</p>
                <h1 class="text-2xl font-extrabold mt-1">{{ $tiket->nama_poli }}</h1>
                <p class="text-sm text-emerald-100 mt-1">{{ $tiket->tanggal_kunjungan }}</p>
            </div>

            <!-- Nomor Antrean & QR Code -->
            <div class="p-6 text-center border-b border-dashed border-slate-300">
                <p class="text-xs text-slate-500 uppercase font-semibold">Nomor Antrean Anda</p>
                <p class="text-6xl font-black text-slate-900 my-2">
                    {{ $tiket->kode_poli }}-{{ str_pad($tiket->nomor_antrean, 3, '0', STR_PAD_LEFT) }}
                </p>
                <p class="text-xs font-mono bg-slate-100 inline-block px-3 py-1 rounded-full text-slate-600 mb-5">
                    {{ $tiket->kode_tiket }}
                </p>

                <div class="flex justify-center p-4 bg-slate-50 rounded-2xl border border-slate-200 inline-block mx-auto">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(160)->generate($tiket->kode_tiket) !!}
                </div>
                <p class="text-xs text-slate-400 mt-3">Tunjukkan QR Code ini ke petugas loket saat check-in.</p>
            </div>

            <!-- Detail Pasien & Estimasi -->
            <div class="p-6 space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Pasien</span>
                    <span class="font-bold text-slate-900">{{ $tiket->nama_lengkap }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Jenis Bayar</span>
                    <span class="font-bold text-emerald-700">{{ $tiket->jenis_bayar }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Status Saat Ini</span>
                    <span class="px-2.5 py-0.5 text-xs font-bold bg-amber-100 text-amber-800 rounded uppercase">
                        {{ str_replace('_', ' ', $tiket->status) }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Estimasi Waktu Tunggu</span>
                    <span class="font-bold text-slate-900">
                        {{ $antreanDepan > 0 ? "± {$estimasiMenit} menit ({$antreanDepan} antrean di depan)" : 'Giliran berikutnya' }}
                    </span>
                </div>
                <div class="pt-3 border-t border-slate-100">
                    <span class="text-slate-500 block mb-1">Keluhan Awal:</span>
                    <p class="text-slate-700 bg-slate-50 p-3 rounded-lg">{{ $tiket->keluhan_awal }}</p>
                </div>

                @if ($reseps->count() > 0)
                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-slate-500 block mb-2 font-semibold">Rincian Obat Diterima:</span>
                        <ul class="space-y-1.5">
                            @foreach ($reseps as $resep)
                                <li class="flex justify-between text-xs bg-emerald-50 p-2 rounded-lg text-emerald-900">
                                    <span>{{ $resep->nama_obat }} ({{ $resep->jumlah }} {{ $resep->satuan }})</span>
                                    <span class="font-semibold">{{ $resep->aturan_pakai }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>

</body>
</html>