<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Icd9 extends Model
{
    protected $table = 'icd9';
    protected $primaryKey = 'kode';
    protected $fillable = [
        'kode', 
        'deskripsi_panjang', 
        'deskripsi_pendek'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
