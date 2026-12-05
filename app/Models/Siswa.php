<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = ['nama', 'kelas', 'jenis_kelamin', 'no_hp'];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
