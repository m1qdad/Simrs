<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SttsWp extends Model
{
    protected $table = 'stts_wp';
    protected $primaryKey = null;
    protected $fillable = [
        'stts', 
        'ktg'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
