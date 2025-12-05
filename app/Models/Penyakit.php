<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyakit extends Model
{
    protected $table = 'penyakit';
    protected $primaryKey = 'kd_penyakit';
    protected $fillable = [
        'kd_penyakit', 
        'nm_penyakit', 
        'ciri_ciri', 
        'keterangan',
        'kd_ktg',
        'status'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
