<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendidikan extends Model
{
    protected $table = 'pendidikan';
    protected $primaryKey = 'tingkat';
    protected $fillable = [
        'tingkat', 
        'indek', 
        'gapok1', 
        'kenaikan',
        'maksimal'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
