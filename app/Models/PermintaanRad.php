<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanRad extends Model
{
    protected $table = 'permintaan_radiologi';
    protected $primaryKey = 'noorder';
    protected $fillable = [
        'noorder', 
        'no_rawat', 
        'tgl_permintaan', 
        'jam_permintaan', 
        'tgl_sampel', 
        'jam_sampel', 
        'tgl_hasil', 
        'jam_hasil', 
        'dokter_perujuk', 
        'status', 
        'informasi_tambahan', 
        'diagnosa_klinis'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
