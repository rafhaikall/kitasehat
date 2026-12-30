<?php

namespace App\Http\Controllers\Pasien;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function beranda()
    {
        $hariIni = Carbon::today()->toDateString();

        // 1. Ambil daftar poli beserta sisa kuota hari ini
        $polis = DB::table('polis')->get()->map(function ($poli) use ($hariIni) {
            $terpakai = DB::table('kunjungans')
                ->where('poli_id', $poli->id)
                ->where('tanggal_kunjungan', $hariIni)
                ->count();

            $poli->sisa_kuota = max(0, $poli->kuota_harian - $terpakai);
            return $poli;
        });

        // 2. Ambil daftar dokter yang aktif beserta nama poli dan nama usernya
        $dokters = DB::table('dokters')
            ->join('users', 'dokters.user_id', '=', 'users.id')
            ->join('polis', 'dokters.poli_id', '=', 'polis.id')
            ->where('dokters.status_aktif', true)
            ->select(
                'dokters.*',
                'users.name as nama_dokter',
                'polis.nama_poli'
            )
            ->get();

        // 3. Data artikel kesehatan sederhana untuk tampilan beranda
        $artikels = [
            [
                'judul' => 'Pentingnya Cek Tekanan Darah Rutin',
                'kategori' => 'Pencegahan',
                'ringkasan' => 'Deteksi dini hipertensi membantu menjaga kesehatan jantung dan pembuluh darah Anda.',
                'tanggal' => '28 Des 2026',
            ],
            [
                'judul' => 'Jadwal Imunisasi Dasar Lengkap Anak',
                'kategori' => 'KIA & Anak',
                'ringkasan' => 'Pastikan buah hati mendapatkan imunisasi tepat waktu di Poli KIA & Imunisasi KitaSehat.',
                'tanggal' => '25 Des 2026',
            ],
            [
                'judul' => 'Tips Menjaga Imunitas di Musim Hujan',
                'kategori' => 'Gaya Hidup',
                'ringkasan' => 'Perbanyak konsumsi air putih, istirahat cukup, dan konsumsi buah kaya Vitamin C.',
                'tanggal' => '20 Des 2026',
            ],
        ];

        return view('pasien.beranda', compact('polis', 'dokters', 'artikels'));
    }
    // Menampilkan daftar data pasien & anggota keluarga milik user yang sedang login
    public function pasienIndex()
    {
        $pasiens = DB::table('pasiens')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pasien.keluarga', compact('pasiens'));
    }

    // Menyimpan data pasien / anggota keluarga baru
    public function pasienStore(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16|unique:pasiens,nik',
            'no_bpjs' => 'nullable|max:20',
            'nama_lengkap' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
        ], [
            'nik.digits' => 'NIK harus terdiri dari 16 angka.',
            'nik.unique' => 'NIK ini sudah terdaftar.',
        ]);

        DB::table('pasiens')->insert([
            'user_id' => Auth::id(),
            'nik' => $request->nik,
            'no_bpjs' => $request->no_bpjs,
            'nama_lengkap' => $request->nama_lengkap,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pasien.keluarga')
            ->with('success', 'Data pasien / anggota keluarga berhasil ditambahkan.');
    }
    // Menampilkan halaman formulir booking poli & riwayat tiket
    public function bookingIndex()
    {
        $pasiens = DB::table('pasiens')
            ->where('user_id', Auth::id())
            ->get();

        $polis = DB::table('polis')->get();

        // Ambil riwayat kunjungan milik semua anggota keluarga di akun ini
        $riwayat = DB::table('kunjungans')
            ->join('pasiens', 'kunjungans.pasien_id', '=', 'pasiens.id')
            ->join('polis', 'kunjungans.poli_id', '=', 'polis.id')
            ->where('pasiens.user_id', Auth::id())
            ->select(
                'kunjungans.*',
                'pasiens.nama_lengkap',
                'polis.nama_poli',
                'polis.kode_poli'
            )
            ->orderBy('kunjungans.created_at', 'desc')
            ->get();

        return view('pasien.booking', compact('pasiens', 'polis', 'riwayat'));
    }

    // Menyimpan booking poli baru & generate kode tiket + nomor antrean
    public function bookingStore(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'poli_id' => 'required|exists:polis,id',
            'tanggal_kunjungan' => 'required|date',
            'jenis_bayar' => 'required|in:BPJS,UMUM',
            'keluhan_awal' => 'required|string',
        ]);

        // Pastikan pasien yang dipilih milik user yang sedang login
        $pasien = DB::table('pasiens')
            ->where('id', $request->pasien_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $poli = DB::table('polis')->where('id', $request->poli_id)->firstOrFail();

        // Cek kuota harian poli
        $jumlahHariIni = DB::table('kunjungans')
            ->where('poli_id', $request->poli_id)
            ->where('tanggal_kunjungan', $request->tanggal_kunjungan)
            ->count();

        if ($jumlahHariIni >= $poli->kuota_harian) {
            return back()->withErrors(['poli_id' => 'Maaf, kuota pendaftaran untuk poli ini pada tanggal tersebut sudah penuh.']);
        }

        // Generate nomor antrean & kode tiket unik (Contoh: KS-20261230-UMUM-001)
        $nomorAntrean = $jumlahHariIni + 1;
        $tanggalFormat = Carbon::parse($request->tanggal_kunjungan)->format('Ymd');
        $kodeTiket = 'KS-' . $tanggalFormat . '-' . $poli->kode_poli . '-' . str_pad($nomorAntrean, 3, '0', STR_PAD_LEFT);

        $kunjunganId = DB::table('kunjungans')->insertGetId([
            'kode_tiket' => $kodeTiket,
            'nomor_antrean' => $nomorAntrean,
            'pasien_id' => $pasien->id,
            'poli_id' => $poli->id,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'jenis_bayar' => $request->jenis_bayar,
            'keluhan_awal' => $request->keluhan_awal,
            'status' => 'menunggu_checkin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pasien.tiket', $kunjunganId)
            ->with('success', 'Booking berhasil! Berikut tiket antrean digital Anda.');
    }

    // Menampilkan halaman tiket digital QR Code & Live Tracker
    public function tiketShow($id)
    {
        $tiket = DB::table('kunjungans')
            ->join('pasiens', 'kunjungans.pasien_id', '=', 'pasiens.id')
            ->join('polis', 'kunjungans.poli_id', '=', 'polis.id')
            ->where('kunjungans.id', $id)
            ->where('pasiens.user_id', Auth::id())
            ->select(
                'kunjungans.*',
                'pasiens.nama_lengkap',
                'pasiens.nik',
                'pasiens.no_bpjs',
                'polis.nama_poli',
                'polis.kode_poli'
            )
            ->firstOrFail();

        // Hitung berapa pasien di depan pada hari & poli yang sama
        $antreanDepan = DB::table('kunjungans')
            ->where('poli_id', $tiket->poli_id)
            ->where('tanggal_kunjungan', $tiket->tanggal_kunjungan)
            ->where('nomor_antrean', '<', $tiket->nomor_antrean)
            ->whereNotIn('status', ['selesai'])
            ->count();

        $estimasiMenit = $antreanDepan * 10; // Asumsi 10 menit per pasien

        // Ambil rincian obat jika sudah diberi resep oleh dokter
        $reseps = DB::table('reseps')
            ->join('obats', 'reseps.obat_id', '=', 'obats.id')
            ->where('reseps.kunjungan_id', $tiket->id)
            ->select('reseps.*', 'obats.nama_obat', 'obats.satuan')
            ->get();

        return view('pasien.tiket', compact('tiket', 'antreanDepan', 'estimasiMenit', 'reseps'));
    }
}