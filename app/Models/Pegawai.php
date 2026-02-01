<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = [
        'nama',
        'nip',
        'tempat_lahir',
        'tanggal_lahir',
        'pangkat',
        'golongan',
        'jabatan',
        'unit_kerja',
        'aksi',
    ];

    public function gajiPegawai()
    {
        return $this->hasOne(GajiPegawai::class);
    }
}
