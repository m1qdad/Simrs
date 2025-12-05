<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemeriksaanRanap extends Model
{
    protected $table = 'pemeriksaan_ranap';
    protected $primaryKey = null;
    protected $fillable = [
        'no_rawat', 
        'tgl_perawatan', 
        'jam_rawat', 
        'suhu_tubuh',
        'tensi',
        'nadi',
        'respirasi',
        'tinggi',
        'berat',
        'spo2',
        'gcs',
        'kesadaran',
        'keluhan',
        'pemeriksaan',
        'alergi',
        'penilaian',
        'rtl',
        'instruksi',
        'evaluasi',
        'nip'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
