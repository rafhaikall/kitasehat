<?php

namespace App\Http\Controllers\Penunjang;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LabController extends Controller
{
    public function index(): View
    {
        $antreanLab = Kunjungan::with(['pasien', 'poli', 'dokter.user'])
            ->where('status', 'cek_lab')
            ->orderBy('updated_at')
            ->get();

        $riwayatLab = Kunjungan::with(['pasien', 'poli', 'dokter.user'])
            ->whereNotNull('hasil_lab')
            ->where('status', '!=', 'cek_lab')
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get();

        return view('penunjang.lab', compact('antreanLab', 'riwayatLab'));
    }

    public function simpan(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        if ($kunjungan->status !== 'cek_lab') {
            return back()->withErrors(['lab' => 'Pasien tidak berada dalam antrean pemeriksaan laboratorium.']);
        }

        $data = $request->validate([
            'darah_rutin' => ['nullable', 'string', 'max:255'],
            'gula_darah' => ['nullable', 'string', 'max:255'],
            'kolesterol' => ['nullable', 'string', 'max:255'],
            'catatan_lab' => ['nullable', 'string', 'max:500'],
        ]);

        $baris = [];
        if (filled($data['darah_rutin'] ?? null)) {
            $baris[] = 'Darah Rutin: '.trim($data['darah_rutin']);
        }
        if (filled($data['gula_darah'] ?? null)) {
            $baris[] = 'Gula Darah: '.trim($data['gula_darah']);
        }
        if (filled($data['kolesterol'] ?? null)) {
            $baris[] = 'Kolesterol: '.trim($data['kolesterol']);
        }
        if (filled($data['catatan_lab'] ?? null)) {
            $baris[] = 'Catatan: '.trim($data['catatan_lab']);
        }

        if (empty($baris)) {
            return back()->withErrors(['lab' => 'Isi minimal satu hasil pemeriksaan laboratorium.'])->withInput();
        }

        $ringkasan = implode("\n", $baris)."\n(Diinput: ".now()->format('d/m/Y H:i').')';

        $kunjungan->update([
            'hasil_lab' => $ringkasan,
            'status' => 'menunggu_poli',
        ]);

        return back()->with('ok', "Hasil lab tiket {$kunjungan->kode_tiket} tersimpan. Pasien dikembalikan ke {$kunjungan->poli->nama_poli} (status: menunggu_poli).");
    }
}
