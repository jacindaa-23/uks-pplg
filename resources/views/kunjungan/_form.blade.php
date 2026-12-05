<div class="form-grid">
    <div class="form-grup">
        <label for="siswa_id">Siswa</label>
        <select id="siswa_id" name="siswa_id" class="@error('siswa_id') invalid @enderror">
            <option value="">-- Pilih siswa --</option>
            @foreach ($daftarSiswa as $s)
                <option value="{{ $s->id }}" {{ old('siswa_id', $kunjungan->siswa_id ?? '') == $s->id ? 'selected' : '' }}>
                    {{ $s->nama }} ({{ $s->kelas }})
                </option>
            @endforeach
        </select>
        @error('siswa_id')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-grup">
        <label for="waktu_kunjungan">Waktu Kunjungan</label>
        <input type="datetime-local" id="waktu_kunjungan" name="waktu_kunjungan"
               value="{{ old('waktu_kunjungan', $kunjungan?->waktu_kunjungan?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}"
               class="@error('waktu_kunjungan') invalid @enderror">
        @error('waktu_kunjungan')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-grup penuh">
        <label for="keluhan">Keluhan</label>
        <input type="text" id="keluhan" name="keluhan"
               value="{{ old('keluhan', $kunjungan->keluhan ?? '') }}"
               class="@error('keluhan') invalid @enderror"
               placeholder="Contoh: Sakit kepala">
        @error('keluhan')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-grup">
        <label for="obat_id">Obat yang Diberikan</label>
        <select id="obat_id" name="obat_id" class="@error('obat_id') invalid @enderror">
            <option value="">-- Pilih obat --</option>
            @foreach ($daftarObat as $o)
                <option value="{{ $o->id }}" {{ old('obat_id', $kunjungan->obat_id ?? '') == $o->id ? 'selected' : '' }}>
                    {{ $o->nama }} (stok: {{ $o->stok }} {{ $o->satuan }})
                </option>
            @endforeach
        </select>
        @error('obat_id')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-grup">
        <label for="jumlah">Jumlah</label>
        <input type="number" id="jumlah" name="jumlah" min="1"
               value="{{ old('jumlah', $kunjungan->jumlah ?? 1) }}"
               class="@error('jumlah') invalid @enderror">
        @error('jumlah')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-grup penuh">
        <label for="catatan">Catatan (opsional)</label>
        <input type="text" id="catatan" name="catatan"
               value="{{ old('catatan', $kunjungan->catatan ?? '') }}"
               class="@error('catatan') invalid @enderror"
               placeholder="Contoh: istirahat 15 menit di UKS">
        @error('catatan')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-aksi">
    <button type="submit" class="btn btn-biru">Simpan</button>
    <a href="{{ url('/kunjungan') }}" class="btn">Batal</a>
</div>