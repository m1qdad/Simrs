<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelompokJabatan extends Model
{
    protected $table = 'kelompok_jabatan';
    protected $primaryKey = 'kode_kelompok';
    protected $fillable = [
        'kode_kelompok', 
        'nama_kelompok', 
        'indek'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
