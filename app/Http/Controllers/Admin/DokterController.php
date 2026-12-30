<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Dokter, Poli, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Hash};

class DokterController extends Controller
{
    public function index(Request $r)
    {
        return view('admin.dokter', ['dokters' => Dokter::with('user', 'poli')->get(), 'polis' => Poli::all(), 'edit' => Dokter::find($r->edit)]);
    }
    public function store(Request $r)
    {
        $d = $this->data($r);
        $akun = $r->validate(['email' => 'required|email|unique:users', 'password' => 'required|min:8']);
        DB::transaction(function () use ($d, $akun) {
            $u = User::forceCreate(['name' => $d['nama'], 'email' => $akun['email'], 'password' => Hash::make($akun['password']), 'role' => 'dokter']);
            unset($d['nama']);
            Dokter::create($d + ['user_id' => $u->id]);
        });
        return back()->with('ok', 'Dokter ditambahkan.');
    }
    public function update(Request $r, Dokter $dokter)
    {
        $d = $this->data($r);
        $dokter->user->forceFill(['name' => $d['nama']])->save();
        unset($d['nama']);
        $dokter->update($d);
        return redirect()->route('admin.dokter.index')->with('ok', 'Data dokter diperbarui.');
    }
    public function destroy(Dokter $dokter)
    {
        if ($dokter->kunjungans()->exists()) {
            return back()->withErrors('Dokter punya riwayat kunjungan. Nonaktifkan saja.');
        }
        $dokter->user->delete();
        return back()->with('ok', 'Dokter dihapus.');
    }
    private function data(Request $r): array
    {
        return $r->validate([
            'nama' => 'required|max:255', 'poli_id' => 'required|exists:polis,id', 'nip' => 'nullable|max:30',
            'spesialis' => 'required', 'jadwal_praktik' => 'required', 'status_aktif' => 'required|boolean',
        ]);
    }
}
