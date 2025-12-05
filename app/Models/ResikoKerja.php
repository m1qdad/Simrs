<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResikoKerja extends Model
{
    protected $table = 'resiko_kerja';
    protected $primaryKey = 'kode_resiko';
    protected $fillable = [
        'kode_resiko', 
        'nama_resiko', 
        'indek'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
