<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResepObat extends Model
{
    protected $table = 'resep_obat';
    protected $primaryKey = 'no_resep';
    protected $fillable = [
        'no_resep', 
        'tgl_perawatan', 
        'jam', 
        'no_rawat', 
        'kd_dokter', 
        'tgl_peresepan', 
        'jam_peresepan', 
        'status', 
        'tgl_penyerahan', 
        'jam_penyerahan'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
