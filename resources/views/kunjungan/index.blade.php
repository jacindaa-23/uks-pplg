@extends('layouts.app')

@section('judul', 'Data Kunjungan')

@section('aksi')
    <a href="{{ url('/kunjungan/create') }}" class="btn btn-oranye">+ Catat Kunjungan</a>
@endsection

@section('isi')
    <div class="kartu">
        <form method="GET" action="{{ url('/kunjungan') }}" class="toolbar">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari siswa atau keluhan...">
            <select name="obat_id">
                <option value="">Semua obat</option>
                @foreach ($daftarObat as $o)
                    <option value="{{ $o->id }}" {{ request('obat_id') == $o->id ? 'selected' : '' }}>{{ $o->nama }}</option>
                @endforeach
            </select>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}">
            <button type="submit" class="btn btn-biru">Cari</button>
            <a href="{{ url('/kunjungan') }}" class="btn">Reset</a>
        </form>

        <div class="tabel-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>Siswa</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjungan as $k)
                        <tr>
                            <td>{{ $kunjungan->firstItem() + $loop->index }}</td>
                            <td>{{ $k->waktu_kunjungan->format('d/m/Y H:i') }}</td>
                            <td>
                                <strong>{{ $k->siswa->nama }}</strong><br>
                                <small>{{ $k->siswa->kelas }}</small>
                            </td>
                            <td>
                                {{ $k->keluhan }}
                                @if ($k->catatan)
                                    <br><small>{{ $k->catatan }}</small>
                                @endif
                            </td>
                            <td>
                                {{ $k->obat->nama }}
                                <br>
                                <span class="badge {{ $k->obat->jenis == 'Obat' ? 'badge-biru' : 'badge-oranye' }}">{{ $k->obat->jenis }}</span>
                            </td>
                            <td>{{ $k->jumlah }} {{ $k->obat->satuan }}</td>
                            <td class="aksi">
                                <a href="{{ url('/kunjungan/' . $k->id . '/edit') }}" class="btn btn-kecil btn-biru">Ubah</a>
                                <form method="POST" action="{{ url('/kunjungan/' . $k->id) }}"
                                      onsubmit="return confirm('Hapus kunjungan ini? Stok obat akan dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-kecil btn-merah">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="kosong">Belum ada data kunjungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $kunjungan->links() }}
    </div>
@endsection