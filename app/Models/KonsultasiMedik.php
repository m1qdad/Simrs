<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KonsultasiMedik extends Model
{
    protected $table = 'konsultasi_medik';
    protected $primaryKey = 'no_permintaan';
    protected $fillable = [];
    public $incrementing = false;
    public $timestamps = false;
}
