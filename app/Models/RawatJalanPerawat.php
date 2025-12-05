<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawatJalanPerawat extends Model
{
    protected $table = 'rawat_jl_pr';
    protected $primaryKey = null;
    protected $fillable = [
        'no_rawat',
        'kd_jenis_prw',
        'nip',
        'tgl_perawatan',
        'jam_rawat',
        'material',
        'bhp',
        'tarif_tindakanpr',
        'kso',
        'menejemen',
        'biaya_rawat',
        'stts_bayar',
    ];
    public $incrementing = false;
    public $timestamps = false;
}
