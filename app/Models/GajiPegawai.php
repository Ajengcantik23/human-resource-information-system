<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GajiPegawai extends Model
{
    protected $table = 'gaji_pegawai';

    protected $fillable = [
        'pegawai_id',
        'gaji_sekarang',
        'tanggal_kenaikan_gaji',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}
