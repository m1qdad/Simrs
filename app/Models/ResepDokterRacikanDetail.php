<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResepDokterRacikanDetail extends Model
{
    protected $table = 'resep_dokter_racikan_detail';
    protected $primaryKey = null;
    protected $fillable = [
        'no_resep', 
        'no_racik', 
        'kode_brng',
        'p1', 
        'p2',
        'kandungan',
        'jml'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
