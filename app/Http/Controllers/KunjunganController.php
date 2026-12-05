<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    // Daftar kunjungan + pencarian + filter
    public function index(Request $request)
    {
        $kunjungan = Kunjungan::with(['siswa', 'obat'])
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('keluhan', 'like', "%{$q}%")
                        ->orWhereHas('siswa', function ($s) use ($q) {
                            $s->where('nama', 'like', "%{$q}%");
                        });
                });
            })
            ->when($request->obat_id, function ($query, $id) {
                $query->where('obat_id', $id);
            })
            ->when($request->tanggal, function ($query, $tanggal) {
                $query->whereDate('waktu_kunjungan', $tanggal);
            })
            ->orderByDesc('waktu_kunjungan')
            ->paginate(10)
            ->withQueryString();

        $daftarObat = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.index', compact('kunjungan', 'daftarObat'));
    }

    public function create()
    {
        return view('kunjungan.create', $this->pilihan());
    }

    // Simpan kunjungan baru + kurangi stok
    public function store(Request $request)
    {
        $data = $this->ambilData($request);

        DB::transaction(function () use ($data) {
            $obat = Obat::lockForUpdate()->findOrFail($data['obat_id']);

            $this->cekStok($obat, $data['jumlah_obat']);

            $obat->decrement('jumlah_stok', $data['jumlah_obat']);
            Kunjungan::create($data);
        });

        return redirect('/kunjungan')->with('sukses', 'Data kunjungan berhasil dicatat dan stok obat dikurangi.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        return view('kunjungan.edit', array_merge(['kunjungan' => $kunjungan], $this->pilihan()));
    }

    // Simpan perubahan: kembalikan stok lama, lalu kurangi stok baru
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $this->ambilData($request);

        DB::transaction(function () use ($data, $kunjungan) {
            $lama = Obat::lockForUpdate()->findOrFail($kunjungan->obat_id);
            $lama->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $baru = $data['obat_id'] == $lama->getKey()
                ? $lama
                : Obat::lockForUpdate()->findOrFail($data['obat_id']);

            $this->cekStok($baru, $data['jumlah_obat']);

            $baru->decrement('jumlah_stok', $data['jumlah_obat']);
            $kunjungan->update($data);
        });

        return redirect('/kunjungan')->with('sukses', 'Data kunjungan berhasil diubah dan stok disesuaikan.');
    }

    // Hapus kunjungan + kembalikan stok
    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            Obat::where('id', $kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
            $kunjungan->delete();
        });

        return redirect('/kunjungan')->with('sukses', 'Data kunjungan dihapus dan stok obat dikembalikan.');
    }

    // Data untuk dropdown form
    private function pilihan(): array
    {
        return [
            'daftarSiswa' => Siswa::orderBy('nama')->get(),
            'daftarObat'  => Obat::orderBy('nama_obat')->get(),
        ];
    }

    // Validasi input form
    private function ambilData(Request $request): array
    {
        // form boleh pakai name="jumlah" atau name="jumlah_obat"
        $request->merge([
            'jumlah_obat' => $request->input('jumlah_obat', $request->input('jumlah')),
        ]);

        return $request->validate($this->aturan(), $this->pesan());
    }

    // Tolak kalau stok kurang
    private function cekStok(Obat $obat, int $jumlah): void
    {
        if ($obat->jumlah_stok < $jumlah) {
            $pesan = "Stok {$obat->nama_obat} hanya tersisa {$obat->jumlah_stok} {$obat->satuan}.";

            throw ValidationException::withMessages([
                'jumlah' => $pesan,
                'jumlah_obat' => $pesan,
            ]);
        }
    }

    private function aturan(): array
    {
        return [
            'siswa_id'        => ['required', 'exists:siswa,id'],
            'obat_id'         => ['required', 'exists:obat,id'],
            'waktu_kunjungan' => ['required', 'date'],
            'keluhan'         => ['required', 'string', 'max:255'],
            'jumlah_obat'     => ['required', 'integer', 'min:1'],
            'catatan'         => ['nullable', 'string', 'max:255'],
        ];
    }

    private function pesan(): array
    {
        return [
            'siswa_id.required'        => 'Siswa wajib dipilih.',
            'siswa_id.exists'          => 'Siswa tidak ditemukan.',
            'obat_id.required'         => 'Obat wajib dipilih.',
            'obat_id.exists'           => 'Obat tidak ditemukan.',
            'waktu_kunjungan.required' => 'Waktu kunjungan wajib diisi.',
            'waktu_kunjungan.date'     => 'Format waktu tidak valid.',
            'keluhan.required'         => 'Keluhan wajib diisi.',
            'keluhan.max'              => 'Keluhan maksimal 255 karakter.',
            'jumlah_obat.required'     => 'Jumlah wajib diisi.',
            'jumlah_obat.integer'      => 'Jumlah harus berupa angka bulat.',
            'jumlah_obat.min'          => 'Jumlah minimal 1.',
            'catatan.max'              => 'Catatan maksimal 255 karakter.',
        ];
    }
}