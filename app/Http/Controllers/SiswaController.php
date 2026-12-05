<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    // Daftar siswa + pencarian + filter
    public function index(Request $request)
    {
        $siswa = Siswa::query()
            ->when($request->q, function ($query, $q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama', 'like', "%{$q}%")
                        ->orWhere('id', 'like', "%{$q}%");
                });
            })
            ->when($request->jk, function ($query, $jk) {
                $query->where('jenis_kelamin', $jk);
            })
            ->when($request->no_hp, function ($query, $no_hp) {
                $query->where('no_hp', 'like', "%{$no_hp}%");
            })
            ->withCount('kunjungan')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', compact('siswa'));
    }

    // Tampilkan form tambah
    public function create()
    {
        return view('siswa.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());

        Siswa::create($data);

        return redirect('/siswa')->with('sukses', 'Data siswa berhasil ditambahkan.');
    }

    // Tampilkan form ubah
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    // Simpan perubahan
    public function update(Request $request, Siswa $siswa)
    {
        $data = $request->validate($this->aturan($siswa->id), $this->pesan());

        $siswa->update($data);

        return redirect('/siswa')->with('sukses', 'Data siswa berhasil diubah.');
    }

    // Hapus data
    public function destroy(Siswa $siswa)
    {
        if ($siswa->kunjungan()->exists()) {
            return redirect('/siswa')
                ->with('gagal', "Siswa {$siswa->nama} tidak bisa dihapus karena masih punya riwayat kunjungan.");
        }

        $siswa->delete();

        return redirect('/siswa')->with('sukses', 'Data siswa berhasil dihapus.');
    }

    // Aturan validasi (dipakai untuk tambah dan ubah)
    private function aturan(?int $id = null): array
    {
        return [ 
            'id'             => ['nullable', 'string', 'max:20', Rule::unique('siswa')->ignore($id)],
            'nama'          => ['required', 'string', 'max:100'],
            'kelas'         => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_hp'         => ['nullable', 'string', 'max:20'],
        ];
    }

    // Pesan error dalam bahasa Indonesia
    private function pesan(): array
    {
        return [
            'id.nullable'            => 'ID tidak valid.',
            'id.unique'              => 'ID ini sudah terdaftar.',
            'id.max'                 => 'ID maksimal 20 karakter.',
            'nama.required'          => 'Nama wajib diisi.',
            'nama.max'               => 'Nama maksimal 100 karakter.',
            'kelas.required'         => 'Kelas wajib diisi.',
            'kelas.max'              => 'Kelas maksimal 20 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'       => 'Jenis kelamin tidak valid.',
            'no_hp.string'           => 'Nomor HP harus berupa string.',
            'no_hp.max'              => 'Nomor HP maksimal 20 karakter.',
        ];
    }
}