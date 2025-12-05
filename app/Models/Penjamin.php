<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjamin extends Model
{
    protected $table = 'penjab';
    protected $primaryKey = 'kd_pj';
    protected $fillable = [];
    public $incrementing = false;
    public $timestamps = false;
}
