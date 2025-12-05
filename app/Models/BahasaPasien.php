<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahasaPasien extends Model
{
    protected $table = 'bahasa_pasien';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id', 
        'nama_bahasa'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
