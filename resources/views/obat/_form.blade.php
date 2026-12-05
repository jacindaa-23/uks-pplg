@if ($errors->any())
    <div style="color: red; margin-bottom: 16px;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <div>
        <label>Nama Obat / Perlengkapan</label>
        <input type="text" name="nama_obat" style="width: 100%;"
               value="{{ old('nama_obat', $obat->nama_obat ?? '') }}" required>
    </div>

    <div>
        <label>Jenis</label>
        <select name="jenis" style="width: 100%;" required>
            <option value="Obat" {{ old('jenis', $obat->jenis ?? '') == 'Obat' ? 'selected' : '' }}>Obat</option>
            <option value="P3K" {{ old('jenis', $obat->jenis ?? '') == 'P3K' ? 'selected' : '' }}>P3K</option>
        </select>
    </div>

    <div>
        <label>Stok</label>
        <input type="number" name="jumlah_stok" min="0" style="width: 100%;"
               value="{{ old('jumlah_stok', $obat->jumlah_stok ?? '') }}" required>
    </div>

    <div>
        <label>Satuan</label>
        <input type="text" name="satuan" style="width: 100%;"
               value="{{ old('satuan', $obat->satuan ?? '') }}" required>
    </div>

    <div>
        <label>Kategori</label>
        <input type="text" name="kategori" style="width: 100%;"
               value="{{ old('kategori', $obat->kategori ?? '') }}" required>
    </div>

    <div>
        <label>Tanggal Kadaluarsa</label>
        <input type="date" name="tanggal_kadaluarsa" style="width: 100%;"
               value="{{ old('tanggal_kadaluarsa', !empty($obat->tanggal_kadaluarsa) ? \Carbon\Carbon::parse($obat->tanggal_kadaluarsa)->format('Y-m-d') : '') }}" required>
    </div>
</div>

<div style="margin-top: 20px;">
    <label>Gambar (opsional, maksimal 2 MB)</label>
    <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" style="width: 100%;">
</div>

<div style="margin-top: 20px;">
    <label>Keterangan (opsional)</label>
    <textarea name="keterangan" rows="3" style="width: 100%;"
              placeholder="Contoh: untuk meredakan demam dan sakit kepala">{{ old('keterangan', $obat->keterangan ?? '') }}</textarea>
</div>

<div style="margin-top: 20px;">
    <button type="submit" class="btn btn-biru">Simpan</button>
    <a href="{{ url('/obat') }}" class="btn">Batal</a>
</div>