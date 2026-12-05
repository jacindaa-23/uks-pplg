@extends('layouts.app')

@section('judul', 'Beranda')

@section('isi')
    <div class="grid-stat">
        <div class="stat">
            <div class="stat-angka">{{ $totalSiswa }}</div>
            <div class="stat-label">Siswa</div>
        </div>
        <div class="stat stat-oranye">
            <div class="stat-angka">{{ $totalObat }}</div>
            <div class="stat-label">Jenis Obat</div>
        </div>
        <div class="stat stat-biru">
            <div class="stat-angka">{{ $totalKunjungan }}</div>
            <div class="stat-label">Total Kunjungan</div>
        </div>
        <div class="stat stat-hijau">
            <div class="stat-angka">{{ $kunjunganHariIni }}</div>
            <div class="stat-label">Kunjungan Hari Ini</div>
        </div>
    </div>

    <div class="grid-dua">
        <div class="kartu">
            <h2>⚠ Stok Menipis</h2>
            @forelse ($stokMenipis as $o)
                <div class="baris-info">
                    <span>{{ $o->nama_obat }}</span>
                    <span class="badge badge-merah">{{ $o->stok }} {{ $o->satuan }}</span>
                </div>
            @empty
                <p class="kosong">Semua stok aman.</p>
            @endforelse
        </div>

        <div class="kartu">
            <h2>Obat Paling Sering Diberikan</h2>
                <div class="baris-info">

                </div>
                <p class="kosong">Belum ada data.</p>
        </div>
    </div>

    <div class="kartu">
        <h2>📋 Kunjungan Terbaru</h2>
        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr><th>Waktu</th><th>Siswa</th><th>Keluhan</th><th>Obat</th><th>Jumlah</th></tr>
                </thead>
                <tbody>
                    @forelse ($terbaru as $k)
                        <tr>
                            <td>{{ $k->waktu_kunjungan->format('d/m/Y H:i') }}</td>
                            <td><strong>{{ $k->siswa->nama }}</strong><br><small>{{ $k->siswa->kelas }}</small></td>
                            <td>{{ $k->keluhan }}</td>
                            <td>{{ $k->obat->nama }}</td>
                            <td>{{ $k->jumlah }} {{ $k->obat->satuan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="kosong">Belum ada kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection