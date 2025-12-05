<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPerawatanLab extends Model
{
    protected $table = 'jns_perawatan_lab';
    protected $primaryKey = 'kd_jenis_prw';
    protected $fillable = [
        'kd_jenis_prw', 
        'nm_perawatan', 
        'bagian_rs', 
        'bhp',
        'tarif_perujuk',
        'tarif_tindakan_dokter',
        'tarif_tindakan_petugas',
        'kso',
        'menejemen',
        'total_byr',
        'kd_pj',
        'status',
        'kelas',
        'kategori'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
