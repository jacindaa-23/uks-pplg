<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ObatController extends Controller
{
    // Daftar obat + pencarian + filter jenis
    public function index(Request $request)
    {
        $obat = Obat::query()
            ->when($request->q, function ($query, $q) {
                $query->where('nama_obat', 'like', "%{$q}%");
            })
            ->when($request->jenis, function ($query, $jenis) {
                $query->where('jenis', $jenis);
            })
            ->orderBy('nama_obat')
            ->paginate(10)
            ->withQueryString();

        return view('obat.index', compact('obat'));
    }

    public function create()
    {
        return view('obat.create');
    }

    // Simpan obat baru
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('obat', 'public');
        }

        Obat::create($data);

        return redirect('/obat')->with('sukses', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    // Simpan perubahan
    public function update(Request $request, Obat $obat)
    {
        $data = $request->validate($this->aturan($obat), $this->pesan());

        if ($request->hasFile('gambar')) {
            // hapus gambar lama supaya tidak menumpuk
            if ($obat->gambar) {
                Storage::disk('public')->delete($obat->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('obat', 'public');
        }

        $obat->update($data);

        return redirect('/obat')->with('sukses', 'Data obat berhasil diubah.');
    }

    // Hapus data
    public function destroy(Obat $obat)
    {
        if ($obat->kunjungan()->exists()) {
            return redirect('/obat')
                ->with('gagal', "Obat {$obat->nama_obat} tidak bisa dihapus karena sudah tercatat di riwayat kunjungan.");
        }

        if ($obat->gambar) {
            Storage::disk('public')->delete($obat->gambar);
        }

        $obat->delete();

        return redirect('/obat')->with('sukses', 'Data obat berhasil dihapus.');
    }

    private function aturan(?Obat $obat = null): array
    {
        return [
            'nama_obat'   => ['required', 'string', 'max:100', Rule::unique('obat', 'nama_obat')->ignore($obat)],
            'kategori'    => ['required', 'string', 'max:50'],
            'jenis'       => ['required', Rule::in(['Obat', 'P3K'])],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan'      => ['required', 'string', 'max:20'],
            'tanggal_kadaluarsa' => ['required', 'date_format:Y-m-d'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'keterangan'  => ['nullable', 'string', 'max:500'],
        ];
    }

    private function pesan(): array
    {
        return [
            'nama_obat.required'   => 'Nama obat wajib diisi.',
            'nama_obat.unique'     => 'Nama obat ini sudah ada.',
            'nama_obat.max'        => 'Nama maksimal 100 karakter.',
            'kategori.required'    => 'Kategori wajib diisi.',
            'kategori.max'         => 'Kategori maksimal 50 karakter.',
            'jenis.required'       => 'Jenis wajib dipilih.',
            'jenis.in'             => 'Jenis tidak valid.',
            'jumlah_stok.required' => 'Stok wajib diisi.',
            'jumlah_stok.integer'  => 'Stok harus berupa angka bulat.',
            'jumlah_stok.min'      => 'Stok tidak boleh negatif.',
            'satuan.required'      => 'Satuan wajib diisi.',
            'satuan.max'           => 'Satuan maksimal 20 karakter.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.mimes'         => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'gambar.max'           => 'Ukuran gambar maksimal 2 MB.',
            'tanggal_kadaluarsa.required'    => 'Tanggal kadaluarsa wajib diisi.',
            'tanggal_kadaluarsa.date_format' => 'Format tanggal kadaluarsa tidak valid. Gunakan format YYYY-MM-DD.',
            'keterangan.max'       => 'Keterangan maksimal 500 karakter.',
        ];
    }
}