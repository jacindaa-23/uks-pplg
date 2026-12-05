<div class="form-grid">
    
    <div class="form-grup">
        <label for="nama">Nama Lengkap</label>
        <input type="text" id="nama" name="nama"
               value="{{ old('nama', $siswa->nama ?? '') }}"
               class="@error('nama') invalid @enderror"
               placeholder="Nama siswa">
        @error('nama')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-grup">
        <label for="kelas">Kelas</label>
        <input type="text" id="kelas" name="kelas"
               value="{{ old('kelas', $siswa->kelas ?? '') }}"
               class="@error('kelas') invalid @enderror"
               placeholder="Contoh: XI PPLG 1">
        @error('kelas')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-grup">
        <label for="jenis_kelamin">Jenis Kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin"
                class="@error('jenis_kelamin') invalid @enderror">
            <option value="">-- Pilih --</option>
            <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
        @error('jenis_kelamin')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="form-grup">
        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp"
               value="{{ old('no_hp', $siswa->no_hp ?? '') }}"
               class="@error('no_hp') invalid @enderror"
               placeholder="Contoh: 081234567890">
        @error('no_hp')
            <span class="pesan-error">{{ $message }}</span>
        @enderror
</div>

<div class="form-aksi">
    <button type="submit" class="btn btn-biru">Simpan</button>
    <a href="{{ url('/siswa') }}" class="btn">Batal</a>
</div>