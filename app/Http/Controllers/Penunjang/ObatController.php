<?php

namespace App\Http\Controllers\Penunjang;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $obats = Obat::query()
            ->when($q !== '', fn ($query) => $query->where('nama_obat', 'like', "%{$q}%")
                ->orWhere('satuan', 'like', "%{$q}%"))
            ->orderBy('nama_obat')
            ->get();

        $totalJenis = Obat::count();
        $totalStok = (int) Obat::sum('stok');
        $stokMenipis = Obat::where('stok', '<=', 20)->count();
        $hampirExpired = Obat::whereNotNull('kedaluwarsa')
            ->whereDate('kedaluwarsa', '<=', now()->addDays(30))
            ->count();

        return view('penunjang.obat', compact(
            'obats',
            'q',
            'totalJenis',
            'totalStok',
            'stokMenipis',
            'hampirExpired'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_obat' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0'],
            'kedaluwarsa' => ['nullable', 'date'],
        ]);

        Obat::create($data);

        return back()->with('ok', "Obat {$data['nama_obat']} berhasil ditambahkan.");
    }

    public function update(Request $request, Obat $obat): RedirectResponse
    {
        $data = $request->validate([
            'nama_obat' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0'],
            'kedaluwarsa' => ['nullable', 'date'],
        ]);

        $obat->update($data);

        return back()->with('ok', "Data obat {$data['nama_obat']} berhasil diperbarui.");
    }

    public function destroy(Obat $obat): RedirectResponse
    {
        $nama = $obat->nama_obat;
        $obat->delete();

        return back()->with('ok', "Obat {$nama} berhasil dihapus.");
    }
}
