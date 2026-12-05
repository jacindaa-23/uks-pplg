@extends('layouts.app')

@section('judul', 'Data Siswa')

@section('aksi')
    @if (auth()->user()->isAdmin())
        <a href="{{ url('/siswa/create') }}" class="btn btn-oranye">+ Tambah Siswa</a>
    @endif
@endsection

@section('isi')
    <div class="kartu">
        <form method="GET" action="{{ url('/siswa') }}" class="toolbar">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama">
            <select name="jk">
                <option value="">Semua jenis kelamin</option>
                <option value="L" {{ request('jk') == 'l' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ request('jk') == 'p' ? 'selected' : '' }}>Perempuan</option>
            </select>
            <button type="submit" class="btn btn-biru">Cari</button>
            <a href="{{ url('/siswa') }}" class="btn">Reset</a>
        </form>

        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>JK</th>
                        <th>No HP</th>
                        <th>Kunjungan</th>
                        @if (auth()->user()->isAdmin())<th>Aksi</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $s)
                        <tr>
                            <td>{{ $siswa->firstItem() + $loop->index }}</td>
                            <td>{{ $s->id }}</td>
                            <td><strong>{{ $s->nama }}</strong></td>
                            <td>{{ $s->kelas }}</td>
                            <td>
                                <span class="badge {{ $s->jenis_kelamin == 'L' ? 'badge-oranye' : 'badge-biru' }}">
                                    {{ $s->jenis_kelamin }}
                                </span>
                            </td>
                            <td>{{ $s->kunjungan_count }}x</td>
                            <td>{{ $s->no_hp }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="aksi">
                                    <a href="{{ url('/siswa/' . $s->id . '/edit') }}" class="btn btn-kecil btn-biru">Ubah</a>
                                    <form method="POST" action="{{ url('/siswa/' . $s->id) }}"
                                          onsubmit="return confirm('Hapus siswa {{ $s->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-kecil btn-merah">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="kosong">Belum ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $siswa->links() }}
    </div>
@endsection