<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalAngsuran extends Model
{
    protected $table = 'jadwal_angsuran';
    protected $fillable = ['kontrak_no', 'angsuran_ke', 'angsuran_per_bulan', 'tanggal_jatuh_tempo'];
}
