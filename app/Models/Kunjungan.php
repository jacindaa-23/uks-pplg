<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';
    protected $fillable = ['siswa_id', 'obat_id', 'waktu_kunjungan', 'keluhan', 'jumlah_obat', 'catatan'];

    protected $casts = [
        'waktu_kunjungan' => 'datetime',
    ];
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}
