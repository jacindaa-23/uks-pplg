<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa      = Siswa::count();
        $totalObat       = Obat::count();
        $totalKunjungan  = Kunjungan::count();
        $kunjunganHariIni = Kunjungan::whereDate('waktu_kunjungan', today())->count();

        $stokMenipis = Obat::where('jumlah_stok', '<=', 5)
            ->orderBy('jumlah_stok')
            ->get();

        $kadaluarsa = Obat::where('tanggal_kadaluarsa', '<', today())
            ->orderBy('tanggal_kadaluarsa')
            ->get();

        $terbaru = Kunjungan::with(['siswa', 'obat'])
            ->orderByDesc('waktu_kunjungan')
            ->limit(5)
            ->get();


        return view('dashboard', compact(
            'totalSiswa', 'totalObat', 'totalKunjungan', 'kunjunganHariIni',
            'stokMenipis', 'terbaru'
        ));
    }
}