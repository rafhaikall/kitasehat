<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LoketController extends Controller
{
    public function index()
    {
        $hari = Kunjungan::with('pasien', 'poli')->whereDate('tanggal_kunjungan', today())->orderBy('poli_id')->orderBy('nomor_antrean')->get();
        return view('admin.dashboard', compact('hari'));
    }
    public function checkin(Request $r)
    {
        $r->validate(['kode_tiket' => 'required']);
        $k = Kunjungan::where('kode_tiket', trim($r->kode_tiket))->first();
        if (! $k) return back()->withErrors('Kode tiket tidak ditemukan.');
        if (! today()->isSameDay($k->tanggal_kunjungan)) return back()->withErrors('Tiket ini bukan untuk hari ini.');
        if ($k->status !== 'menunggu_checkin') return back()->withErrors('Tiket ini sudah check-in.');
        $k->update(['status' => 'menunggu_triase']);
        return back()->with('ok', "Check-in {$k->kode_tiket} berhasil.");
    }
    public function surat(Request $r, Kunjungan $kunjungan)
    {
        abort_if($kunjungan->status === 'menunggu_checkin', 403, 'Pasien belum check-in.');
        $d = $r->validate(['jenis' => 'required|in:sehat,sakit', 'hari' => 'nullable|integer|min:1|max:14']);
        return Pdf::loadView('admin.surat', ['k' => $kunjungan->load('pasien', 'poli', 'dokter.user'), 'jenis' => $d['jenis'], 'hari' => (int) ($d['hari'] ?? 1)])
            ->stream("surat-{$d['jenis']}-{$kunjungan->kode_tiket}.pdf");
    }
}
