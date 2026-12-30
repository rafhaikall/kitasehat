<?php

namespace App\Http\Controllers\Medis;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TriaseController extends Controller
{
    public function index()
    {
        $kunjungans = Kunjungan::with(['pasien', 'poli', 'dokter.user'])
            ->whereDate('tanggal_kunjungan', today())
            ->where('status', 'menunggu_triase')
            ->orderBy('poli_id')->orderBy('nomor_antrean')->get();

        return view('medis.triase', compact('kunjungans'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $request->validate([
            'tekanan_darah' => ['required', 'string', 'max:30'],
            'suhu_tubuh' => ['required', 'numeric', 'between:30,45'],
            'berat_badan' => ['required', 'integer', 'between:1,500'],
            'tinggi_badan' => ['required', 'integer', 'between:30,250'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $berhasil = DB::transaction(function () use ($kunjungan, $data) {
            $terkunci = Kunjungan::whereKey($kunjungan->id)->lockForUpdate()->firstOrFail();
            if ($terkunci->status !== 'menunggu_triase') return false;
            $terkunci->update($data + ['status' => 'menunggu_poli']);
            return true;
        });

        if (! $berhasil) return back()->withErrors('Kunjungan ini sudah diproses atau tidak lagi menunggu triase.');

        return back()->with('ok', "Triase {$kunjungan->kode_tiket} tersimpan dan pasien masuk antrean poli.");
    }
}
