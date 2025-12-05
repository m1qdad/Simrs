<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetodeRacik extends Model
{
    protected $table = 'metode_racik';
    protected $primaryKey = 'kd_racik';
    protected $fillable = [
        'kd_racik', 
        'nm_racik'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
