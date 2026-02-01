<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KenaikanGaji extends Model
{
    protected $table = 'kenaikan_gaji';

    protected $fillable = [
        'jumlah_kenaikan',
        'status',
    ];
}
