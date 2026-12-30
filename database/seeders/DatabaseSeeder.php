<?php
namespace Database\Seeders;

use App\Models\{Dokter, Kunjungan, Obat, Pasien, Poli, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $u = [];
        foreach (['admin' => 'Admin Loket', 'perawat' => 'Perawat Triase', 'dokter' => 'dr. Budi Santoso', 'apoteker' => 'Apoteker Siti', 'pasien' => 'Pasien Demo'] as $role => $nama) {
            $u[$role] = User::forceCreate(['name' => $nama, 'email' => "$role@kitasehat.id", 'password' => Hash::make('password123'), 'role' => $role]);
        }
        foreach ([['UMUM', 'Poli Umum', 40], ['GIGI', 'Poli Gigi & Mulut', 15], ['KIA', 'Poli KIA & KB', 25], ['IMUN', 'Poli Imunisasi', 20], ['GIZI', 'Poli Gizi', 20], ['LANSIA', 'Poli Lansia', 20]] as [$k, $n, $q]) {
            Poli::create(['kode_poli' => $k, 'nama_poli' => $n, 'kuota_harian' => $q]);
        }
        Dokter::create(['user_id' => $u['dokter']->id, 'poli_id' => 1, 'spesialis' => 'Dokter Umum', 'jadwal_praktik' => 'Senin - Jumat, 08.00 - 14.00']);
        foreach ([['Paracetamol 500mg', 'Tablet', 200], ['Amoxicillin 500mg', 'Kapsul', 150], ['Vitamin C 50mg', 'Tablet', 300]] as [$n, $s, $stok]) {
            Obat::create(['nama_obat' => $n, 'satuan' => $s, 'stok' => $stok]);
        }
        $p = Pasien::create(['user_id' => $u['pasien']->id, 'nik' => '3200000000000001', 'nama_lengkap' => 'Pasien Demo', 'tanggal_lahir' => '2000-01-01', 'jenis_kelamin' => 'L', 'alamat' => 'Alamat contoh']);
        Kunjungan::create(['kode_tiket' => 'KS-DEMO-001', 'nomor_antrean' => 1, 'pasien_id' => $p->id, 'poli_id' => 1, 'tanggal_kunjungan' => today(), 'jenis_bayar' => 'UMUM', 'keluhan_awal' => 'Demam']);
    }
}
