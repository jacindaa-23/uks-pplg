<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    protected $table = 'obat';
    protected $fillable = ['nama_obat', 'kategori', 'jenis', 'jumlah_stok', 'satuan', 'tanggal_kadaluarsa', 'gambar', 'keterangan'];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
