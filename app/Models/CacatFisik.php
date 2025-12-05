<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CacatFisik extends Model
{
    protected $table = 'cacat_fisik';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id', 
        'nama_cacat'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
