<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    protected $table = 'bidang';
    protected $primaryKey = null;
    protected $fillable = [
        'nama'
    ];
    public $incrementing = false;
    public $timestamps = false;
}
