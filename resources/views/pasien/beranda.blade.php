<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KitaSehat - Sistem Antrean & Layanan Puskesmas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-lg">
                        K
                    </div>
                    <span class="font-bold text-xl text-emerald-700">KitaSehat</span>
                </div>

                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="#poli" class="hover:text-emerald-600">Layanan Poli</a>
                    <a href="#dokter" class="hover:text-emerald-600">Jadwal Dokter</a>
                    <a href="#artikel" class="hover:text-emerald-600">Artikel Kesehatan</a>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('pasien.booking') }}">Booking Poli</a>
                        <a href="{{ route('pasien.keluarga') }}" class="text-sm font-medium text-emerald-700 hover:text-emerald-600">
                            Data Keluarga
                        </a>
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-slate-700 hover:text-emerald-600">
                            Dashboard ({{ Auth::user()->name }})
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-rose-500 rounded-lg hover:bg-rose-600">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-emerald-700 border border-emerald-600 rounded-lg hover:bg-emerald-50">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-gradient-to-br from-emerald-600 to-teal-700 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block px-3 py-1 mb-4 text-xs font-semibold tracking-wider uppercase bg-emerald-500/40 rounded-full">
                Layanan Puskesmas Digital
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4">
                Daftar Antrean Poli Lebih Cepat & Praktis
            </h1>
            <p class="max-w-2xl mx-auto text-emerald-100 text-base sm:text-lg mb-8">
                Cek sisa kuota poli secara langsung, pesan tiket antrean dengan QR Code, dan pantau status pemeriksaan Anda tanpa harus menunggu lama di ruang tunggu.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('login') }}" class="px-6 py-3 bg-white text-emerald-700 font-semibold rounded-xl shadow hover:bg-emerald-50 transition">
                    Booking Antrean Sekarang
                </a>
                <a href="#poli" class="px-6 py-3 bg-emerald-500/30 border border-white/40 text-white font-semibold rounded-xl hover:bg-emerald-500/50 transition">
                    Lihat Sisa Kuota
                </a>
            </div>
        </div>
    </header>

    <!-- Daftar Poli & Sisa Kuota -->
    <section id="poli" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Layanan Poli & Sisa Kuota Hari Ini</h2>
            <p class="text-slate-500 mt-2">Pantau ketersediaan kuota pendaftaran harian sebelum memesan tiket.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($polis as $poli)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 text-xs font-bold bg-emerald-100 text-emerald-700 rounded-md">
                            {{ $poli->kode_poli }}
                        </span>
                        <span class="text-xs font-semibold {{ $poli->sisa_kuota > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $poli->sisa_kuota > 0 ? 'Tersedia' : 'Penuh' }}
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">{{ $poli->nama_poli }}</h3>
                    <p class="text-sm text-slate-500 mt-1 mb-4">
                        {{ $poli->deskripsi ?? 'Pelayanan pemeriksaan kesehatan terpadu untuk pasien BPJS & Umum.' }}
                    </p>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-sm">
                        <span class="text-slate-500">Sisa Kuota</span>
                        <span class="font-bold text-slate-900">{{ $poli->sisa_kuota }} / {{ $poli->kuota_harian }}</span>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-slate-500">
                    Belum ada data poli. Pastikan seeder sudah dijalankan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Jadwal Dokter -->
    <section id="dokter" class="py-16 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Jadwal Dokter Praktik</h2>
                <p class="text-slate-500 mt-2">Dokter yang bertugas di Poli Puskesmas KitaSehat.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($dokters as $dokter)
                    <div class="flex items-start gap-4 p-5 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="w-12 h-12 rounded-full bg-teal-600 text-white flex items-center justify-center font-bold text-lg shrink-0">
                            {{ strtoupper(substr($dokter->nama_dokter, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $dokter->nama_dokter }}</h3>
                            <p class="text-sm text-emerald-700 font-medium">{{ $dokter->nama_poli }} • {{ $dokter->spesialis }}</p>
                            <p class="text-xs text-slate-500 mt-2">
                                Jadwal: <span class="font-semibold text-slate-700">{{ $dokter->jadwal_praktik }}</span>
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-slate-500">
                        Belum ada jadwal dokter aktif saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Artikel Kesehatan -->
    <section id="artikel" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Informasi & Artikel Kesehatan</h2>
            <p class="text-slate-500 mt-2">Edukasi singkat untuk menjaga kesehatan Anda dan keluarga.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($artikels as $artikel)
                <article class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center justify-between text-xs mb-3">
                        <span class="px-2.5 py-1 bg-teal-50 text-teal-700 font-semibold rounded-md">{{ $artikel['kategori'] }}</span>
                        <span class="text-slate-400">{{ $artikel['tanggal'] }}</span>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">{{ $artikel['judul'] }}</h3>
                    <p class="text-sm text-slate-600">{{ $artikel['ringkasan'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-8 text-center text-sm">
        <p>&copy; {{ date('Y') }} KitaSehat Puskesmas. Sistem Informasi Antrean Poli & Farmasi.</p>
    </footer>

</body>
</html>