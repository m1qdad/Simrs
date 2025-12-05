<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenjangJabatan extends Model
{
    protected $table = 'jnj_jabatan';
    protected $primaryKey = 'kode';
    protected $fillable = [
        'kode', 
        'nama', 
        'tnj', 
        'index'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
