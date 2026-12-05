@extends('layouts.app')

@section('judul', 'Data Obat')

@section('aksi')
    @if (auth()->user()->isAdmin())
        <a href="{{ url('/obat/create') }}" class="btn btn-oranye">+ Tambah Obat</a>
    @endif
@endsection

@section('isi')
    <div class="kartu">
        <form method="GET" action="{{ url('/obat') }}" class="toolbar">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama obat...">
            <select name="jenis">
                <option value="">Semua jenis</option>
                <option value="Obat" {{ request('jenis') == 'Obat' ? 'selected' : '' }}>Obat</option>
                <option value="P3K" {{ request('jenis') == 'P3K' ? 'selected' : '' }}>P3K</option>
            </select>
            <button type="submit" class="btn btn-biru">Cari</button>
            <a href="{{ url('/obat') }}" class="btn">Reset</a>
        </form>

        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Stok</th>
                        @if (auth()->user()->isAdmin())
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obat as $o)
                        <tr>
                            <td>{{ $obat->firstItem() + $loop->index }}</td>
                            <td>
                                @if ($o->gambar)
                                    <img src="{{ asset('storage/' . $o->gambar) }}" alt="{{ $o->nama_obat }}" class="thumb">
                                @else
                                    <div class="thumb thumb-kosong">💊</div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $o->nama_obat }}</strong>
                                @if ($o->keterangan)
                                    <br><small>{{ \Illuminate\Support\Str::limit($o->keterangan, 50) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $o->jenis == 'Obat' ? 'badge-biru' : 'badge-oranye' }}">
                                    {{ $o->jenis }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $o->jumlah_stok <= 10 ? 'badge-merah' : 'badge-hijau' }}">
                                    {{ $o->jumlah_stok }} {{ $o->satuan }}
                                </span>
                                @if ($o->jumlah_stok <= 10)
                                    <br><small class="stok-menipis">Stok menipis!</small>
                                @endif
                            </td>
                            @if (auth()->user()->isAdmin())
                                <td class="aksi">
                                    <a href="{{ url('/obat/' . $o->getKey() . '/edit') }}" class="btn btn-kecil btn-biru">Ubah</a>
                                    <form method="POST" action="{{ url('/obat/' . $o->getKey()) }}"
                                          onsubmit="return confirm('Hapus obat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-kecil btn-merah">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="kosong">Belum ada data obat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $obat->links() }}
    </div>
@endsection