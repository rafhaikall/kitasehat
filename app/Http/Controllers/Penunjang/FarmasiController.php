<?php

namespace App\Http\Controllers\Penunjang;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class FarmasiController extends Controller
{
    public function index(): View
    {
        $antreanRacik = Kunjungan::with(['pasien', 'poli', 'dokter.user', 'reseps.obat'])
            ->where('status', 'racik_obat')
            ->orderBy('updated_at')
            ->get();

        $antreanSiap = Kunjungan::with(['pasien', 'poli', 'dokter.user', 'reseps.obat'])
            ->where('status', 'obat_siap')
            ->orderByDesc('dipanggil_at')
            ->orderBy('updated_at')
            ->get();

        $selesaiHariIni = Kunjungan::with(['pasien', 'poli', 'reseps.obat'])
            ->where('status', 'selesai')
            ->whereDate('updated_at', today())
            ->orderByDesc('updated_at')
            ->get();

        $stokMenipis = Obat::where('stok', '<=', 20)->count();

        return view('penunjang.farmasi', compact(
            'antreanRacik',
            'antreanSiap',
            'selesaiHariIni',
            'stokMenipis'
        ));
    }

    public function siapkan(Kunjungan $kunjungan): RedirectResponse
    {
        try {
            DB::transaction(function () use ($kunjungan) {
                $locked = Kunjungan::with('reseps')->lockForUpdate()->findOrFail($kunjungan->id);

                if ($locked->status !== 'racik_obat') {
                    throw new RuntimeException('Status kunjungan tidak berada pada antrean racik obat.');
                }

                // Gabungkan kebutuhan stok per obat agar pengecekan akurat jika ada duplikat item resep
                $kebutuhan = $locked->reseps
                    ->groupBy('obat_id')
                    ->map(fn ($items) => (int) $items->sum('jumlah'));

                $obats = Obat::whereIn('id', $kebutuhan->keys())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($kebutuhan as $obatId => $jumlah) {
                    $obat = $obats->get($obatId);
                    if (! $obat || $obat->stok < $jumlah) {
                        $nama = $obat?->nama_obat ?? "ID #{$obatId}";
                        $sisa = $obat?->stok ?? 0;
                        throw new RuntimeException("Stok {$nama} tidak mencukupi (tersedia {$sisa}, dibutuhkan {$jumlah}).");
                    }
                }

                foreach ($kebutuhan as $obatId => $jumlah) {
                    $obats->get($obatId)->decrement('stok', $jumlah);
                }

                $locked->update([
                    'status' => 'obat_siap',
                    'dipanggil_at' => now(),
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['farmasi' => $e->getMessage()]);
        }

        return back()->with('ok', "Resep {$kunjungan->kode_tiket} selesai diracik, stok obat telah dikurangi, dan siap dipanggil.");
    }

    public function panggil(Kunjungan $kunjungan): RedirectResponse
    {
        if ($kunjungan->status !== 'obat_siap') {
            return back()->withErrors(['farmasi' => 'Hanya resep berstatus obat siap yang dapat dipanggil.']);
        }

        $kunjungan->update(['dipanggil_at' => now()]);

        return back()->with('ok', "Nomor antrean {$kunjungan->nomor_antrean} ({$kunjungan->kode_tiket}) dipanggil ulang ke loket apotek.");
    }

    public function selesai(Kunjungan $kunjungan): RedirectResponse
    {
        if ($kunjungan->status !== 'obat_siap') {
            return back()->withErrors(['farmasi' => 'Resep harus berstatus obat siap sebelum diserahkan.']);
        }

        $kunjungan->update(['status' => 'selesai']);

        return back()->with('ok', "Obat untuk tiket {$kunjungan->kode_tiket} telah diserahkan (status: selesai).");
    }
}
