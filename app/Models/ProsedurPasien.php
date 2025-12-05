<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProsedurPasien extends Model
{
    protected $table = 'prosedur_pasien';
    protected $primaryKey = null;
    protected $fillable = [
        'no_rawat', 
        'kode', 
        'status', 
        'prioritas'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
