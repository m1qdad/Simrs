<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResepDokter extends Model
{
    protected $table = 'resep_dokter';
    protected $primaryKey = null;
    protected $fillable = [
        'no_resep', 
        'kode_brng', 
        'jml', 
        'aturan_pakai'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
