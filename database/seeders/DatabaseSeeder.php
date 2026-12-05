<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun login
        User::forceCreate([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::forceCreate([
            'name' => 'Petugas PMR',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // 2. Data siswa
        $ahmad = Siswa::create(['nama' => 'Ahmad Fauzan', 'kelas' => 'XI PPLG 1', 'jenis_kelamin' => 'L', 'no_hp' => '081234567890']);
        $rizky = Siswa::create(['nama' => 'Rizky Pratama', 'kelas' => 'XI PPLG 2', 'jenis_kelamin' => 'L', 'no_hp' => '081234567891']);
        $dinda = Siswa::create(['nama' => 'Dinda Putri', 'kelas' => 'XI PPLG 1', 'jenis_kelamin' => 'P', 'no_hp' => '081234567892']);

        // 3. Data obat (stok = sisa saat ini)
        $paracetamol = Obat::create(['nama_obat' => 'Paracetamol', 'kategori' => 'Obat Demam', 'jenis' => 'Obat', 'jumlah_stok' => 50, 'satuan' => 'tablet', 'tanggal_kadaluarsa' => '2025-12-31']);
        $antasida = Obat::create(['nama_obat' => 'Antasida', 'kategori' => 'Obat Maag', 'jenis' => 'Obat', 'jumlah_stok' => 30, 'satuan' => 'tablet', 'tanggal_kadaluarsa' => '2025-12-31']);
        $plester = Obat::create(['nama_obat' => 'Plester Luka', 'kategori' => 'PerlengkapanP3K', 'jenis' => 'P3K', 'jumlah_stok' => 100, 'satuan' => 'lembar', 'tanggal_kadaluarsa' => '2025-12-31']);

        // 4. Data kunjungan
        Kunjungan::create(['siswa_id' => $ahmad->id, 'obat_id' => $paracetamol->id, 'waktu_kunjungan' => now()->subDays(2), 'keluhan' => 'Sakit kepala','jumlah_obat' => 1]);
        Kunjungan::create(['siswa_id' => $rizky->id, 'obat_id' => $plester->id, 'waktu_kunjungan' => now()->subDays(2), 'keluhan' => 'Lutut lecet', 'jumlah_obat' => 2]);
        Kunjungan::create(['siswa_id' => $dinda->id, 'obat_id' => $antasida->id, 'waktu_kunjungan' => now()->subDays(2), 'keluhan' => 'Mual', 'jumlah_obat' => 1]);
    }
}