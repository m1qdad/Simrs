<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPerawatanInap extends Model
{
    protected $table = 'jns_perawatan_inap';
    protected $primaryKey = 'kd_jenis_prw';
    protected $fillable = [
        'kd_jenis_prw', 
        'nm_perawatan', 
        'kd_kategori', 
        'material',
        'bhp',
        'tarif_tindakandr',
        'tarif_tindakanpr',
        'kso',
        'menejemen',
        'total_byrdr',
        'total_byrpr',
        'total_byrdrpr',
        'kd_pj',
        'kd_bangsal',
        'status',
        'kelas'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
