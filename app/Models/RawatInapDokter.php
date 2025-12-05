<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawatInapDokter extends Model
{
    protected $table = 'rawat_inap_dr';
    protected $primaryKey = null;
    protected $fillable = [
        'no_rawat', 
        'kd_jenis_prw', 
        'kd_dokter', 
        'tgl_perawatan', 
        'jam_rawat', 
        'material', 
        'bhp', 
        'tarif_tindakandr', 
        'kso', 
        'menejemen', 
        'biaya_rawat'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
