<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SttsKerja extends Model
{
    protected $table = 'stts_kerja';
    protected $primaryKey = null;
    protected $fillable = [
        'stts', 
        'ktg', 
        'indek'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
