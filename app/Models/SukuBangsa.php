<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SukuBangsa extends Model
{
    protected $table = 'suku_bangsa';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id', 
        'nama_suku_bangsa'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
