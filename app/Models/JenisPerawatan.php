<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPerawatan extends Model
{
    protected $table = 'jns_perawatan';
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
        'kd_poli',
        'status'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
