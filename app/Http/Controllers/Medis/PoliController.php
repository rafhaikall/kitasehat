<?php

namespace App\Http\Controllers\Medis;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PoliController extends Controller
{
    private function dokter(): Dokter
    {
        return Dokter::where('user_id', auth()->id())->where('status_aktif', true)->firstOrFail();
    }

    private function kunjunganPoli(Kunjungan $kunjungan): Kunjungan
    {
        abort_unless($kunjungan->poli_id === $this->dokter()->poli_id, 403);
        return $kunjungan;
    }

    public function index()
    {
        $dokter = $this->dokter()->load('poli');
        $kunjungans = Kunjungan::with(['pasien', 'poli'])
            ->where('poli_id', $dokter->poli_id)
            ->whereDate('tanggal_kunjungan', today())
            ->whereIn('status', ['menunggu_poli', 'cek_lab'])
            ->orderByRaw('CASE WHEN dipanggil_at IS NULL THEN 0 ELSE 1 END')
            ->orderBy('dipanggil_at')->orderBy('nomor_antrean')->get();

        return view('medis.poli', compact('dokter', 'kunjungans'));
    }

    public function panggil(Kunjungan $kunjungan)
    {
        $this->kunjunganPoli($kunjungan);
        abort_unless($kunjungan->status === 'menunggu_poli', 409, 'Pasien belum siap diperiksa.');
        $kunjungan->update(['dipanggil_at' => now()]);
        return back()->with('ok', "Antrean {$kunjungan->nomor_antrean} dipanggil.");
    }

    public function lewati(Kunjungan $kunjungan)
    {
        $this->kunjunganPoli($kunjungan);
        abort_unless($kunjungan->status === 'menunggu_poli', 409, 'Pasien ini tidak sedang menunggu pemeriksaan.');
        $kunjungan->update(['dipanggil_at' => now()]);
        return back()->with('ok', "Antrean {$kunjungan->nomor_antrean} dilewati sementara dan dipindah ke bagian akhir antrean.");
    }

    public function periksa(Kunjungan $kunjungan)
    {
        $this->kunjunganPoli($kunjungan);
        abort_unless(in_array($kunjungan->status, ['menunggu_poli', 'cek_lab'], true), 409);
        $kunjungan->load(['pasien', 'poli', 'dokter.user', 'reseps.obat']);
        $obats = Obat::where('stok', '>', 0)->orderBy('nama_obat')->get();
        return view('medis.periksa', compact('kunjungan', 'obats'));
    }

    public function simpan(Request $request, Kunjungan $kunjungan)
    {
        $this->kunjunganPoli($kunjungan);
        abort_unless($kunjungan->status === 'menunggu_poli', 409, 'Pemeriksaan hanya dapat disimpan untuk pasien yang menunggu poli.');

        $data = $request->validate([
            'diagnosa' => ['required', 'string', 'max:5000'],
            'tindakan' => ['required', 'string', 'max:5000'],
            'tujuan' => ['required', 'in:selesai,cek_lab,racik_obat'],
            'obat' => ['nullable', 'array'],
            'obat.*.id' => ['required_with:obat.*.jumlah,obat.*.aturan_pakai', 'exists:obats,id'],
            'obat.*.jumlah' => ['required_with:obat.*.id', 'integer', 'min:1', 'max:100'],
            'obat.*.aturan_pakai' => ['required_with:obat.*.id', 'string', 'max:255'],
        ]);

        $resep = collect($data['obat'] ?? [])->filter(fn ($baris) => ! empty($baris['id']));
        if ($data['tujuan'] === 'racik_obat' && $resep->isEmpty()) {
            return back()->withInput()->withErrors('Tambahkan minimal satu obat untuk mengirim E-Resep ke apotek.');
        }
        if ($data['tujuan'] !== 'racik_obat' && $resep->isNotEmpty()) {
            return back()->withInput()->withErrors('Pilih status racik obat jika akan mengirim E-Resep.');
        }

        DB::transaction(function () use ($kunjungan, $data, $resep) {
            $terkunci = Kunjungan::whereKey($kunjungan->id)->lockForUpdate()->firstOrFail();
            abort_unless($terkunci->status === 'menunggu_poli', 409, 'Kunjungan sudah diproses.');
            foreach ($resep as $baris) {
                Resep::create([
                    'kunjungan_id' => $terkunci->id,
                    'obat_id' => $baris['id'],
                    'jumlah' => $baris['jumlah'],
                    'aturan_pakai' => $baris['aturan_pakai'],
                ]);
            }
            $terkunci->update([
                'diagnosa' => $data['diagnosa'],
                'tindakan' => $data['tindakan'],
                'status' => $data['tujuan'],
            ]);
        });

        return redirect()->route('medis.poli')->with('ok', match ($data['tujuan']) {
            'cek_lab' => 'Pemeriksaan tersimpan dan pasien dirujuk ke laboratorium.',
            'racik_obat' => 'Diagnosa tersimpan dan E-Resep terkirim ke apotek.',
            default => 'Pemeriksaan selesai dan rekam medis tersimpan.',
        });
    }

    public function rujukan(Kunjungan $kunjungan)
    {
        $this->kunjunganPoli($kunjungan);
        abort_unless(in_array($kunjungan->status, ['menunggu_poli', 'cek_lab'], true), 409);
        return view('medis.rujukan', ['kunjungan' => $kunjungan->load('pasien', 'poli', 'dokter.user')]);
    }
}
