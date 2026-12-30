<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PoliController extends Controller
{
    public function index(Request $r)
    {
        return view('admin.poli', ['polis' => Poli::orderBy('nama_poli')->get(), 'edit' => Poli::find($r->edit)]);
    }
    public function store(Request $r)
    {
        Poli::create($this->data($r));
        return back()->with('ok', 'Poli ditambahkan.');
    }
    public function update(Request $r, Poli $poli)
    {
        $poli->update($this->data($r, $poli));
        return redirect()->route('admin.poli.index')->with('ok', 'Poli diperbarui.');
    }
    public function destroy(Poli $poli)
    {
        if ($poli->dokters()->exists() || $poli->kunjungans()->exists()) {
            return back()->withErrors('Poli masih punya dokter atau riwayat kunjungan.');
        }
        $poli->delete();
        return back()->with('ok', 'Poli dihapus.');
    }
    private function data(Request $r, ?Poli $poli = null): array
    {
        return $r->validate([
            'kode_poli' => ['required', 'max:10', Rule::unique('polis')->ignore($poli)],
            'nama_poli' => 'required|max:255',
            'kuota_harian' => 'required|integer|min:1',
            'deskripsi' => 'nullable',
        ]);
    }
}
