<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poliklinik extends Model
{
    protected $table = 'poliklinik';
    protected $primaryKey = 'kd_poli';
    protected $fillable = [
        'kd_poli', 
        'nm_poli', 
        'registrasi', 
        'registrasilama',
        'status'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
