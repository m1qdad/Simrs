<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanPemeriksaanLab extends Model
{
    protected $table = 'permintaan_pemeriksaan_lab';
    protected $primaryKey = null;
    protected $fillable = [
        'noorder', 
        'kd_jenis_prw', 
        'stts_bayar'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
