<?php

namespace App\Http\Controllers\Penunjang;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Poli;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DisplayController extends Controller
{
    public function index(): View
    {
        return view('penunjang.tv', ['snapshot' => $this->buildPayload()]);
    }

    public function data(): JsonResponse
    {
        return response()->json($this->buildPayload());
    }

    private function buildPayload(): array
    {
        $hariIni = today();
        $polis = Poli::orderBy('id')->get();

        $daftarPoli = $polis->map(function (Poli $poli) use ($hariIni) {
            $dipanggil = Kunjungan::with('pasien')
                ->where('poli_id', $poli->id)
                ->whereDate('tanggal_kunjungan', $hariIni)
                ->whereNotNull('dipanggil_at')
                ->whereIn('status', ['menunggu_poli', 'cek_lab'])
                ->orderByDesc('dipanggil_at')
                ->first();

            $menunggu = Kunjungan::where('poli_id', $poli->id)
                ->whereDate('tanggal_kunjungan', $hariIni)
                ->where('status', 'menunggu_poli')
                ->count();

            $nomor = $dipanggil
                ? $poli->kode_poli.'-'.str_pad((string) $dipanggil->nomor_antrean, 3, '0', STR_PAD_LEFT)
                : '---';

            return [
                'poli_id' => $poli->id,
                'kode_poli' => $poli->kode_poli,
                'nama_poli' => $poli->nama_poli,
                'nomor' => $nomor,
                'nomor_antrean' => $dipanggil?->nomor_antrean,
                'pasien' => $dipanggil?->pasien?->nama_lengkap,
                'menunggu' => $menunggu,
                'dipanggil_at' => $dipanggil?->dipanggil_at?->toIso8601String(),
                'status' => $dipanggil?->status,
            ];
        })->values();

        $apotekDipanggil = Kunjungan::with(['pasien', 'poli'])
            ->where('status', 'obat_siap')
            ->whereNotNull('dipanggil_at')
            ->orderByDesc('dipanggil_at')
            ->first();

        $antreanApotekSiap = Kunjungan::with(['pasien', 'poli'])
            ->where('status', 'obat_siap')
            ->orderByDesc('dipanggil_at')
            ->limit(6)
            ->get()
            ->map(fn (Kunjungan $k) => [
                'kode_tiket' => $k->kode_tiket,
                'nomor' => 'APT-'.str_pad((string) $k->nomor_antrean, 3, '0', STR_PAD_LEFT),
                'pasien' => $k->pasien?->nama_lengkap,
                'poli' => $k->poli?->nama_poli,
            ])->values();

        $jumlahRacik = Kunjungan::where('status', 'racik_obat')->count();
        $jumlahLab = Kunjungan::where('status', 'cek_lab')->count();

        // Panggilan terbaru dari seluruh poli maupun apotek untuk pemicu suara TV
        $latestVisit = Kunjungan::with(['pasien', 'poli'])
            ->whereDate('tanggal_kunjungan', $hariIni)
            ->whereNotNull('dipanggil_at')
            ->whereIn('status', ['menunggu_poli', 'obat_siap'])
            ->orderByDesc('dipanggil_at')
            ->first();

        $latestCall = null;
        if ($latestVisit) {
            $isApotek = $latestVisit->status === 'obat_siap';
            $kodePrefix = $isApotek ? 'APT' : ($latestVisit->poli?->kode_poli ?? 'UMUM');
            $nomorFormatted = $kodePrefix.'-'.str_pad((string) $latestVisit->nomor_antrean, 3, '0', STR_PAD_LEFT);
            $tujuan = $isApotek ? 'Loket Apotek' : ($latestVisit->poli?->nama_poli ?? 'Poli');

            $latestCall = [
                'key' => $latestVisit->id.'|'.$latestVisit->dipanggil_at->timestamp.'|'.$latestVisit->status,
                'nomor' => $nomorFormatted,
                'nomor_ucap' => $isApotek
                    ? "Apotek nomor {$latestVisit->nomor_antrean}"
                    : "{$tujuan} nomor {$latestVisit->nomor_antrean}",
                'pasien' => $latestVisit->pasien?->nama_lengkap,
                'tujuan' => $tujuan,
                'tipe' => $isApotek ? 'apotek' : 'poli',
                'waktu' => $latestVisit->dipanggil_at->format('H:i:s'),
            ];
        }

        return [
            'updated_at' => now()->format('H:i:s'),
            'tanggal' => now()->translatedFormat('l, d F Y'),
            'polis' => $daftarPoli,
            'apotek' => [
                'nomor' => $apotekDipanggil
                    ? 'APT-'.str_pad((string) $apotekDipanggil->nomor_antrean, 3, '0', STR_PAD_LEFT)
                    : '---',
                'pasien' => $apotekDipanggil?->pasien?->nama_lengkap,
                'poli' => $apotekDipanggil?->poli?->nama_poli,
                'siap_list' => $antreanApotekSiap,
                'jumlah_racik' => $jumlahRacik,
            ],
            'jumlah_lab' => $jumlahLab,
            'latest_call' => $latestCall,
        ];
    }
}
