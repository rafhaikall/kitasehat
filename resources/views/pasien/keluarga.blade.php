<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien & Keluarga - KitaSehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('pasien.beranda') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-lg">K</div>
                    <span class="font-bold text-xl text-emerald-700">KitaSehat</span>
                </a>
                <div class="flex items-center gap-4 text-sm font-medium">
                    <a href="{{ route('pasien.beranda') }}" class="text-slate-600 hover:text-emerald-600">Beranda</a>
                    <a href="{{ route('pasien.keluarga') }}" class="text-emerald-700 font-semibold">Data Keluarga</a>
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
            <h1 class="text-2xl font-bold text-slate-900">Data Pasien & Anggota Keluarga</h1>
            <p class="text-slate-500 text-sm mt-1">Lengkapi data diri Anda dan anggota keluarga (anak/orang tua) untuk memudahkan pendaftaran poli.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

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
            <!-- Form Tambah Pasien -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Tambah Data Pasien</h2>
                    <form action="{{ route('pasien.keluarga.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">NIK (16 Digit) *</label>
                            <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">No. BPJS / KIS (Opsional)</label>
                            <input type="text" name="no_bpjs" value="{{ old('no_bpjs') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Lahir *</label>
                                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Kelamin *</label>
                                <select name="jenis_kelamin" required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap *</label>
                            <textarea name="alamat" rows="3" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">{{ old('alamat') }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-emerald-600 text-white font-semibold rounded-lg text-sm hover:bg-emerald-700 transition">
                            Simpan Data Pasien
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Pasien Terdaftar -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Daftar Pasien Terdaftar</h2>
                    <div class="space-y-4">
                        @forelse ($pasiens as $pasien)
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-slate-900">{{ $pasien->nama_lengkap }}</h3>
                                    <p class="text-xs text-slate-500 mt-1">
                                        NIK: <span class="font-medium text-slate-700">{{ $pasien->nik }}</span>
                                        @if ($pasien->no_bpjs)
                                            • BPJS: <span class="font-medium text-emerald-700">{{ $pasien->no_bpjs }}</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }} • Lahir: {{ $pasien->tanggal_lahir }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">{{ $pasien->alamat }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 text-slate-500 text-sm border border-dashed border-slate-300 rounded-xl">
                                Belum ada data pasien. Silakan tambahkan data diri atau anggota keluarga melalui formulir di samping.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>