<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResepDokterRacikan extends Model
{
    protected $table = 'resep_dokter_racikan';
    protected $primaryKey = null;
    protected $fillable = [
        'no_resep', 
        'no_racik', 
        'nama_racik',
        'kd_racik', 
        'jml_dr',
        'aturan_pakai',
        'keterangan'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
